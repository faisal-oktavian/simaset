APLIKASI ASET

1. DATA ASET (TERKAIT TANAH)
    ### ASET TETAP
    # ASET TERKAIT TANAH - KIB A
    - NOMOR BARANG (KODE REKENING PER BARANG) + NAMA KODE REKENING
    - TANGGAL PEMBUKUAN (TGL SERAH TERIMA ANTARA PENYEDIA KE RS)
    - TGL PEROLEHAN (DUPLIKAT DARI TANGGAL PEMBUKUAN)
    - CARA PEROLEHAN
    - HARGA
    - DESKRIPSI ASET
    - LUAS (M2)
    - ALAMAT (CTH. JL. MAWAR)
    - DESA
    - KECAMATAN
    - KAB/KOTA
    - TITIK KOORDINAT
    - STATUS ()
    - NOMOR HAK (NOMOR SERTIFIKAT TANAH)
    - TANGGAL SERTIFIKAT
    - PERUNTUKAN (PENGGUNAAN) -> DIISI MANUAL
    - KONDISI (BAIK/RUSAK RINGAN/RUSAK SEDANG/RUSAK BERAT)
    - KETERANGAN -> ISI MANUAL

    # ASET TERKAIT PERALATAN & MESIN -  KIB B
    - NOMOR BARANG (KODE REKENING PER BARANG) + NAMA KODE REKENING
    - TANGGAL PEMBUKUAN (TGL SERAH TERIMA ANTARA PENYEDIA KE RS)
    - TGL PEROLEHAN (DUPLIKAT DARI TANGGAL PEMBUKUAN)
    - HARGA PEROLEHAN PER ITEM (HARGA DEAL DENGAN VENDOR)
    - NAMA BARANG
    - MERK
    - UKURAN (ISIAN TIDAK WAJIB)
    - BAHAN
    - WARNA
    - SERIAL NUMBER / NO PABRIK
    - NO RANGKA (KHUSUS KENDARAAN)
    - NO MESIN (KHUSUS KENDARAAN)
    - NOPOL (KHUSUS KENDARAAN)
    - NO BPKB (KHUSUS KENDARAAN)
    - KONDISI (BAIK/RUSAK RINGAN/RUSAK SEDANG/RUSAK BERAT)
    - RUANGAN
    
    # ASET TERKAIT GEDUNG DAN BANGUNAN - KIB C
    - NOMOR BARANG (KODE REKENING PER BARANG) + NAMA KODE REKENING
    - TANGGAL PEMBUKUAN (TGL SERAH TERIMA ANTARA PENYEDIA KE RS)
    - TGL PEROLEHAN (DUPLIKAT DARI TANGGAL PEMBUKUAN)
    - HARGA PEROLEHAN
    - DESKRIPSI
    - KONDISI
    - BETON (YA/TIDAK)
    - JUMLAH LANTAI
    - ALAMAT (CTH. JL. MAWAR)
    - DESA
    - KECAMATAN
    - KAB/KOTA
    - LUAS LANTAI
    - NAMA DOKUMEN
    - NO DOKUMEN
    - TANGGAL DOKUMEN
    - KIB A (ASET INI RELASI KE KIB A YANG MANA)
    - LUAS TANAH (TANYA DULU)
    - KETERANGAN

    # ASET TERKAIT JALAN, JARINGAN, & IRIGASI - KIB D
    - NOMOR BARANG (KODE REKENING PER BARANG) + NAMA KODE REKENING
    - TANGGAL PEMBUKUAN (TGL SERAH TERIMA ANTARA PENYEDIA KE RS)
    - TGL PEROLEHAN (DUPLIKAT DARI TANGGAL PEMBUKUAN)
    - HARGA PEROLEHAN
    - DESKRIPSI
    - KONSTRUKSI (PERMANEN, SEMI PERMANEN, DARURAT)
    - PANJANG
    - LEBAR
    - LUAS
    - NO RUAS
    - ALAMAT (CTH. JL. MAWAR)
    - DESA
    - KECAMATAN
    - KAB/KOTA
    - NAMA DOKUMEN
    - NO DOKUMEN
    - TANGGAL DOKUMEN
    - KIB A (ASET INI RELASI KE KIB A YANG MANA)
    - KONDISI
    - KETERANGAN

    # ASET TETAP LAINNYA - KIB E  (CTH. ASET BUKU ATAU KITAB SUCI DI RUANGAN)
    - NOMOR BARANG (KODE REKENING PER BARANG) + NAMA KODE REKENING
    - TANGGAL PEMBUKUAN (TGL SERAH TERIMA ANTARA PENYEDIA KE RS)
    - TGL PEROLEHAN (DUPLIKAT DARI TANGGAL PEMBUKUAN)
    - DESKRIPSI ASET
    - JUDUL
    - SPESIFIKASI
    - ASAL DAERAH
    - PENCIPTA
    - BAHAN
    - JENIS
    - UKURAN
    - JUMLAH
    - TAHUN
    - KONDISI
    - KETERANGAN

    # KONSTRUKSI DALAM PENGERJAAN - KIB F 
        - CTH. DALAM 1 PEMBANGUNAN ADA PERENCANAAN, KONSTRUKSI, PENGAWASAN
        JIKA PERENCANAAN SUDAH DILAKUKAN MAKA MASUK MENU INI (KONSTRUKSI DAN PENGAWASAN TIDAK MASUK DULU)
        - TUNGGU KETIGA ITEM SUDAH LENGKAP MAKA ADA AKSI UNTUK MERGE DAN DATANYA PINDAH KE KIB C
    

    ### ASET TIDAK BERWUJUD
    # KIB ATB
    - NOMOR BARANG (KODE REKENING PER BARANG) + NAMA KODE REKENING
    - TANGGAL PEMBUKUAN (TGL SERAH TERIMA ANTARA PENYEDIA KE RS)
    - TGL PEROLEHAN (DUPLIKAT DARI TANGGAL PEMBUKUAN)
    - DESKRIPSI ASET
    - VENDOR
    - PENGGGUNAAN
    - SPESIFIKASI
    - KETERANGAN

    ### ASET EKSTRAKOM
    - DATA YANG SUDAH TIDAK TERPAKAI DARI KIB B (DIKHUSUSKAN UNTUK KIB B)
    - KOLOM SESUAI DENGAN KIB B

    ### ASET KEMITRAAN
    
    ### ASET PROPERTI DAN INVESTASI
    
    ### ASET LAIN-LAIN
    # KIB ASET LAIN LAIN
    - DATA YANG KONDISINYA RUSAK BERAT (DARI ASET TETAP, ASET TAK BERWUJUD, ASET KEMITRAAN, ASET PROPERTI)
    - JADI DATA YANG RUSAK BERAT TIDAK LANGSUNG DIHAPUS TAPI LANGSUNG 
    
    - NOMOR BARANG (KODE REKENING PER BARANG) + NAMA KODE REKENING
    - KIB L (KIB ASAL) TANYA DULU
    - KODE BARANG (KODE UNTUK KELOMPOK)
    - NAMA KODE BARANG (DESKRIPSI)
    - SPESIFIKASI BARANG
    - TANGGAL PEROLEHAN
    - TANGGAL PEMBUKUAN
    - TANGGAL REKLAS (TANGGAL PINDAH DARI KIB ASAL KE ASET LAIN LAIN [AMBIL TANGGAL BPKAD])
    - JUMLAH (VOLUME)
    - HARGA PEROLEHAN
    - PENYUSUTAN (NILAI PENYUSUTAN SAAT DIPINDAH KE ASET LAIN LAIN, SETELAH ITU TIDAK ADA AKUMULASI PENYUSUTAN LAGI)


    # ADA FITUR CETAK LABEL (ISINYA DETAIL BARANG + FOTO + HISTORY MAINTENAN)
    # JIKA ASET BERUPA TANAH MAKA 
    # DATA ASET NYA TIDAK LANGSUNG OTOMATIS PINDAH, TAPI ALURNYA UNIT TERKAIT NOTIF KALAU ADA KERUSAKAN , LALU UNIT IT/ATEM/IPS TL, JIKA KONDISI BARANGNYA RUSAK BERAT MAKA INPUT DATA (ADA MENU LAGI) BARANG RUSAK, DATA INI AKAN MUNCUL DI USER ASET, ASET KONSUL KE BPKAD APAKAH DI APPROVAL ATAU TIDAK, JIKA DI APPROVAL MAKA ASETNYA MASUK ASET LAIN-LAIN DI KIB ASALNYA TIDAK PERLU DITAMPILKAN (ADA ISIAN TANGGAL BPKAD)

