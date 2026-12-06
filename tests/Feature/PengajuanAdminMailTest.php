<?php

namespace Tests\Feature;

use App\Mail\PengajuanBaruAdminMail;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

class PengajuanAdminMailTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        config([
            'filesystems.disks.s3.key' => null,
            'filesystems.disks.s3.secret' => null,
            'filesystems.disks.s3.bucket' => null,
        ]);
    }

    public function test_submitting_pengajuan_sends_notification_email_to_configured_admin_address(): void
    {
        Storage::fake('public');
        Mail::fake();
        config(['mail.admin_address' => 'portaldesajarak@gmail.com']);

        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->post(route('pengajuan.store'), $this->validPayload());

        $pengajuan = Pengajuan::firstOrFail();

        $response->assertRedirect(route('pengajuan.show', $pengajuan->id));
        $response->assertSessionHas('success');
        $this->assertSame('Adam Rahmatulloh', $pengajuan->nama_lengkap);
        Storage::disk('public')->assertExists($pengajuan->file_proposal);

        Mail::assertSent(PengajuanBaruAdminMail::class, function (PengajuanBaruAdminMail $mail) use ($pengajuan): bool {
            return $mail->hasTo('portaldesajarak@gmail.com')
                && $mail->hasReplyTo('adam@example.com', 'Adam Rahmatulloh')
                && $mail->pengajuan->is($pengajuan);
        });
    }

    public function test_submitting_pengajuan_skips_email_when_admin_address_is_not_configured(): void
    {
        Storage::fake('public');
        Mail::fake();
        config(['mail.admin_address' => null]);

        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->post(route('pengajuan.store'), $this->validPayload());

        $pengajuan = Pengajuan::firstOrFail();

        $response->assertRedirect(route('pengajuan.show', $pengajuan->id));
        Mail::assertNothingSent();
    }

    public function test_submitting_pengajuan_still_succeeds_when_mail_delivery_fails(): void
    {
        Storage::fake('public');
        config(['mail.admin_address' => 'portaldesajarak@gmail.com']);

        Mail::shouldReceive('to')
            ->once()
            ->with('portaldesajarak@gmail.com')
            ->andThrow(new RuntimeException('SMTP connection refused'));

        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->post(route('pengajuan.store'), $this->validPayload());

        $pengajuan = Pengajuan::firstOrFail();

        $response->assertRedirect(route('pengajuan.show', $pengajuan->id));
        $this->assertModelExists($pengajuan);
    }

    public function test_invalid_pengajuan_does_not_send_admin_notification_email(): void
    {
        Mail::fake();
        config(['mail.admin_address' => 'portaldesajarak@gmail.com']);

        $user = User::factory()->create(['is_admin' => false]);
        $payload = $this->validPayload();
        unset($payload['file_proposal']);

        $response = $this->actingAs($user)->post(route('pengajuan.store'), $payload);

        $response->assertSessionHasErrors('file_proposal');
        $this->assertDatabaseCount('pengajuans', 0);
        Mail::assertNothingSent();
    }

    public function test_admin_notification_mailable_renders_submission_details_and_escapes_html(): void
    {
        $this->travelTo('2026-12-06 13:15:00');

        $user = User::factory()->create(['is_admin' => false]);
        $pengajuan = Pengajuan::create([
            'user_id' => $user->id,
            'nama_lengkap' => 'Adam Rahmatulloh',
            'nim' => '24051204162',
            'universitas' => 'Universitas Negeri Surabaya',
            'nama_instansi' => 'Universitas Negeri Surabaya',
            'fakultas' => 'Teknik',
            'program_studi' => 'Teknik',
            'no_hp' => '081234567890',
            'email_pemohon' => 'adam@example.com',
            'jenis_kegiatan' => 'kkn',
            'judul_kerjasama' => 'Program <script>alert(1)</script> Desa',
            'lokasi' => 'Dusun Jarak Lor',
            'jumlah_peserta' => 12,
            'tanggal_mulai' => '2026-12-10',
            'tanggal_selesai' => '2026-12-30',
            'dosen_pembimbing' => 'Dr. Budi Santoso',
            'status' => 'Menunggu Verifikasi',
        ]);

        $kode = 'PGJ-'.str_pad((string) $pengajuan->id, 3, '0', STR_PAD_LEFT);
        $mailable = new PengajuanBaruAdminMail($pengajuan);

        $mailable->assertHasSubject("[SatuJarak] Pengajuan Baru #{$kode} — KKN: Program <script>alert(1)</script> Desa");
        $mailable->assertHasReplyTo('adam@example.com', 'Adam Rahmatulloh');
        $mailable->assertSeeInHtml("#{$kode}");
        $mailable->assertSeeInHtml('06/12/2026 20:15 WIB');
        $mailable->assertSeeInHtml('KKN');
        $mailable->assertSeeInHtml('Adam Rahmatulloh');
        $mailable->assertSeeInHtml('24051204162');
        $mailable->assertSeeInHtml('Universitas Negeri Surabaya');
        $mailable->assertSeeInHtml('Teknik');
        $mailable->assertSeeInHtml('12 Orang');
        $mailable->assertSeeInHtml('10/12/2026 s.d. 30/12/2026');
        $mailable->assertSeeInHtml('Dr. Budi Santoso');
        $mailable->assertSeeInHtml(route('admin.pengajuan.show', $pengajuan->id));
        $mailable->assertSeeInHtml(route('admin.login.form'));
        $mailable->assertSeeInHtml('Program &lt;script&gt;alert(1)&lt;/script&gt; Desa', false);
        $mailable->assertDontSeeInHtml('<script>alert(1)</script>', false);

        $mailable->assertSeeInText("#{$kode}");
        $mailable->assertSeeInText('KKN');
        $mailable->assertSeeInText('Adam Rahmatulloh');
        $mailable->assertSeeInText(route('admin.pengajuan.show', $pengajuan->id));
        $mailable->assertSeeInText(route('admin.login.form'));

        $this->travelBack();
    }

    public function test_admin_mail_uses_same_domain_reply_to_when_applicant_reply_to_is_disabled(): void
    {
        config([
            'mail.admin_reply_to_applicant' => false,
            'mail.support_reply_to.address' => 'layanan@satujarak.web.id',
            'mail.support_reply_to.name' => 'Layanan Desa Jarak',
        ]);

        $user = User::factory()->create(['is_admin' => false]);
        $pengajuan = Pengajuan::create([
            'user_id' => $user->id,
            'nama_lengkap' => 'Adam Rahmatulloh',
            'nama_instansi' => 'Universitas Negeri Surabaya',
            'email_pemohon' => 'adam@gmail.com',
            'no_hp' => '081234567890',
            'jenis_kegiatan' => 'kkn',
            'judul_kerjasama' => 'KKN Desa Jarak',
            'status' => 'Menunggu Verifikasi',
        ]);

        $mailable = new PengajuanBaruAdminMail($pengajuan);

        $this->assertTrue($mailable->hasReplyTo('layanan@satujarak.web.id', 'Layanan Desa Jarak'));
        $this->assertFalse($mailable->hasReplyTo('adam@gmail.com'));
        $this->assertSame('OOF, AutoReply', $mailable->headers()->text['X-Auto-Response-Suppress'] ?? null);
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(): array
    {
        return [
            'nama_lengkap' => 'Adam Rahmatulloh',
            'nim' => '24051204162',
            'universitas' => 'Universitas Negeri Surabaya',
            'fakultas' => 'Teknik',
            'no_hp' => '081234567890',
            'email' => 'adam@example.com',
            'jenis_permohonan' => 'kkn',
            'judul_kegiatan' => 'Reboisasi Desa Jarak',
            'lokasi' => 'Dusun Jarak Lor',
            'jumlah_peserta' => 10,
            'tanggal_mulai' => '2026-12-10',
            'tanggal_selesai' => '2026-12-30',
            'dosen_pembimbing' => 'Dr. Budi Santoso',
            'file_proposal' => UploadedFile::fake()->create('proposal.pdf', 100, 'application/pdf'),
        ];
    }
}
