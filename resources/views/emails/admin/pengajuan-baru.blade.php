<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Baru Masuk — SatuJarak</title>
</head>
<body style="margin:0; padding:0; background-color:#F2F6F3; font-family:'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color:#1C231F; -webkit-font-smoothing:antialiased;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F2F6F3; padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:620px; background-color:#FFFFFF; border-radius:16px; overflow:hidden; border:1px solid #E2ECE6;">
                    <!-- Header -->
                    <tr>
                        <td style="background-color:#0B3828; padding:26px 32px; color:#FFFFFF;">
                            <div style="font-size:12px; font-weight:700; letter-spacing:1.2px; text-transform:uppercase; color:#A8DFC2; margin-bottom:6px;">
                                SATUJARAK &middot; PEMERINTAH DESA JARAK
                            </div>
                            <h1 style="margin:0; font-size:22px; line-height:1.3; font-weight:700; color:#FFFFFF;">
                                Pengajuan Baru Masuk
                            </h1>
                            <p style="margin:8px 0 0; font-size:14px; line-height:1.5; color:#D8EDE2;">
                                Ada permohonan kegiatan baru dari pemohon yang menunggu verifikasi admin.
                            </p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:28px 32px;">
                            <!-- Status & Code Summary -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#F7FAF8; border:1px solid #E5ECE8; border-radius:12px; margin-bottom:22px;">
                                <tr>
                                    <td style="padding:16px 18px;">
                                        <div style="font-size:12px; color:#5F736B; margin-bottom:4px;">Kode Pengajuan</div>
                                        <div style="font-size:18px; font-weight:800; color:#0B3828;">#{{ $kode }}</div>
                                        <div style="font-size:12.5px; color:#5F736B; margin-top:4px;">Masuk pada {{ $tanggalMasuk }}</div>
                                    </td>
                                    <td align="right" valign="middle" style="padding:16px 18px;">
                                        <span style="display:inline-block; background-color:#FEF3C7; color:#92400E; font-size:12px; font-weight:700; padding:6px 12px; border-radius:999px; border:1px solid #FDE68A;">
                                            {{ $status }}
                                        </span>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 16px; font-size:14.5px; line-height:1.6; color:#24352E;">
                                Halo <strong>Admin Desa Jarak</strong>, berikut adalah ringkasan data pengajuan yang baru dikirim melalui portal SatuJarak:
                            </p>

                            <!-- Detail Table -->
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
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#5F736B; vertical-align:top;">Nama Pemohon</td>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#1C231F; font-weight:600; vertical-align:top;">{{ $pengajuan->nama_lengkap }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#5F736B; vertical-align:top;">NIM</td>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#1C231F; vertical-align:top;">{{ $pengajuan->nim ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#5F736B; vertical-align:top;">Universitas / Instansi</td>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#1C231F; vertical-align:top;">{{ $pengajuan->universitas ?: ($pengajuan->nama_instansi ?: '-') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#5F736B; vertical-align:top;">Fakultas / Prodi</td>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#1C231F; vertical-align:top;">{{ $pengajuan->fakultas ?: ($pengajuan->program_studi ?: '-') }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#5F736B; vertical-align:top;">Email Pemohon</td>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#1C231F; vertical-align:top;">
                                        <a href="mailto:{{ $pengajuan->email_pemohon }}" style="color:#0B3828; font-weight:600; text-decoration:underline;">{{ $pengajuan->email_pemohon }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#5F736B; vertical-align:top;">No. HP / WhatsApp</td>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#1C231F; vertical-align:top;">{{ $pengajuan->no_hp }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#5F736B; vertical-align:top;">Lokasi Kegiatan</td>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#1C231F; vertical-align:top;">{{ $pengajuan->lokasi ?: 'Desa Jarak' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#5F736B; vertical-align:top;">Jumlah Peserta</td>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#1C231F; vertical-align:top;">{{ $pengajuan->jumlah_peserta ? $pengajuan->jumlah_peserta.' Orang' : '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#5F736B; vertical-align:top;">Periode Pelaksanaan</td>
                                    <td style="padding:10px 12px; border-bottom:1px solid #E8EFEA; color:#1C231F; vertical-align:top;">{{ $periodePelaksanaan }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:10px 12px; color:#5F736B; vertical-align:top;">Dosen Pembimbing</td>
                                    <td style="padding:10px 12px; color:#1C231F; vertical-align:top;">{{ $pengajuan->dosen_pembimbing ?: '-' }}</td>
                                </tr>
                            </table>

                            <!-- Primary CTA -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-bottom:18px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $detailUrl }}" target="_blank" style="display:inline-block; background-color:#0B3828; color:#FFFFFF; text-decoration:none; font-size:14.5px; font-weight:700; padding:13px 26px; border-radius:999px;">
                                            Tinjau Detail Pengajuan &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0; font-size:12.5px; line-height:1.6; color:#5F736B; text-align:center;">
                                Jika belum masuk ke akun admin, silakan login terlebih dahulu melalui
                                <a href="{{ $adminLoginUrl }}" target="_blank" style="color:#0B3828; font-weight:600; text-decoration:underline;">Portal Admin SatuJarak</a>.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#F7FAF8; border-top:1px solid #E5ECE8; padding:18px 32px; text-align:center; font-size:12px; line-height:1.5; color:#6B7D75;">
                            Email ini dikirim otomatis oleh sistem <strong>SatuJarak</strong>.<br>
                            Pemerintah Desa Jarak, Kec. Plosoklaten, Kabupaten Kediri, Jawa Timur 64175.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