2. KIR
    - KODE BARANG (KODE REKENING)
    - TANGGAL PEMBUKUAN (TGL SERAH TERIMA ANTARA PENYEDIA KE RS)
    - TGL PEROLEHAN (DUPLIKAT DARI TANGGAL PEMBUKUAN)
    - HARGA PEROLEHAN PER ITEM (HARGA DEAL DENGAN VENDOR)
    - NAMA BARANG
    - MERK
    - UKURAN (ISIAN TIDAK WAJIB)
    - BAHAN
    - WARNA
    - SERIAL NUMBER / NO PABRIK
    - NO RANGKA (KHUSUS KENDARAAN)
    - NO MESIN (KHUSUS KENDARAAN)
    - NOPOL (KHUSUS KENDARAAN)
    - NO BPKB (KHUSUS KENDARAAN)
    - TANGGAL BERAKHIR (MASA PAKAI)
    - NILAI BUKU (HARGA PEROLEHAN - AKUMULASI PENYUSUTAN)
    - KONDISI (BAIK/RUSAK RINGAN/RUSAK SEDANG/RUSAK BERAT)

    # ADA FILTER BARANG RUANGAN ATAU TIDAK
    # FITUR CETAK KIR
    
3. PENYUSUTAN
    - KIB B, C, D, F (SEBAGIAN TERGANTUNG KODE KELOMPOK)
    - JIKA BARANG DI KIB - B TANGGAL PEROLEHAN NYA 1 JANUARI 2024 LALU SUDAH BERJALAN 1 TAHUN (1 JANUARI 2025), LALU PER TANGGAL 2 JANUARI 2025 DIPINDAH KE ASET LAIN-LAIN, LALU INGIN EKSPORT DATA DARI 1 JANUARI 2024 SAMPAI 1 JANUARI 2025 MAKA DATA TERSEBUT MASIH ADA
    - PENYUSUTAN UNTUK GEDUNG JIKA MASA PAKAINYA 50 TAHUN LALU SUDAH BERJALAN 5 TAHUN MAKA KETIKA ADA RENOVASI MAKA NILAI PENYUSUTAN PER TAHUN AKAN BERUBAH (DATA YANG SUDAH TERJADI TIDAK TERPENGARUH)


