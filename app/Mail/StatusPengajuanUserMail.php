<?php

namespace App\Mail;

use App\Models\Pengajuan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Headers;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class StatusPengajuanUserMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public Pengajuan $pengajuan) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $kode = $this->kodePengajuan();
        $subject = match ($this->pengajuan->status) {
            'Selesai' => "[SatuJarak] Pengajuan #{$kode} Disetujui — Silakan Unduh Kitir Persetujuan",
            'Ditolak' => "[SatuJarak] Pengajuan #{$kode} Ditolak — Pemberitahuan Desa Jarak",
            default => "[SatuJarak] Pengajuan #{$kode} Sedang Diproses — Periksa Catatan Admin",
        };

        $configuredReplyTo = config('mail.support_reply_to.address');
        $replyAddress = filled($configuredReplyTo)
            ? (string) $configuredReplyTo
            : (config('mail.admin_address') ?: config('mail.from.address'));
        $replyName = filled($configuredReplyTo)
            ? (string) (config('mail.support_reply_to.name') ?: 'Layanan Desa Jarak')
            : 'Admin Desa Jarak';

        $replyTo = [];
        if (filled($replyAddress) && filter_var($replyAddress, FILTER_VALIDATE_EMAIL)) {
            $replyTo[] = new Address($replyAddress, $replyName);
        }

        return new Envelope(
            replyTo: $replyTo,
            subject: $subject,
        );
    }

    /**
     * Get the message headers.
     */
    public function headers(): Headers
    {
        return new Headers(
            text: [
                'X-Auto-Response-Suppress' => 'OOF, AutoReply',
            ],
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $isApproved = $this->pengajuan->status === 'Selesai';
        $theme = $this->statusTheme();
        $tanggalMulai = $this->pengajuan->tanggal_mulai?->format('d/m/Y');
        $tanggalSelesai = $this->pengajuan->tanggal_selesai?->format('d/m/Y');
        $periode = ($tanggalMulai || $tanggalSelesai)
            ? ($tanggalMulai ?: '-').' s.d. '.($tanggalSelesai ?: '-')
            : '-';

        $kitirUrl = $isApproved
            ? URL::temporarySignedRoute(
                'pengajuan.kitir.signed',
                now()->addDays(30),
                ['pengajuan' => $this->pengajuan->id]
            )
            : null;

        return new Content(
            view: 'emails.user.status-pengajuan',
            text: 'emails.user.status-pengajuan-text',
            with: [
                'kode' => $this->kodePengajuan(),
                'jenisKegiatan' => $this->jenisKegiatanFormatted(),
                'isApproved' => $isApproved,
                'theme' => $theme,
                'tanggalUpdate' => ($this->pengajuan->updated_at ?? now())->timezone('Asia/Jakarta')->format('d/m/Y H:i').' WIB',
                'periodePelaksanaan' => $periode,
                'detailUrl' => route('pengajuan.show', $this->pengajuan->id),
                'kitirUrl' => $kitirUrl,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [];
    }

    private function kodePengajuan(): string
    {
        return 'PGJ-'.str_pad((string) $this->pengajuan->id, 3, '0', STR_PAD_LEFT);
    }

    private function jenisKegiatanFormatted(): string
    {
        $raw = trim((string) $this->pengajuan->jenis_kegiatan);

        if ($raw === '') {
            return 'KKN / Riset';
        }

        return preg_replace('/\bkkn\b/i', 'KKN', ucfirst($raw)) ?: 'KKN / Riset';
    }

    /**
     * @return array{
     *     header_bg: string,
     *     header_sub: string,
     *     badge_label: string,
     *     badge_bg: string,
     *     badge_border: string,
     *     badge_color: string,
     *     heading: string,
     *     lead: string,
     *     body_message: string,
     *     note_label: string,
     *     note_bg: string,
     *     note_border: string,
     *     note_color: string,
     * }
     */
    private function statusTheme(): array
    {
        return match ($this->pengajuan->status) {
            'Selesai' => [
                'header_bg' => '#0B3828',
                'header_sub' => '#D8EDE2',
                'badge_label' => 'Selesai (Disetujui)',
                'badge_bg' => '#DCFCE7',
                'badge_border' => '#BBF7D0',
                'badge_color' => '#166534',
                'heading' => 'Pengajuan Anda Telah Disetujui',
                'lead' => 'Berkas permohonan Anda telah diverifikasi oleh Admin Desa Jarak.',
                'body_message' => 'Pengajuan Anda telah disetujui. Anda dipersilahkan mengunduh dan mencetak kitir persetujuan melalui tombol di bawah ini, lalu menunjukkannya kepada petugas di Loby Utama Kantor Desa Jarak pada jam kerja (08.00 - 13.00 WIB) untuk pengurusan dan pengambilan surat persetujuan resmi.',
                'note_label' => 'Catatan dari Petugas Admin Desa',
                'note_bg' => '#F0FDF4',
                'note_border' => '#BBF7D0',
                'note_color' => '#166534',
            ],
            'Ditolak' => [
                'header_bg' => '#7F1D1D',
                'header_sub' => '#FECACA',
                'badge_label' => 'Ditolak',
                'badge_bg' => '#FEE2E2',
                'badge_border' => '#FECACA',
                'badge_color' => '#991B1B',
                'heading' => 'Pengajuan Belum Dapat Disetujui',
                'lead' => 'Admin Desa Jarak telah meninjau permohonan yang Anda kirimkan.',
                'body_message' => 'Mohon maaf, permohonan pengajuan Anda saat ini berstatus Ditolak. Silakan periksa alasan penolakan dari petugas admin di bawah ini atau buka halaman detail pengajuan Anda untuk informasi lebih lanjut.',
                'note_label' => 'Alasan Penolakan dari Petugas Admin Desa',
                'note_bg' => '#FEF2F2',
                'note_border' => '#FECACA',
                'note_color' => '#991B1B',
            ],
            default => [
                'header_bg' => '#0B3828',
                'header_sub' => '#D8EDE2',
                'badge_label' => 'Sedang Diproses',
                'badge_bg' => '#FEF3C7',
                'badge_border' => '#FDE68A',
                'badge_color' => '#92400E',
                'heading' => 'Pembaruan Status Pengajuan Anda',
                'lead' => 'Admin Desa Jarak telah memperbarui status atau memberikan catatan untuk permohonan Anda.',
                'body_message' => 'Pengajuan Anda saat ini berstatus Sedang Diproses. Apabila petugas menyertakan catatan perbaikan data atau berkas di bawah ini, mohon segera ditindaklanjuti agar proses verifikasi dapat dilanjutkan.',
                'note_label' => 'Catatan / Instruksi Perbaikan dari Admin Desa',
                'note_bg' => '#FFFBEB',
                'note_border' => '#FDE68A',
                'note_color' => '#92400E',
            ],
        };
    }
}
