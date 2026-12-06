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
use Illuminate\Support\Str;

class PengajuanBaruAdminMail extends Mailable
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
        $jenis = $this->jenisKegiatanFormatted();
        $judul = Str::limit((string) ($this->pengajuan->judul_kerjasama ?: 'Pengajuan Kerja Sama'), 70);

        $replyTo = [];
        if (config('mail.admin_reply_to_applicant', true) && filled($this->pengajuan->email_pemohon) && filter_var($this->pengajuan->email_pemohon, FILTER_VALIDATE_EMAIL)) {
            $replyTo[] = new Address(
                $this->pengajuan->email_pemohon,
                $this->pengajuan->nama_lengkap ?: null
            );
        } elseif (filled(config('mail.support_reply_to.address')) && filter_var(config('mail.support_reply_to.address'), FILTER_VALIDATE_EMAIL)) {
            $replyTo[] = new Address(
                (string) config('mail.support_reply_to.address'),
                config('mail.support_reply_to.name') ?: null
            );
        }

        return new Envelope(
            replyTo: $replyTo,
            subject: "[SatuJarak] Pengajuan Baru #{$kode} — {$jenis}: {$judul}",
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
        $tanggalMulai = $this->pengajuan->tanggal_mulai?->format('d/m/Y');
        $tanggalSelesai = $this->pengajuan->tanggal_selesai?->format('d/m/Y');
        $periode = ($tanggalMulai || $tanggalSelesai)
            ? ($tanggalMulai ?: '-').' s.d. '.($tanggalSelesai ?: '-')
            : '-';

        return new Content(
            view: 'emails.admin.pengajuan-baru',
            text: 'emails.admin.pengajuan-baru-text',
            with: [
                'kode' => $this->kodePengajuan(),
                'jenisKegiatan' => $this->jenisKegiatanFormatted(),
                'status' => $this->pengajuan->status ?: 'Menunggu Verifikasi',
                'tanggalMasuk' => ($this->pengajuan->created_at ?? now())->timezone('Asia/Jakarta')->format('d/m/Y H:i').' WIB',
                'periodePelaksanaan' => $periode,
                'detailUrl' => route('admin.pengajuan.show', $this->pengajuan->id),
                'adminLoginUrl' => route('admin.login.form'),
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
}