4. MASTER KODE KELOMPOK
    - ADA OPSI MENGGUNAKAN PENYUSUTAN ATAU TIDAK




=====================================================
30/09/2026 - MANAJEMEN ASET

    - aplikasi manajemen aset akan integrasi dengan siperiang ratu
    - ada aset yang tercatat di simas tapi tetap dipakai
    - di fitur manajemen aset ada keterangan pembeda antara data aset yang tercatat di simas atau tidak
    - ada fitur pinjam aset antar unit, dan ada keterangan dipinjam siapa dan status barangnya baik atau rusak
    - minta format untuk cetak kir
    - keterangan barang : baru, lama (barang hibah)
    - kursi ruang tunggu poli rajal akan ditaruh di luar semua dan nanti penanggung jawabnya aset, tidak masuk kir per unit, tapi masuk kir RS
    - ada peta untuk menampilkan (maps) dan ketika di klik maka muncul daftar aset yang ada di unit tersebut
    - di master unit ada opsi layanan dan non layanan
- di pemeliharaan aset ada inputan nominal, digunakan untuk pemeliharaan yang membutuhkan biaya (pemeliharaan menggunakan vendor) atau tidak (pemeliharaan dari IT, Atem, IPS), ada histori pemeliharaan
- fitur barcode, isinya foto barang, identitas umum, ada titik koordinat
- jika pemeliharaan ke vendor ada riwayatnya, surat jalan dari RS (ttd elektronik) disambungkan dengan WA (chat bot)
- ada stok opname per 6 bulan sekali (keliling semua unit untuk pengecekan)
- penyusutan semua kib ada perbedaan
- ketika ada barang rusak dari unit, maka alurnya unit melaporkan ke IT, ATEM, IPS, lalu ke 3 unit melakukan pengecekan jika dinyatakan rusak maka melaporkan ke aset, aset akan memverif (semua alurnya disertai dengan upload foto)
- ketika distribusi ada inputan untuk pengguna
- 

