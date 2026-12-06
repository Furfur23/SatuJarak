SATUJARAK - PEMERINTAH DESA JARAK
Notifikasi Pengajuan Baru Masuk

Halo Admin Desa Jarak,
Ada permohonan kegiatan baru yang menunggu verifikasi melalui sistem SatuJarak.

Kode Pengajuan      : #{{ $kode }}
Tanggal Masuk       : {{ $tanggalMasuk }}
Status              : {{ $status }}

--- Rincian Pengajuan ---
Jenis Permohonan    : {{ $jenisKegiatan }}
Judul Kegiatan      : {{ $pengajuan->judul_kerjasama ?: '-' }}
Nama Pemohon        : {{ $pengajuan->nama_lengkap }}
NIM                 : {{ $pengajuan->nim ?: '-' }}
Universitas/Instansi: {{ $pengajuan->universitas ?: ($pengajuan->nama_instansi ?: '-') }}
Fakultas / Prodi    : {{ $pengajuan->fakultas ?: ($pengajuan->program_studi ?: '-') }}
Email Pemohon       : {{ $pengajuan->email_pemohon }}
No. HP / WhatsApp   : {{ $pengajuan->no_hp }}
Lokasi Kegiatan     : {{ $pengajuan->lokasi ?: 'Desa Jarak' }}
Jumlah Peserta      : {{ $pengajuan->jumlah_peserta ? $pengajuan->jumlah_peserta.' Orang' : '-' }}
Periode Pelaksanaan : {{ $periodePelaksanaan }}
Dosen Pembimbing    : {{ $pengajuan->dosen_pembimbing ?: '-' }}

Tinjau Detail Pengajuan:
{{ $detailUrl }}

Jika belum masuk ke akun admin, silakan login terlebih dahulu melalui Portal Admin:
{{ $adminLoginUrl }}

--
Email ini dikirim otomatis oleh sistem SatuJarak - Pemerintah Desa Jarak.
