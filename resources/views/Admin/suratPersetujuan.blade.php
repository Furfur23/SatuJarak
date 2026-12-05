
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kitir Tanda Bukti Pengurusan Dokumen — Desa Jarak</title>
    <!-- Favicon / Logo Satu Jarak -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: "Times New Roman", Georgia, serif;
            font-size: 11.5pt;
            color: #111;
            margin: 32px auto;
            padding: 0 36px;
            max-width: 820px;
            line-height: 1.55;
            background: #fff;
        }

        /* TOMBOL CETAK */
        .actions {
            text-align: center;
            margin-bottom: 24px;
        }

        .actions button {
            padding: 10px 22px;
            cursor: pointer;
            border: none;
            border-radius: 6px;
            background: #0B3828;
            color: #fff;
            font-family: system-ui, -apple-system, sans-serif;
            font-size: 14px;
            font-weight: 600;
        }

        .actions button:hover {
            background: #15533F;
        }

        /* KOP SURAT (Mengacu Referensi) */
        .header {
            border-bottom: 1.5px solid #9ca3af;
            padding-bottom: 14px;
            margin-bottom: 28px;
        }

        .kop-table {
            width: 100%;
            border-collapse: collapse;
        }

        .kop-table td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        .logo {
            width: 90px;
            padding-right: 12px !important;
            text-align: left;
        }

        .logo img {
            width: 78px;
            height: 78px;
            object-fit: contain;
            display: block;
        }

        .kop-title {
            border-left: 1px solid #d1d5db !important;
            padding-left: 14px !important;
            text-align: left;
            font-family: "Times New Roman", Georgia, serif;
        }

        .kop-title h3 {
            margin: 0;
            font-size: 12.5pt;
            font-weight: bold;
            letter-spacing: 0.3px;
            line-height: 1.3;
        }

        .kop-title h2 {
            margin: 2px 0 0;
            font-size: 14.5pt;
            font-weight: bold;
            letter-spacing: 0.4px;
            line-height: 1.25;
        }

        .kop-contact {
            text-align: right;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.2pt;
            line-height: 1.45;
            color: #222;
            width: 235px;
        }

        .kop-contact p {
            margin: 0;
        }

        .kop-contact strong {
            font-weight: 700;
        }

        /* JUDUL KITIR */
        .title {
            text-align: center;
            margin: 24px 0 22px;
        }

        .title h3 {
            margin: 0;
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .title p {
            margin: 3px 0 0;
            font-size: 11pt;
        }

        /* ISI KITIR */
        .content {
            text-align: justify;
        }

        .content p {
            margin: 0 0 14px;
        }

        .content .indent-block {
            padding-left: 36px;
        }

        .meta-code {
            font-size: 10pt;
            color: #374151;
            margin-top: 2px;
        }

        /* TABEL FORMULIR PENGAJU */
        table.form-table {
            width: 100%;
            margin: 22px 0 36px;
            border-collapse: collapse;
            table-layout: fixed;
        }

        table.form-table td {
            border: 1px solid #222;
            padding: 10px 12px;
            vertical-align: top;
            font-size: 11pt;
        }

        table.form-table td.label-col {
            width: 34%;
            font-weight: normal;
        }

        table.form-table td.value-col {
            width: 66%;
        }

        table.form-table tr.signature-row td {
            height: 92px;
        }

        /* FOOTER CATATAN (Mengacu Referensi) */
        .doc-footer {
            margin-top: 24px;
            font-family: Arial, Helvetica, sans-serif;
        }

        .footer-box {
            border-top: 1px solid #9ca3af;
            padding-top: 8px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 155px;
            flex-shrink: 0;
        }

        .footer-brand img {
            width: 30px;
            height: 30px;
            object-fit: contain;
        }

        .footer-brand-text {
            font-size: 8.5pt;
            font-weight: 700;
            line-height: 1.2;
            color: #0B3828;
        }

        .footer-brand-sub {
            display: block;
            font-size: 7.5pt;
            font-weight: 400;
            color: #4b5563;
        }

        .footer-notes {
            font-size: 7.5pt;
            line-height: 1.4;
            color: #222;
        }

        .footer-notes strong {
            display: block;
            margin-bottom: 1px;
        }

        .footer-notes ol {
            margin: 0;
            padding-left: 14px;
        }

        @media print {
            @page {
                size: A4;
                margin: 18mm 20mm;
            }

            body {
                max-width: none;
                margin: 0;
                padding: 0;
            }

            .actions {
                display: none;
            }
        }
    </style>
</head>

<body>

    <!-- TOMBOL CETAK -->
    <div class="actions">
        <button onclick="window.print()">Cetak Kitir / Tanda Bukti</button>
    </div>

    <!-- KOP SURAT -->
    <div class="header">
        <table class="kop-table">
            <tr>
                <td class="logo">
                    <img
                        src="{{ asset('images/logo_kediri.png') }}"
                        alt="Logo Kabupaten Kediri"
                    >
                </td>

                <td class="kop-title">
                    <h3>PEMERINTAH KABUPATEN KEDIRI</h3>
                    <h3>KECAMATAN PLOSOKLATEN</h3>
                    <h2>PEMERINTAH DESA JARAK</h2>
                </td>

                <td class="kop-contact">
                    <p><strong>Kantor Desa Jarak</strong></p>
                    <p>Jarak Lor, Jarak, Kec. Plosoklaten</p>
                    <p>Kabupaten Kediri, Jawa Timur 64175</p>
                    <p><strong>E.</strong> desajarak204@gmail.com</p>
                    <p><strong>www.desajarak.com</strong></p>
                </td>
            </tr>
        </table>
    </div>

    <!-- JUDUL KITIR -->
    <div class="title">
        <h3>Tanda Bukti Pengurusan Dokumen</h3>
        <p>Tanggal: {{ ($pengajuan->created_at ?? now())->timezone('Asia/Jakarta')->format('d/m/Y H.i.s') }}</p>
    </div>

    <!-- ISI KITIR -->
    <div class="content">
        @php
            $jenisKegiatanFormatted = preg_replace('/\bkkn\b/i', 'KKN', ucfirst(trim((string) $pengajuan->jenis_kegiatan))) ?: 'KKN / Riset';
            $identitasPemohon = ['oleh pemohon <strong>'.e($pengajuan->nama_lengkap).'</strong>'];

            if ($pengajuan->nim) {
                $identitasPemohon[] = 'dengan NIM <strong>'.e($pengajuan->nim).'</strong>';
            }

            if ($pengajuan->nama_instansi) {
                $identitasPemohon[] = 'asal instansi <strong>'.e($pengajuan->nama_instansi).'</strong>';
            }

            if ($pengajuan->program_studi) {
                $identitasPemohon[] = 'Fakultas <strong>'.e($pengajuan->program_studi).'</strong>';
            }
        @endphp
        <p>
            Dinyatakan bahwa telah masuk persyaratan berupa dokumen untuk permohonan
            <strong>{{ $jenisKegiatanFormatted }}</strong>
            @if ($pengajuan->judul_kerjasama)
                dengan judul <strong>{{ $pengajuan->judul_kerjasama }}</strong>
            @endif
            {!! implode(', ', $identitasPemohon) !!}.
        </p>

        <div class="indent-block">
            <p>
                Tanda bukti ini <strong>WAJIB</strong> di-print dan ditunjukkan kepada petugas di
                <strong>Loby Utama</strong> Kantor Desa Jarak saat pengambilan.
            </p>

            <p>
                <strong>
                    Pengurusan dan pengambilan surat persetujuan resmi dilakukan pada jam kerja
                    pukul 08.00 - 13.00 WIB.
                </strong>
            </p>
        </div>

        <p>
            Kitir tanda pengurusan ini sah sebagai bukti bahwa berkas pengajuan
            <strong>{{ $jenisKegiatanFormatted }}</strong> telah diterima dan diverifikasi melalui sistem
            <strong>SatuJarak</strong> sebagai pengantar sebelum mendapatkan <strong>persetujuan resmi dari Pemerintah Desa Jarak</strong>
        </p>

        <!-- TABEL FORMULIR -->
        <table class="form-table">
            <tr>
                <td class="label-col">Tanggal Mengajukan</td>
                <td class="value-col"></td>
            </tr>
            <tr>
                <td class="label-col">Nama Pengaju</td>
                <td class="value-col"></td>
            </tr>
            <tr class="signature-row">
                <td class="label-col">Tanda Tangan Pengaju</td>
                <td class="value-col"></td>
            </tr>
        </table>
    </div>

    <!-- FOOTER CATATAN -->
    <div class="doc-footer">
        <div class="footer-box">
            <div class="footer-brand">
                <img src="{{ asset('images/logo.png') }}" alt="Logo SatuJarak">
                <div class="footer-brand-text">
                    SatuJarak
                    <span class="footer-brand-sub">Pelayanan Publik Desa</span>
                </div>
            </div>

            <div class="footer-notes">
                <strong>Catatan:</strong>
                <ol>
                    <li>Kitir ini merupakan tanda bukti pengurusan dokumen sebelum diterbitkannya surat persetujuan resmi dari Pemerintah Desa Jarak, bukan surat persetujuan resmi langsung.</li>
                    <li>Tanda bukti wajib dicetak (print) dan ditunjukkan kepada petugas di Loby Utama Kantor Desa Jarak pada jam kerja (08.00 - 13.00 WIB).</li>
                    <li>Pelaksanaan kegiatan ({{ $pengajuan->tanggal_mulai?->format('d-m-Y') ?: '-' }} s.d. {{ $pengajuan->tanggal_selesai?->format('d-m-Y') ?: '-' }}) baru dapat dijalankan setelah menerima surat persetujuan resmi dari Desa Jarak.</li>
                </ol>
            </div>
        </div>
    </div>

</body>
</html>