KIB b : barang masuk ke gudang lalu distribusi ke unit

kib c : barang masuk ke gudang lalu distribusi ke unit RS (unit khusus tandon)


mas afriz, cocokin data aset yang terpasang, belum terpasang (baru), rusak
barang yang rusak harus tetap dikumpulkan, dan harus sesuai jumlahnya


Alur Manajemen Aset
Perencanaan/Pengadaan -> Barang Datang -> 
alurnya sampai penghapusan/pelepasan

perencanaan -> penerimaan -> penatausahaan -> distribusi -> pemeliharaan -> penghapusan -> pelaporan 


1. Perencanaan 
    Aset tetap
        KiB A - KIB F

    Aset Extrakom
        kib b, c, d, e

    aset lain-lain (data aset yang rusak)
        data aset tetap, tak berwujud, extrakom 

    aset tak berwujud

    perawatan dan perbaikan barang
    
    pemanfaatan barang
    
    penghapusan barang
        usulan penghapusan
        data penghapusan barang
        ......

2. master
    kode lokasi
    kode barang
        kolom : kode barang, deskripsi, umur ekonomis, nilai residu
    kode barang 108

    Unit: RS untuk tandon aset yang tidak masuk ke ruangan




================================================================================================
USULAN NAMA APLIKASINYA -> SIMASET (Sistem Informasi Manajemen Aset)


DEAL NAMA PROJECTNYA MENGGUNAKAN SAMEN
SAMEN (SISTEM ASET MANAJEMEN)




SIMASET
│
├── Dashboard
│
├── Peta Aset
│
├── Master Data
│   ├── Barang
│   ├── Kategori Barang
│   ├── KIB
│   ├── Unit
│   ├── Gedung
│   ├── Ruangan
│   ├── Sumber Perolehan
│   ├── Sumber Dana
│   ├── Vendor
│   ├── Kondisi
│   └── Tim Teknis
│
├── Aset
│   ├── Semua Aset
│   ├── KIB A
│   ├── KIB B
│   ├── KIB C
│   ├── KIB D
│   ├── KIB E
│   └── KIB F
│
├── KIR
│   ├── KIR Unit
│   ├── KIR Ruangan
│   ├── KIR RS
│   └── Cetak KIR
│
├── Mutasi
│   ├── Pengajuan
│   ├── Persetujuan
│   ├── Mutasi Masuk
│   ├── Mutasi Keluar
│   └── Histori
│
├── Peminjaman
│   ├── Pengajuan
│   ├── Persetujuan
│   ├── Sedang Dipinjam
│   ├── Pengembalian
│   └── Histori
│
├── Inventarisasi
│   ├── Kegiatan
│   ├── Scan QR
│   ├── Pemeriksaan
│   ├── Rekonsiliasi
│   └── Hasil
│
├── Pemeliharaan
│   ├── Internal
│   ├── Vendor
│   ├── Aset Keluar
│   ├── Aset Kembali
│   └── Histori
│
├── Kerusakan
│   ├── Laporan Unit
│   ├── Pemeriksaan IT
│   ├── Pemeriksaan ATEM
│   ├── Pemeriksaan IPS
│   ├── Kesimpulan
│   └── Histori
│
├── Penghapusan
│   ├── Usulan
│   ├── Verifikasi
│   ├── Persetujuan
│   └── Histori
│
├── Laporan
│   ├── Daftar Aset
│   ├── KIB A-F
│   ├── KIR
│   ├── Mutasi
│   ├── Peminjaman
│   ├── Inventarisasi
│   ├── Pemeliharaan
│   ├── Kerusakan
│   ├── Penghapusan
│   └── Rekonsiliasi
│
└── Administrasi
    ├── User
    ├── Role
    ├── Permission
    ├── Approval
    ├── Tanda Tangan Elektronik
    ├── Audit Trail
    └── Pengaturan



