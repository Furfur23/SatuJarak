<?php

namespace Tests\Feature;

use App\Mail\StatusPengajuanUserMail;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use RuntimeException;
use Tests\TestCase;

class PengajuanUserStatusMailTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_admin_approving_pengajuan_sends_email_with_working_signed_kitir_url(): void
    {
        Mail::fake();
        config(['mail.admin_address' => 'portaldesajarak@gmail.com']);

        $admin = User::factory()->create(['is_admin' => true, 'role' => 'Admin']);
        $user = User::factory()->create(['is_admin' => false, 'email' => 'akun@example.com']);
        $pengajuan = $this->createPengajuan($user, ['email_pemohon' => 'pemohon@gmail.com']);

        $response = $this->actingAs($admin)->patch(route('admin.pengajuan.update', $pengajuan->id), [
            'status' => 'Selesai',
            'catatan_admin' => 'Berkas lengkap, silakan cetak kitir.',
        ]);

        $response->assertRedirect(route('admin.pengajuan.show', $pengajuan->id));
        $this->assertSame('Selesai', $pengajuan->fresh()->status);

        $sentMailable = null;
        Mail::assertSent(StatusPengajuanUserMail::class, function (StatusPengajuanUserMail $mail) use ($pengajuan, &$sentMailable): bool {
            $sentMailable = $mail;

            return $mail->hasTo('pemohon@gmail.com')
                && $mail->hasReplyTo('portaldesajarak@gmail.com', 'Admin Desa Jarak')
                && $mail->pengajuan->is($pengajuan);
        });

        $this->assertInstanceOf(StatusPengajuanUserMail::class, $sentMailable);

        $html = $sentMailable->render();
        $this->assertMatchesRegularExpression('/https?:\/\/[^\s"\']+\/kitir-persetujuan\/'.$pengajuan->id.'\?[^"\']+signature=[a-f0-9]+/i', $html);

        preg_match('/(https?:\/\/[^\s"\']+\/kitir-persetujuan\/'.$pengajuan->id.'\?[^"\']+)/i', $html, $matches);
        $signedUrl = html_entity_decode($matches[1], ENT_QUOTES, 'UTF-8');

        // Guest (misal membuka langsung dari aplikasi Gmail di HP) bisa langsung akses & cetak kitir
        $this->app['auth']->forgetGuards();
        $kitirResponse = $this->get($signedUrl);
        $kitirResponse->assertOk();
        $kitirResponse->assertSee('Tanda Bukti Pengurusan Dokumen');
        $kitirResponse->assertSee('Adam Rahmatulloh');
    }

    public function test_admin_requesting_revision_sends_processing_email_with_admin_note(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['is_admin' => true, 'role' => 'Admin']);
        $user = User::factory()->create(['is_admin' => false]);
        $pengajuan = $this->createPengajuan($user);

        $response = $this->actingAs($admin)->patch(route('admin.pengajuan.update', $pengajuan->id), [
            'status' => 'Sedang Diproses',
            'catatan_admin' => 'Mohon lengkapi tanda tangan dosen pembimbing pada proposal.',
        ]);

        $response->assertRedirect(route('admin.pengajuan.show', $pengajuan->id));
        $this->assertSame('Sedang Diproses', $pengajuan->fresh()->status);

        Mail::assertSent(StatusPengajuanUserMail::class, function (StatusPengajuanUserMail $mail) use ($pengajuan): bool {
            return $mail->hasTo('pemohon@gmail.com')
                && $mail->pengajuan->is($pengajuan)
                && $mail->pengajuan->status === 'Sedang Diproses';
        });
    }

    public function test_admin_rejecting_pengajuan_sends_rejection_email_with_reason(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['is_admin' => true, 'role' => 'Admin']);
        $user = User::factory()->create(['is_admin' => false]);
        $pengajuan = $this->createPengajuan($user);

        $response = $this->actingAs($admin)->patch(route('admin.pengajuan.update', $pengajuan->id), [
            'status' => 'Ditolak',
            'catatan_admin' => 'Kuota kegiatan KKN untuk periode tersebut sudah penuh.',
        ]);

        $response->assertRedirect(route('admin.pengajuan.show', $pengajuan->id));
        $this->assertSame('Ditolak', $pengajuan->fresh()->status);

        Mail::assertSent(StatusPengajuanUserMail::class, function (StatusPengajuanUserMail $mail) use ($pengajuan): bool {
            return $mail->hasTo('pemohon@gmail.com')
                && $mail->pengajuan->is($pengajuan)
                && $mail->pengajuan->status === 'Ditolak';
        });
    }

    public function test_admin_updating_without_changing_status_or_note_does_not_resend_email(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['is_admin' => true, 'role' => 'Admin']);
        $user = User::factory()->create(['is_admin' => false]);
        $pengajuan = $this->createPengajuan($user, [
            'status' => 'Sedang Diproses',
            'catatan_admin' => 'Catatan lama.',
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.pengajuan.update', $pengajuan->id), [
            'status' => 'Sedang Diproses',
            'catatan_admin' => 'Catatan lama.',
        ]);

        $response->assertRedirect(route('admin.pengajuan.show', $pengajuan->id));
        Mail::assertNothingSent();
    }

    public function test_admin_update_falls_back_to_user_account_email_when_applicant_email_is_invalid(): void
    {
        Mail::fake();

        $admin = User::factory()->create(['is_admin' => true, 'role' => 'Admin']);
        $user = User::factory()->create(['is_admin' => false, 'email' => 'fallback@gmail.com']);
        $pengajuan = $this->createPengajuan($user, ['email_pemohon' => 'bukan-email']);

        $this->actingAs($admin)->patch(route('admin.pengajuan.update', $pengajuan->id), [
            'status' => 'Selesai',
            'catatan_admin' => 'Disetujui.',
        ])->assertRedirect(route('admin.pengajuan.show', $pengajuan->id));

        Mail::assertSent(StatusPengajuanUserMail::class, function (StatusPengajuanUserMail $mail): bool {
            return $mail->hasTo('fallback@gmail.com');
        });
    }

    public function test_admin_update_still_persists_when_mail_delivery_fails(): void
    {
        $admin = User::factory()->create(['is_admin' => true, 'role' => 'Admin']);
        $user = User::factory()->create(['is_admin' => false]);
        $pengajuan = $this->createPengajuan($user);

        Mail::shouldReceive('to')
            ->once()
            ->with('pemohon@gmail.com')
            ->andThrow(new RuntimeException('SMTP timeout'));

        $response = $this->actingAs($admin)->patch(route('admin.pengajuan.update', $pengajuan->id), [
            'status' => 'Selesai',
            'catatan_admin' => 'Disetujui.',
        ]);

        $response->assertRedirect(route('admin.pengajuan.show', $pengajuan->id));
        $this->assertSame('Selesai', $pengajuan->fresh()->status);
    }

    public function test_signed_kitir_route_rejects_unsigned_and_non_approved_requests(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $pengajuan = $this->createPengajuan($user, ['status' => 'Selesai']);

        // Tanpa signature -> 403
        $this->get(route('pengajuan.kitir.signed', ['pengajuan' => $pengajuan->id]))
            ->assertForbidden();

        // Dengan signature valid saat status Selesai -> 200
        $signedUrl = URL::temporarySignedRoute(
            'pengajuan.kitir.signed',
            now()->addDays(30),
            ['pengajuan' => $pengajuan->id]
        );
        $this->get($signedUrl)->assertOk();

        // Jika status diubah menjadi Ditolak, signed URL sebelumnya juga diblokir -> 403
        $pengajuan->update(['status' => 'Ditolak']);
        $this->get($signedUrl)->assertForbidden();
    }

    public function test_status_mailable_renders_distinct_content_for_each_action_and_escapes_html(): void
    {
        $this->travelTo('2026-12-06 14:00:00');

        $user = User::factory()->create(['is_admin' => false]);

        // 1. Disetujui (Selesai) -> ada tombol kitir, jam kerja, Loby Utama
        $approved = $this->createPengajuan($user, [
            'status' => 'Selesai',
            'catatan_admin' => 'Selamat <script>alert(1)</script> disetujui.',
        ]);
        $approvedKode = 'PGJ-'.str_pad((string) $approved->id, 3, '0', STR_PAD_LEFT);
        $approvedMail = new StatusPengajuanUserMail($approved);

        $approvedMail->assertHasSubject("[SatuJarak] Pengajuan #{$approvedKode} Disetujui — Silakan Unduh Kitir Persetujuan");
        $approvedMail->assertSeeInHtml('Selesai (Disetujui)');
        $approvedMail->assertSeeInHtml('Unduh / Cetak Kitir Persetujuan');
        $approvedMail->assertSeeInHtml('Loby Utama Kantor Desa Jarak');
        $approvedMail->assertSeeInHtml('08.00 - 13.00 WIB');
        $approvedMail->assertSeeInHtml('KKN');
        $approvedMail->assertSeeInHtml('Selamat &lt;script&gt;alert(1)&lt;/script&gt; disetujui.', false);
        $approvedMail->assertDontSeeInHtml('<script>alert(1)</script>', false);
        $approvedMail->assertSeeInText('Unduh / Cetak Kitir Persetujuan:');

        // 2. Sedang Diproses (Perlu Perbaikan) -> tampilkan catatan, tanpa link kitir
        $revision = $this->createPengajuan($user, [
            'status' => 'Sedang Diproses',
            'catatan_admin' => 'Harap perbaiki proposal.',
        ]);
        $revisionKode = 'PGJ-'.str_pad((string) $revision->id, 3, '0', STR_PAD_LEFT);
        $revisionMail = new StatusPengajuanUserMail($revision);

        $revisionMail->assertHasSubject("[SatuJarak] Pengajuan #{$revisionKode} Sedang Diproses — Periksa Catatan Admin");
        $revisionMail->assertSeeInHtml('Harap perbaiki proposal.');
        $revisionMail->assertDontSeeInHtml('Unduh / Cetak Kitir Persetujuan');
        $revisionMail->assertDontSeeInHtml('/kitir-persetujuan/');
        $revisionMail->assertSeeInText('Harap perbaiki proposal.');

        // 3. Ditolak -> tampilkan alasan penolakan, tanpa link kitir
        $rejected = $this->createPengajuan($user, [
            'status' => 'Ditolak',
            'catatan_admin' => 'Jadwal bentrok dengan kegiatan desa.',
        ]);
        $rejectedKode = 'PGJ-'.str_pad((string) $rejected->id, 3, '0', STR_PAD_LEFT);
        $rejectedMail = new StatusPengajuanUserMail($rejected);

        $rejectedMail->assertHasSubject("[SatuJarak] Pengajuan #{$rejectedKode} Ditolak — Pemberitahuan Desa Jarak");
        $rejectedMail->assertSeeInHtml('Alasan Penolakan dari Petugas Admin Desa');
        $rejectedMail->assertSeeInHtml('Jadwal bentrok dengan kegiatan desa.');
        $rejectedMail->assertDontSeeInHtml('Unduh / Cetak Kitir Persetujuan');
        $rejectedMail->assertDontSeeInHtml('/kitir-persetujuan/');
        $rejectedMail->assertSeeInText('Jadwal bentrok dengan kegiatan desa.');

        $this->travelBack();
    }

    public function test_user_status_mail_prefers_same_domain_reply_to_when_configured(): void
    {
        config([
            'mail.admin_address' => 'portaldesajarak@gmail.com',
            'mail.support_reply_to.address' => 'layanan@satujarak.web.id',
            'mail.support_reply_to.name' => 'Layanan Desa Jarak',
        ]);

        $user = User::factory()->create(['is_admin' => false]);
        $pengajuan = $this->createPengajuan($user, ['status' => 'Selesai']);

        $mailable = new StatusPengajuanUserMail($pengajuan);

        $this->assertTrue($mailable->hasReplyTo('layanan@satujarak.web.id', 'Layanan Desa Jarak'));
        $this->assertFalse($mailable->hasReplyTo('portaldesajarak@gmail.com'));
        $this->assertSame('OOF, AutoReply', $mailable->headers()->text['X-Auto-Response-Suppress'] ?? null);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createPengajuan(User $user, array $overrides = []): Pengajuan
    {
        return Pengajuan::create(array_merge([
            'user_id' => $user->id,
            'nama_lengkap' => 'Adam Rahmatulloh',
            'nim' => '24051204162',
            'universitas' => 'Universitas Negeri Surabaya',
            'nama_instansi' => 'Universitas Negeri Surabaya',
            'fakultas' => 'Teknik',
            'program_studi' => 'Teknik',
            'no_hp' => '081234567890',
            'email_pemohon' => 'pemohon@gmail.com',
            'jenis_kegiatan' => 'kkn',
            'judul_kerjasama' => 'Reboisasi Desa Jarak',
            'lokasi' => 'Dusun Jarak Lor',
            'jumlah_peserta' => 10,
            'tanggal_mulai' => '2026-12-10',
            'tanggal_selesai' => '2026-12-30',
            'dosen_pembimbing' => 'Dr. Budi Santoso',
            'status' => 'Menunggu Verifikasi',
            'catatan_admin' => null,
        ], $overrides));
    }
}
