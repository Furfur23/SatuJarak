
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Kitir Tanda Bukti Pengurusan Dokumen — Desa Jarak</title>
    <!-- Favicon / Logo Satu Jarak -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">
    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Times New Roman", Georgia, serif;
            font-size: 11.5pt;
            color: #111;
            line-height: 1.6;
            background: #E9EFEA;
            min-height: 100vh;
            padding: 24px 16px 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* TOMBOL CETAK */
        .actions {
            width: 210mm;
            max-width: 100%;
            text-align: center;
            margin-bottom: 18px;
        }

        .actions button {
            padding: 10px 24px;
            cursor: pointer;
            border: none;
            border-radius: 999px;
            background: #0B3828;
            color: #fff;
            font-family: system-ui, -apple-system, sans-serif;
            font-size: 14px;
            font-weight: 600;
            box-shadow: 0 2px 8px rgba(11, 56, 40, 0.22);
        }

        .actions button:hover {
            background: #15533F;
        }

        .actions-hint {
            margin-top: 8px;
            font-family: system-ui, -apple-system, sans-serif;
            font-size: 12px;
            color: #4b5e56;
        }

        /* LEMBAR KERTAS A4 (210mm x 297mm) */
        .a4-sheet {
            width: 210mm;
            min-height: 297mm;
            background: #FFFFFF;
            padding: 18mm 20mm;
            box-shadow: 0 12px 32px rgba(11, 56, 40, 0.14), 0 1px 4px rgba(0, 0, 0, 0.08);
            border-radius: 2px;
        }

        /* KOP SURAT (Mengacu Referensi) */
        .header {
            border-bottom: 1.5px solid #9ca3af;
            padding-bottom: 12px;
            margin-bottom: 24px;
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
            width: 74px;
            padding-right: 12px !important;
            text-align: left;
        }

        .logo img {
            width: 64px;
            height: 64px;
            object-fit: contain;
            display: block;
        }

        .kop-title {
            border-left: 1px solid #d1d5db !important;
            padding-left: 12px !important;
            text-align: left;
            font-family: "Times New Roman", Georgia, serif;
        }

        .kop-title h3 {
            margin: 0;
            font-size: 11pt;
            font-weight: bold;
            letter-spacing: 0.25px;
            line-height: 1.3;
        }

        .kop-title h2 {
            margin: 2px 0 0;
            font-size: 13.5pt;
            font-weight: bold;
            letter-spacing: 0.35px;
            line-height: 1.25;
        }

        .kop-contact {
            text-align: right;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 7.8pt;
            line-height: 1.42;
            color: #222;
            width: 195px;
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
            margin: 22px 0 20px;
        }

        .title h3 {
            margin: 0;
            font-size: 13pt;
            font-weight: bold;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .title p {
            margin: 4px 0 0;
            font-size: 10.5pt;
        }

        /* ISI KITIR */
        .content {
            text-align: justify;
        }

        .content p {
            margin: 0 0 14px;
        }

        .content .indent-block {
            padding-left: 28px;
            margin: 16px 0;
        }

        /* TABEL FORMULIR PENGAJU */
        table.form-table {
            width: 100%;
            margin: 22px 0 30px;
            border-collapse: collapse;
            table-layout: fixed;
        }

        table.form-table td {
            border: 1px solid #1f2937;
            padding: 10px 14px;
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
            height: 96px;
        }

        /* FOOTER CATATAN (Mengacu Referensi) */
        .doc-footer {
            margin-top: 22px;
            font-family: Arial, Helvetica, sans-serif;
        }

        .footer-box {
            border-top: 1px solid #9ca3af;
            padding-top: 10px;
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            min-width: 145px;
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
            line-height: 1.45;
            color: #222;
        }

        .footer-notes strong {
            display: block;
            margin-bottom: 2px;
        }

        .footer-notes ol {
            margin: 0;
            padding-left: 14px;
        }

        @media screen and (max-width: 840px) {
            body {
                padding: 16px 10px 28px;
            }

            .a4-sheet {
                width: 100%;
                min-height: auto;
                padding: 20px 18px;
            }

            .kop-table,
            .kop-table tbody,
            .kop-table tr,
            .kop-table td {
                display: block;
                width: 100% !important;
            }

            .logo {
                padding-right: 0 !important;
                margin-bottom: 8px;
            }

            .logo img {
                margin: 0 auto;
            }

            .kop-title {
                border-left: none !important;
                padding-left: 0 !important;
                text-align: center;
                margin-bottom: 8px;
            }

            .kop-contact {
                text-align: center;
            }

            .content .indent-block {
                padding-left: 16px;
            }

            .footer-box {
                flex-direction: column;
                gap: 10px;
            }
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 18mm 20mm;
            }

            html,
            body {
                background: #fff;
                margin: 0;
                padding: 0;
                display: block;
                min-height: auto;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .actions {
                display: none !important;
            }

            .a4-sheet {
                width: 100%;
                min-height: auto;
                margin: 0;
                padding: 0;
                box-shadow: none;
                border-radius: 0;
            }
        }
    </style>
</head>

<body>

    <!-- TOMBOL CETAK -->
    <div class="actions">
        <button onclick="window.print()">Cetak / Unduh PDF Kitir</button>
        <div class="actions-hint">
            Pilih <strong>Simpan sebagai PDF / Save as PDF</strong> untuk menyimpan file.
        </div>
    </div>

    <main class="a4-sheet">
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
    </main>

</body>
</html>