Alur proses bisnis SIMASET

Alurnya sesuai yang disepakati: Perencanaan → Penerimaan → Penatausahaan → Distribusi → Pemeliharaan → Penghapusan → Pelaporan.

Kolom KIB, KIR dan penyusutan saya ambil langsung dari APLIKASI ASET.md. Kolom Perencanaan, Penerimaan, Distribusi, Pemeliharaan dan Penghapusan belum dirinci di dokumen, jadi itu usulan saya dari catatan rapat 30/09/2026 dan perlu dikonfirmasi.

1. Perencanaan

    Fungsi: 
        mencatat rencana kebutuhan dan pengadaan sebelum barang datang. Ruang lingkupnya aset tetap (KIB A–F), aset tak berwujud, ekstrakom, pemeliharaan, pemanfaatan dan penghapusan.

    Kolom usulan:
        No. rencana, tahun anggaran, unit pengusul, jenis rencana (KIB A–F, ATB, pemeliharaan, pemanfaatan, penghapusan), Kode barang (108), nama barang, spesifikasi, volume, satuan, Estimasi harga, sumber dana, prioritas, alasan kebutuhan, Status dan approval

    Catatan:
        Khusus KIB F (konstruksi dalam pengerjaan): Pembangunan punya tiga tahap: perencanaan, konstruksi dan pengawasan. Begitu perencanaan selesai, data masuk ke KIB F. Setelah ketiga tahap lengkap, ada aksi merge dan datanya pindah ke KIB C.


2. Penerimaan

    Fungsi: 
        mencatat barang yang datang dari penyedia ke RS. Barang KIB B dan C masuk gudang dulu (KIB C ke unit khusus tandon), lalu didistribusikan.

    Kolom:
        Tanggal serah terima, yang menjadi tanggal pembukuan. Tanggal perolehan otomatis sama dengan tanggal ini. No. BAST/surat jalan, vendor, sumber perolehan, sumber dana, cara perolehan, Harga perolehan per item (harga deal dengan vendor)

    Catatan:
        - Keterangan barang: baru atau lama (hibah), tercatat di SIMAS atau tidak
        - Kondisi awal, foto, referensi ke rencana (opsional)


3. Penatausahaan

    Fungsi: 
        membukukan aset ke KIB, memberi kode, QR dan label, serta menghitung penyusutan. 
        
    Kolom per KIB:
        KIB	                            Isi	                              Kolom khusus
        A Tanah                       | Tanah	                        | luas, alamat, desa, kecamatan, kab/kota, titik koordinat, status, no. dan tanggal sertifikat, peruntukan, kondisi
        B Peralatan & mesin	          | Alat, mesin, kendaraan	        | nama, merk, ukuran (opsional), bahan, warna, serial number, ruangan, kondisi; khusus kendaraan: no. rangka, mesin, nopol, BPKB
        C Gedung	                  | Gedung & bangunan	            | beton (ya/tidak), jumlah lantai, alamat, luas lantai, dokumen (nama, no., tanggal), relasi ke KIB A, luas tanah
        D Jalan, jaringan, irigasi	  | Jalan, jaringan, irigasi	    | konstruksi (permanen/semi/darurat), panjang, lebar, luas, no. ruas, alamat, dokumen, relasi ke KIB A
        E Aset tetap lainnya	      | Buku, kitab, dll.	            | judul, spesifikasi, asal daerah, pencipta, bahan, jenis, ukuran, jumlah, tahun
        F Konstruksi dalam pengerjaan |	Pembangunan berjalan	        | lihat Perencanaan; setelah merge pindah ke KIB C
        ATB Tak berwujud	          | Software, lisensi	            | vendor, penggunaan, spesifikasi
        Ekstrakom	                  | Aset KIB B yang tidak terpakai	| kolom sama dengan KIB B

    Kolom umum semua KIB: nomor barang (kode rekening) + nama kode rekening, tanggal pembukuan, tanggal perolehan, harga perolehan, deskripsi, kondisi (baik, rusak ringan, rusak sedang, rusak berat), keterangan.

    Penyusutan:
        - Berlaku untuk KIB B, C, D dan F (sebagian, tergantung kode kelompok).
        - Master kode barang punya opsi memakai penyusutan atau tidak, dengan kolom umur ekonomis dan nilai residu.
        - Jika umur gedung berubah karena renovasi, penyusutan per tahun berubah ke depan. Data yang sudah terjadi tidak terpengaruh.
        - Data lama tetap bisa diekspor setelah aset pindah ke Aset Lain-lain.

    Fitur terkait: cetak label dan barcode (foto, identitas, titik koordinat, riwayat pemeliharaan), serta peta aset.


