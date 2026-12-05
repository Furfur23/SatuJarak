<?php

namespace Tests\Feature;

use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengajuanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_user_can_view_own_pengajuan(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $pengajuan = Pengajuan::create([
            'user_id' => $user->id,
            'nama_lengkap' => 'Budi Santoso',
            'email_pemohon' => 'budi@example.com',
            'no_hp' => '081234567890',
            'nama_instansi' => 'Universitas Indonesia',
            'jenis_kegiatan' => 'KKN',
            'judul_kerjasama' => 'Program Desa Cerdas',
            'status' => 'Menunggu Verifikasi',
        ]);

        $response = $this->actingAs($user)->get(route('pengajuan.show', $pengajuan->id));

        $response->assertStatus(200);
        $response->assertSee('Budi Santoso');
        $response->assertSee('Menunggu Verifikasi');
        $response->assertSee('notifikasi Gmail');
        $response->assertDontSee('dipersilahkan mengunduh kitir persetujuan');
    }

    public function test_user_cannot_view_others_pengajuan(): void
    {
        $owner = User::factory()->create(['is_admin' => false]);
        $otherUser = User::factory()->create(['is_admin' => false]);

        $pengajuan = Pengajuan::create([
            'user_id' => $owner->id,
            'nama_lengkap' => 'Pemohon Asli',
            'email_pemohon' => 'pemohon@example.com',
            'no_hp' => '081234567890',
            'nama_instansi' => 'Universitas Asli',
            'jenis_kegiatan' => 'Riset',
            'judul_kerjasama' => 'Penelitian Tanaman',
            'status' => 'Sedang Diproses',
        ]);

        $response = $this->actingAs($otherUser)->get(route('pengajuan.show', $pengajuan->id));

        $response->assertStatus(403);
    }

    public function test_admin_can_view_any_pengajuan(): void
    {
        $owner = User::factory()->create(['is_admin' => false]);
        $admin = User::factory()->create(['is_admin' => true]);

        $pengajuan = Pengajuan::create([
            'user_id' => $owner->id,
            'nama_lengkap' => 'Warga Pemohon',
            'email_pemohon' => 'warga@example.com',
            'no_hp' => '081234567890',
            'nama_instansi' => 'UNESA',
            'jenis_kegiatan' => 'KKN',
            'judul_kerjasama' => 'KKN Tematik',
            'status' => 'Sedang Diproses',
        ]);

        $response = $this->actingAs($admin)->get(route('pengajuan.show', $pengajuan->id));

        $response->assertStatus(200);
        $response->assertSee('Warga Pemohon');
    }

    public function test_user_with_submissions_sees_history_and_detail_button_on_index(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $pengajuan = Pengajuan::create([
            'user_id' => $user->id,
            'nama_lengkap' => 'Madam Test',
            'email_pemohon' => 'madam@example.com',
            'no_hp' => '081234567890',
            'nama_instansi' => 'UNESA Test',
            'jenis_kegiatan' => 'KKN',
            'judul_kerjasama' => 'Program Pemberdayaan',
            'status' => 'Menunggu Verifikasi',
        ]);

        $response = $this->actingAs($user)->get(route('pengajuan.index'));

        $response->assertStatus(200);
        $response->assertSee('Riwayat Pengajuan Saya');
        $response->assertSee('Program Pemberdayaan');
        $response->assertSee('Lihat Detail');
        $response->assertSee(route('pengajuan.show', $pengajuan->id));
    }

    public function test_user_without_submissions_sees_empty_state_on_list(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $response = $this->actingAs($user)->get(route('pengajuan.index', ['action' => 'list']));

        $response->assertStatus(200);
        $response->assertSee('Belum Ada Pengajuan');
        $response->assertSee('Buat Pengajuan Sekarang');
    }

    public function test_finished_pengajuan_renders_kitir_tanda_bukti_pengurusan(): void
    {
        $user = User::factory()->create(['is_admin' => false]);
        $pengajuan = Pengajuan::create([
            'user_id' => $user->id,
            'nama_lengkap' => 'Adam Rahmatulloh',
            'nim' => '24051204162',
            'email_pemohon' => 'adam@example.com',
            'no_hp' => '081234567890',
            'nama_instansi' => 'Universitas Negeri Surabaya',
            'program_studi' => 'Teknik Informatika',
            'jenis_kegiatan' => 'kkn',
            'judul_kerjasama' => 'Digitalisasi Layanan Desa',
            'status' => 'Selesai',
        ]);

        $detailResponse = $this->actingAs($user)->get(route('pengajuan.show', $pengajuan->id));
        $detailResponse->assertOk();
        $detailResponse->assertSee('dipersilahkan mengunduh kitir persetujuan');

        $response = $this->actingAs($user)->get(route('pengajuan.surat', $pengajuan->id));

        $response->assertOk();
        $response->assertSee('Tanda Bukti Pengurusan Dokumen');
        $response->assertSee('<strong>KKN</strong>', false);
        $response->assertDontSee('<strong>kkn</strong>', false);
        $response->assertSee('dengan judul');
        $response->assertSee('Digitalisasi Layanan Desa');
        $response->assertDontSee('(Digitalisasi Layanan Desa)');
        $response->assertSee('Adam Rahmatulloh');
        $response->assertSee('24051204162');
        $response->assertSee('asal instansi');
        $response->assertSee('Universitas Negeri Surabaya');
        $response->assertSee('Fakultas');
        $response->assertSee('Teknik Informatika');
        $response->assertDontSee('(Teknik Informatika)');
        $response->assertDontSee('@if');
        $response->assertDontSee('@endif');
        $response->assertDontSee('#SATUJARAKDESAJARAK');
        $response->assertSee('Loby Utama');
        $response->assertSee('08.00 - 13.00 WIB');
        $response->assertSee('bukan surat persetujuan resmi langsung');
        $response->assertSee('Tanggal Mengajukan');
        $response->assertSee('Nama Pengaju');
        $response->assertSee('Tanda Tangan Pengaju');
        $response->assertDontSee('SURAT KETERANGAN PERSETUJUAN');
    }
}
