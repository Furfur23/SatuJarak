SATUJARAK - PEMERINTAH DESA JARAK
{{ $theme['heading'] }}

Halo {{ $pengajuan->nama_lengkap }},

{{ $theme['body_message'] }}

Kode Pengajuan      : #{{ $kode }}
Status Terbaru      : {{ $theme['badge_label'] }}
Diperbarui Pada     : {{ $tanggalUpdate }}
Jenis Permohonan    : {{ $jenisKegiatan }}
Judul Kegiatan      : {{ $pengajuan->judul_kerjasama ?: '-' }}
Universitas/Instansi: {{ $pengajuan->universitas ?: ($pengajuan->nama_instansi ?: '-') }}
Periode Pelaksanaan : {{ $periodePelaksanaan }}
@if (filled($pengajuan->catatan_admin))

{{ $theme['note_label'] }}:
{{ $pengajuan->catatan_admin }}
@endif
@if ($isApproved && $kitirUrl)

Langkah Pengambilan Surat Persetujuan Resmi:
1. Unduh dan print kitir persetujuan melalui tautan di bawah ini.
2. Tunjukkan kitir kepada petugas di Loby Utama Kantor Desa Jarak.
3. Jam kerja pelayanan: 08.00 - 13.00 WIB.

Unduh / Cetak Kitir Persetujuan:
{{ $kitirUrl }}
@endif

Lihat Detail Pengajuan:
{{ $detailUrl }}

--
Email ini dikirim otomatis oleh sistem SatuJarak - Pemerintah Desa Jarak.