4. Distribusi

    Fungsi: 
        memindahkan barang dari gudang ke unit atau ruangan, mutasi antar unit, dan peminjaman antar unit. Hasilnya menjadi KIR.

    Kolom distribusi dan mutasi:
        No. dokumen, tanggal, aset, Unit asal, unit tujuan, ruangan, Pengguna / penanggung jawab, Kondisi, foto, status approval

    Kolom peminjaman:
        Peminjam, unit peminjam, Tanggal pinjam, rencana kembali, tanggal kembali, Kondisi saat pinjam dan saat kembali (baik/rusak), foto, status

    KIR:
        - Kolomnya sama dengan KIB B, ditambah tanggal berakhir (masa pakai) dan nilai buku (harga perolehan − akumulasi penyusutan).
        - Ada tiga jenis: KIR Unit, KIR Ruangan, dan KIR RS. Barang yang ditaruh di luar ruangan dan penanggung jawabnya aset masuk KIR RS, bukan KIR unit.
        - Ada filter barang ruangan atau bukan, dan fitur cetak (format cetak masih perlu diminta).


5. Pemeliharaan

    Fungsi: 
        merawat dan memperbaiki aset, serta menangani alur kerusakan. Stok opname juga masuk di tahap ini.

    Kolom pemeliharaan:
        Aset, tanggal, jenis: internal (IT/ATEM/IPS) atau vendor, Uraian tindakan, nominal biaya (hanya bila memakai vendor), vendor, Foto, hasil, status, Untuk vendor: aset keluar, aset kembali, surat jalan RS dengan tanda tangan elektronik (rencana disambung ke WA chatbot), Riwayat pemeliharaan (histori)

    Alur kerusakan (selalu disertai foto):
        1. Unit melapor ke IT, ATEM atau IPS.
        2. Ketiga unit tersebut memeriksa.
        3. Jika benar rusak, tim melapor ke Aset.
        4. Aset memverifikasi.

    Stok opname (inventarisasi):
        Dilakukan tiap 6 bulan, keliling semua unit.
        Alurnya: kegiatan, scan QR, pemeriksaan, rekonsiliasi, hasil.
        Datanya dicocokkan antara aset terpasang, belum terpasang (baru) dan rusak. Barang rusak tetap dikumpulkan dan jumlahnya harus sesuai.
    
6. Penghapusan
    Fungsi: 
        menghapus aset dengan benar tanpa langsung membuang datanya.

    Alur:
        Kondisi rusak berat. Untuk aset tanah, perpindahan tidak otomatis.
        Aset mengusulkan penghapusan.
        Verifikasi, lalu konsultasi ke BPKAD (approve atau tidak).
        Jika disetujui, aset pindah ke Aset Lain-lain dan tidak lagi tampil di KIB asal.

    Kolom usulan:
        No. usulan, tanggal, aset, KIB asal, alasan, foto, status

    Kolom Aset Lain-lain:
        Nomor barang + nama kode rekening, KIB asal
        Kode barang (kelompok), nama kode barang, spesifikasi
        Tanggal perolehan, tanggal pembukuan
        Tanggal reklas (diambil dari tanggal BPKAD)
        Jumlah (volume), harga perolehan
        Nilai penyusutan saat dipindah. Setelah itu tidak ada akumulasi lagi.

7. Pelaporan
    Fungsi: 
        menyajikan seluruh data untuk pemeriksaan dan pelaporan.

    Daftar laporan: 
        daftar aset, KIB A–F, KIR, mutasi, peminjaman, inventarisasi, pemeliharaan, kerusakan, penghapusan, rekonsiliasi.

    Semua laporan bisa difilter dan diekspor.