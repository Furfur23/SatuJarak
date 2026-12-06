<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembaruan Status Pengajuan — SatuJarak</title>
</head>
<body style="margin:0; padding:0; background-color:#F2F6F3; font-family:'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color:#1C231F; -webkit-font-smoothing:antialiased;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F2F6F3; padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:620px; background-color:#FFFFFF; border-radius:16px; overflow:hidden; border:1px solid #E2ECE6;">
                    <!-- Header -->
                    <tr>
                        <td style="background-color:{{ $theme['header_bg'] }}; padding:26px 32px; color:#FFFFFF;">
                            <div style="font-size:12px; font-weight:700; letter-spacing:1.2px; text-transform:uppercase; color:#D8EDE2; margin-bottom:6px;">
                                SATUJARAK &middot; PEMERINTAH DESA JARAK
                            </div>
                            <h1 style="margin:0; font-size:22px; line-height:1.3; font-weight:700; color:#FFFFFF;">
                                {{ $theme['heading'] }}
                            </h1>
                            <p style="margin:8px 0 0; font-size:14px; line-height:1.5; color:{{ $theme['header_sub'] }};">
                                {{ $theme['lead'] }}
                            </p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:28px 32px;">
                            <!-- Status & Code Summary -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F7FAF8; border:1px solid #E5ECE8; border-radius:12px; margin-bottom:20px;">
                                <tr>
                                    <td style="padding:16px 18px;">
                                        <div style="font-size:12px; color:#5F736B; margin-bottom:4px;">Kode Pengajuan</div>
                                        <div style="font-size:18px; font-weight:800; color:#0B3828;">#{{ $kode }}</div>
                                        <div style="font-size:12.5px; color:#5F736B; margin-top:4px;">Diperbarui pada {{ $tanggalUpdate }}</div>
                                    </td>
                                    <td align="right" valign="middle" style="padding:16px 18px;">
                                        <span style="display:inline-block; background-color:{{ $theme['badge_bg'] }}; color:{{ $theme['badge_color'] }}; font-size:12px; font-weight:700; padding:6px 12px; border-radius:999px; border:1px solid {{ $theme['badge_border'] }};">
                                            {{ $theme['badge_label'] }}
                                        </span>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 12px; font-size:14.5px; line-height:1.65; color:#24352E;">
                                Halo <strong>{{ $pengajuan->nama_lengkap }}</strong>,
                            </p>

                            <p style="margin:0 0 20px; font-size:14.5px; line-height:1.65; color:#24352E;">
                                {{ $theme['body_message'] }}
                            </p>

                            @if (filled($pengajuan->catatan_admin))
                                <!-- Catatan Admin -->
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:{{ $theme['note_bg'] }}; border:1px solid {{ $theme['note_border'] }}; border-radius:12px; margin-bottom:22px;">
                                    <tr>
                                        <td style="padding:16px 18px; color:{{ $theme['note_color'] }};">
                                            <div style="font-size:12.5px; font-weight:700; margin-bottom:6px;">
                                                {{ $theme['note_label'] }}:
                                            </div>
                                            <div style="font-size:14px; line-height:1.6;">
                                                {{ $pengajuan->catatan_admin }}
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            <!-- Ringkasan Pengajuan -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse:collapse; margin-bottom:24px; font-size:14px;">
                                <tr>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#5F736B; width:38%; vertical-align:top;">Jenis Permohonan</td>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#173D30; font-weight:700; vertical-align:top;">{{ $jenisKegiatan }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#5F736B; vertical-align:top;">Judul Kegiatan</td>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#173D30; font-weight:700; vertical-align:top;">{{ $pengajuan->judul_kerjasama ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#5F736B; vertical-align:top;">Universitas / Instansi</td>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#1C231F; vertical-align:top;">{{ $pengajuan->universitas ?: ($pengajuan->nama_instansi ?: '-') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px; color:#5F736B; vertical-align:top;">Periode Pelaksanaan</td>
                                    <td style="padding:10px 12px; color:#1C231F; vertical-align:top;">{{ $periodePelaksanaan }}</td>
                                </tr>
                            </table>

                            @if ($isApproved && $kitirUrl)
                                <!-- Instruksi Kitir -->
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F7FAF8; border:1px solid #DCEFE6; border-radius:12px; margin-bottom:22px;">
                                    <tr>
                                        <td style="padding:15px 18px; font-size:13.5px; line-height:1.6; color:#173D30;">
                                            <strong>Langkah Pengambilan Surat Persetujuan Resmi:</strong><br>
                                            1. Unduh dan <strong>print kitir persetujuan</strong> melalui tombol hijau di bawah ini.<br>
                                            2. Tunjukkan kitir kepada petugas di <strong>Loby Utama Kantor Desa Jarak</strong>.<br>
                                            3. Jam kerja pelayanan: <strong>08.00 - 13.00 WIB</strong>.
                                        </td>
                                    </tr>
                                </table>

                                <!-- CTA Utama: Unduh / Cetak Kitir langsung dari Gmail -->
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:14px;">
                                    <tr>
                                        <td align="center">
                                            <a href="{{ $kitirUrl }}" target="_blank" style="display:inline-block; background-color:#0B3828; color:#FFFFFF; text-decoration:none; font-size:14.5px; font-weight:700; padding:13px 26px; border-radius:999px;">
                                                Unduh / Cetak Kitir Persetujuan &rarr;
                                            </a>
                                        </td>
                                    </tr>
                                </table>

                                <p style="margin:0 0 18px; font-size:12.5px; line-height:1.5; color:#5F736B; text-align:center;">
                                    Atau buka halaman akun Anda di
                                    <a href="{{ $detailUrl }}" target="_blank" style="color:#0B3828; font-weight:600; text-decoration:underline;">Detail Pengajuan SatuJarak</a>.
                                </p>
                            @else
                                <!-- CTA: Detail Pengajuan -->
                                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:18px;">
                                    <tr>
                                        <td align="center">
                                            <a href="{{ $detailUrl }}" target="_blank" style="display:inline-block; background-color:#0B3828; color:#FFFFFF; text-decoration:none; font-size:14.5px; font-weight:700; padding:13px 26px; border-radius:999px;">
                                                Lihat Detail Pengajuan &rarr;
                                            </a>
                                        </td>
                                    </tr>
                                </table>
                            @endif
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#F7FAF8; border-top:1px solid #E5ECE8; padding:18px 32px; text-align:center; font-size:12px; line-height:1.5; color:#6B7D75;">
                            Email ini dikirim otomatis oleh sistem <strong>SatuJarak</strong>.<br>
                            Pemerintah Desa Jarak, Jarak Lor, Kec. Plosoklaten, Kabupaten Kediri, Jawa Timur 64175.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
