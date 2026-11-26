// In-memory data store replacing Laravel Eloquent/MySQL models for AI Studio runtime.
// Data persists for the lifetime of the Node.js server process.

export const store = {
  nextId: {
    project: 6,
    invoice: 4,
    client: 6,
    personil: 6,
    barang: 8,
    timesheet: 5,
    penjadwalan: 3,
    pegawai: 5,
    absensi: 6,
    tracking: 12,
  },

  users: [
    {
      id: 1,
      idperusahaan: 1,
      name: 'Administrator Terra',
      username: 'admin',
      email: 'admin@tritamamultikarya.co.id',
      password: 'admin123',
      role: 'Admin',
      idpersonil: null,
      idpegawai: null,
    },
    {
      id: 2,
      idperusahaan: 1,
      name: 'PT Tritama Multikarya',
      username: 'perusahaan',
      password: 'terra123',
      email: 'pttritamamultikarya@gmail.com',
      role: 'Perusahaan',
      idpersonil: null,
      idpegawai: null,
    },
    {
      id: 3,
      idperusahaan: 1,
      name: 'Staff Gudang & Kalibrasi',
      username: 'gudang',
      password: 'gudang123',
      email: 'gudang@tritamamultikarya.co.id',
      role: 'Gudang',
      idpersonil: null,
      idpegawai: null,
    },
    {
      id: 4,
      idperusahaan: 1,
      name: 'Budi Santoso',
      username: '081234567890',
      password: '081234567890',
      email: 'budi@tritamamultikarya.co.id',
      role: 'Pegawai',
      idpersonil: 1,
      idpegawai: 1,
    },
  ],

  perusahaan: {
    id: 1,
    nama_perusahaan: 'PT Tritama Multikarya (TERRA NDT)',
    alamat: 'Jl. Raya Merak No. 88, Cilegon, Banten',
    no_telp: '(0254) 571-889',
    email: 'pttritamamultikarya@gmail.com',
  },

  daerahProjects: [
    { id: 1, idperusahaan: 1, nama_daerah: 'Cilegon - Banten', latitude: -6.0023, longitude: 106.0112 },
    { id: 2, idperusahaan: 1, nama_daerah: 'Balikpapan - Kaltim', latitude: -1.2379, longitude: 116.8529 },
    { id: 3, idperusahaan: 1, nama_daerah: 'Cilacap - Jateng', latitude: -7.7279, longitude: 109.0059 },
    { id: 4, idperusahaan: 1, nama_daerah: 'Bontang - Kaltim', latitude: 0.1324, longitude: 117.4854 },
    { id: 5, idperusahaan: 1, nama_daerah: 'Surabaya - Jatim', latitude: -7.2575, longitude: 112.7521 },
  ],

  clients: [
    {
      id: 1,
      idperusahaan: 1,
      nama_perusahaan: 'PT Krakatau Posco',
      alamat: 'Kawasan Industri Krakatau, Jl. Afrika No. 2, Cilegon',
      pic: 'Ir. Bambang Wijaya',
      no_telp: '08119002341',
      pic_client: 'Ir. Bambang Wijaya',
      no_telp_client: '08119002341',
      email: 'procurement@krakatauposco.co.id',
    },
    {
      id: 2,
      idperusahaan: 1,
      nama_perusahaan: 'PT Chandra Asri Pacific Tbk',
      alamat: 'Jl. Raya Anyer Km. 123, Ciwandan, Cilegon',
      pic: 'Hendra Kusuma',
      no_telp: '08128834112',
      pic_client: 'Hendra Kusuma',
      no_telp_client: '08128834112',
      email: 'inspection@capcx.com',
    },
    {
      id: 3,
      idperusahaan: 1,
      nama_perusahaan: 'PT Pertamina Kilang Internasional',
      alamat: 'Jl. Yos Sudarso No. 1, Balikpapan',
      pic: 'Rudi Hartono',
      no_telp: '08134567221',
      pic_client: 'Rudi Hartono',
      no_telp_client: '08134567221',
      email: 'ndt.ru5@pertamina.com',
    },
    {
      id: 4,
      idperusahaan: 1,
      nama_perusahaan: 'PT Rekayasa Industri',
      alamat: 'Jl. Kalibata Timur I No. 36, Jakarta Selatan',
      pic: 'Siti Aminah',
      no_telp: '08159981234',
      pic_client: 'Siti Aminah',
      no_telp_client: '08159981234',
      email: 'qaqc@rekayasa.co.id',
    },
    {
      id: 5,
      idperusahaan: 1,
      nama_perusahaan: 'PT Barata Indonesia (Persero)',
      alamat: 'Jl. Veteran No. 241, Gresik, Jawa Timur',
      pic: 'Agus Salim',
      no_telp: '08172234901',
      pic_client: 'Agus Salim',
      no_telp_client: '08172234901',
      email: 'engineering@barata.id',
    },
  ],

  personils: [
    { id: 1, idperusahaan: 1, nama: 'Budi Santoso', nohp: '081234567890', saldo_film_pendek: 180, saldo_film_panjang: 95, reshoot: 2, iddaerahproject: 1, status: 'On Duty' },
    { id: 2, idperusahaan: 1, nama: 'Andi Wijaya', nohp: '081298765432', saldo_film_pendek: 140, saldo_film_panjang: 110, reshoot: 1, iddaerahproject: 1, status: 'On Duty' },
    { id: 3, idperusahaan: 1, nama: 'Hendra Gunawan', nohp: '081355443322', saldo_film_pendek: 210, saldo_film_panjang: 80, reshoot: 0, iddaerahproject: 2, status: 'On Duty' },
    { id: 4, idperusahaan: 1, nama: 'Rizky Pratama', nohp: '081377889900', saldo_film_pendek: 90, saldo_film_panjang: 65, reshoot: 3, iddaerahproject: 3, status: 'Standby' },
    { id: 5, idperusahaan: 1, nama: 'Dedi Kurniawan', nohp: '081266554433', saldo_film_pendek: 120, saldo_film_panjang: 70, reshoot: 1, iddaerahproject: 5, status: 'On Duty' },
  ],

  pekerjaans: [
    { id: 1, idperusahaan: 1, nama_pekerjaan: 'Radiography Test (RT)', alias: 'RT Gamma Ir-192' },
    { id: 2, idperusahaan: 1, nama_pekerjaan: 'Ultrasonic Test (UT)', alias: 'UT Weld / Thickness' },
    { id: 3, idperusahaan: 1, nama_pekerjaan: 'Penetrant Test (PT)', alias: 'PT Dye Penetrant' },
    { id: 4, idperusahaan: 1, nama_pekerjaan: 'Magnetic Particle Test (MT)', alias: 'MT Yoke' },
    { id: 5, idperusahaan: 1, nama_pekerjaan: 'PWHT & Hardness Test', alias: 'PWHT' },
  ],

  deskripsiItems: [
    { id: 1, idperusahaan: 1, nama_item: 'Jasa Radiography Test Pipa 4" - 12"' },
    { id: 2, idperusahaan: 1, nama_item: 'Jasa Ultrasonic Flaw Detector Welding' },
    { id: 3, idperusahaan: 1, nama_item: 'Mobilisasi & Demobilisasi Tim NDT' },
    { id: 4, idperusahaan: 1, nama_item: 'Sewa Harian Peralatan & Sumber Radiasi' },
  ],

  satuans: [
    { id: 1, idperusahaan: 1, nama: 'Joint' },
    { id: 2, idperusahaan: 1, nama: 'Hari' },
    { id: 3, idperusahaan: 1, nama: 'Box' },
    { id: 4, idperusahaan: 1, nama: 'Kaleng' },
    { id: 5, idperusahaan: 1, nama: 'Unit' },
  ],

  kategoriBarangs: [
    { id: 1, idperusahaan: 1, nama_kategori: 'Film Radiografi' },
    { id: 2, idperusahaan: 1, nama_kategori: 'Chemical NDT' },
    { id: 3, idperusahaan: 1, nama_kategori: 'Alat Ukur & Kalibrasi' },
    { id: 4, idperusahaan: 1, nama_kategori: 'Safety & Proteksi Radiasi' },
  ],

  barangs: [
    {
      id: 30,
      idperusahaan: 1,
      nama_barang: 'Film Fujifilm IX100 (4x10 Pendek)',
      idkategoribarang: 1,
      no_seri: 'FJ-IX100-410',
      habis_pakai: 'Ya',
      stok_barang: 600,
      stok: 485,
      idsatuan: 3,
      keterangan: 'Film radiografi industri ukuran 4x10 inch (100 lbr/box)',
      tanggal_kalibrasi: '2026-01-15',
      expired_kalibrasi: '2027-01-15',
    },
    {
      id: 31,
      idperusahaan: 1,
      nama_barang: 'Film Fujifilm IX100 (4x15 Panjang)',
      idkategoribarang: 1,
      no_seri: 'FJ-IX100-415',
      habis_pakai: 'Ya',
      stok_barang: 400,
      stok: 320,
      idsatuan: 3,
      keterangan: 'Film radiografi industri ukuran 4x15 inch',
      tanggal_kalibrasi: '2026-01-15',
      expired_kalibrasi: '2027-01-15',
    },
    {
      id: 32,
      idperusahaan: 1,
      nama_barang: 'Magnaflux Spotcheck Penetrant SKL-SP2',
      idkategoribarang: 2,
      no_seri: 'MF-SKL-092',
      habis_pakai: 'Ya',
      stok_barang: 120,
      stok: 78,
      idsatuan: 4,
      keterangan: 'Red dye penetrant aerosol 400ml',
      tanggal_kalibrasi: '2026-03-01',
      expired_kalibrasi: '2027-09-01',
    },
    {
      id: 33,
      idperusahaan: 1,
      nama_barang: 'Magnaflux Developer SKD-S2',
      idkategoribarang: 2,
      no_seri: 'MF-SKD-114',
      habis_pakai: 'Ya',
      stok_barang: 120,
      stok: 84,
      idsatuan: 4,
      keterangan: 'Non-aqueous solvent developer',
      tanggal_kalibrasi: '2026-03-01',
      expired_kalibrasi: '2027-09-01',
    },
    {
      id: 34,
      idperusahaan: 1,
      nama_barang: 'Survey Meter RadEye G20-ER',
      idkategoribarang: 4,
      no_seri: 'RE-G20-8841',
      habis_pakai: 'Tidak',
      stok_barang: 6,
      stok: 6,
      idsatuan: 5,
      keterangan: 'Radiation survey meter dikalibrasi BATAN',
      tanggal_kalibrasi: '2026-05-10',
      expired_kalibrasi: '2027-05-10',
    },
    {
      id: 35,
      idperusahaan: 1,
      nama_barang: 'Ultrasonic Flaw Detector Olympus Epoch 650',
      idkategoribarang: 3,
      no_seri: 'OLY-650-2219',
      habis_pakai: 'Tidak',
      stok_barang: 4,
      stok: 4,
      idsatuan: 5,
      keterangan: 'Unit UT Flaw Detector + Probe Angle Beam',
      tanggal_kalibrasi: '2026-06-20',
      expired_kalibrasi: '2027-06-20',
    },
  ],

  projects: [
    {
      id: 1,
      idperusahaan: 1,
      idclient: 1,
      no_po: 'PO/KP/NDT/2026/0142',
      pekerjaan: 'Radiography Test Piping Line Boiler Area',
      rentang_waktu_awal: '2026-11-01',
      rentang_waktu_akhir: '2026-11-28',
      nominal: 84500000,
      pic: 'Ir. Bambang Wijaya',
      no_telp_pic: '08119002341',
      status: 'sedang berlangsung',
      keterangan: 'Inspeksi 240 joint pipa seamless schedule 80',
      keterangan_status: 'Tim 1 & 2 aktif di lapangan',
      iduser: 1,
    },
    {
      id: 2,
      idperusahaan: 1,
      idclient: 2,
      no_po: 'PO/CAP/2026/0889',
      pekerjaan: 'UT & Penetrant Test Turnaround Ethylene Plant',
      rentang_waktu_awal: '2026-10-15',
      rentang_waktu_akhir: '2026-11-10',
      nominal: 62000000,
      pic: 'Hendra Kusuma',
      no_telp_pic: '08128834112',
      status: 'invoice_dikirim',
      keterangan: 'Laporan NDT lengkap telah diserahkan',
      keterangan_status: 'Menunggu pembayaran termin 1',
      iduser: 1,
    },
    {
      id: 3,
      idperusahaan: 1,
      idclient: 3,
      no_po: 'PO/PKI-RU5/2026/0310',
      pekerjaan: 'Radiography Test Tank Farm & Pipeline RU V',
      rentang_waktu_awal: '2026-09-20',
      rentang_waktu_akhir: '2026-10-20',
      nominal: 118500000,
      pic: 'Rudi Hartono',
      no_telp_pic: '08134567221',
      status: 'lunas',
      keterangan: 'Proyek selesai dan berita acara ditandatangani',
      keterangan_status: 'Pelunasan diterima',
      iduser: 1,
    },
    {
      id: 4,
      idperusahaan: 1,
      idclient: 4,
      no_po: 'PO/REKIN/2026/0512',
      pekerjaan: 'RT & MT Fabrication Pressure Vessel',
      rentang_waktu_awal: '2026-11-12',
      rentang_waktu_akhir: '2026-12-05',
      nominal: 47000000,
      pic: 'Siti Aminah',
      no_telp_pic: '08159981234',
      status: 'dokumen_complete',
      keterangan: 'Siap dibuatkan invoice penagihan',
      keterangan_status: 'Film & sertifikat lengkap',
      iduser: 1,
    },
    {
      id: 5,
      idperusahaan: 1,
      idclient: 5,
      no_po: 'PO/BRT/2026/0198',
      pekerjaan: 'PWHT & Ultrasonic Weld Inspection',
      rentang_waktu_awal: '2026-11-18',
      rentang_waktu_akhir: '2026-11-30',
      nominal: 35000000,
      pic: 'Agus Salim',
      no_telp_pic: '08172234901',
      status: 'dokumen_diproses',
      keterangan: 'Review hasil film dan evaluasi weld',
      keterangan_status: 'Proses verifikasi QA/QC',
      iduser: 1,
    },
  ],

  trackings: [
    { id: 1, idproject: 1, iduser: 1, status: 'sedang berlangsung', keterangan: 'Kick-off lapangan di Cilegon', created_at: '2026-11-01 08:00:00' },
    { id: 2, idproject: 2, iduser: 1, status: 'dokumen_complete', keterangan: 'Laporan final disetujui client', created_at: '2026-11-11 14:30:00' },
    { id: 3, idproject: 2, iduser: 1, status: 'invoice_dikirim', keterangan: 'Invoice INV/TMK/XI/2026/002 dikirim ke finance CAP', created_at: '2026-11-14 10:15:00' },
    { id: 4, idproject: 3, iduser: 1, status: 'lunas', keterangan: 'Transfer diterima Bank Mandiri', created_at: '2026-10-30 16:40:00' },
  ],

  invoices: [
    {
      id: 1,
      idperusahaan: 1,
      idproject: 3,
      nomor: 'INV/TMK/X/2026/001',
      harga_project: 110000000,
      ppn: 12100000,
      pph: 2200000,
      total: 119900000,
      tanggal_buat: '2026-10-21',
      tanggal_kadaluarsa: '2026-11-04',
      tanggal_pelunasan: '2026-10-30',
      additional: 'Pembayaran via transfer Bank Mandiri Cab. Cilegon\nNo. Rek: 163-00-0441289-1 a.n. PT Tritama Multikarya',
      items: [
        { idpekerjaan: 1, iddeskripsiitem: 1, qty: 200, idsatuan: 1, harga: 450000, total_harga: 90000000, tanggal_pekerjaan: '2026-10-15' },
        { idpekerjaan: 1, iddeskripsiitem: 3, qty: 1, idsatuan: 5, harga: 20000000, total_harga: 20000000, tanggal_pekerjaan: '2026-09-20' },
      ],
    },
    {
      id: 2,
      idperusahaan: 1,
      idproject: 2,
      nomor: 'INV/TMK/XI/2026/002',
      harga_project: 57000000,
      ppn: 6270000,
      pph: 1140000,
      total: 62130000,
      tanggal_buat: '2026-11-12',
      tanggal_kadaluarsa: '2026-11-26',
      tanggal_pelunasan: null,
      additional: 'Mohon cantumkan nomor invoice pada bukti transfer.',
      items: [
        { idpekerjaan: 2, iddeskripsiitem: 2, qty: 12, idsatuan: 2, harga: 3500000, total_harga: 42000000, tanggal_pekerjaan: '2026-10-28' },
        { idpekerjaan: 3, iddeskripsiitem: 4, qty: 10, idsatuan: 2, harga: 1500000, total_harga: 15000000, tanggal_pekerjaan: '2026-11-05' },
      ],
    },
    {
      id: 3,
      idperusahaan: 1,
      idproject: 4,
      nomor: 'INV/TMK/XI/2026/003',
      harga_project: 43000000,
      ppn: 4730000,
      pph: 860000,
      total: 46870000,
      tanggal_buat: '2026-11-05',
      tanggal_kadaluarsa: '2026-11-19',
      tanggal_pelunasan: null,
      additional: 'Jatuh tempo 14 hari kalender sejak invoice diterima.',
      items: [
        { idpekerjaan: 1, iddeskripsiitem: 1, qty: 80, idsatuan: 1, harga: 425000, total_harga: 34000000, tanggal_pekerjaan: '2026-11-12' },
        { idpekerjaan: 4, iddeskripsiitem: 3, qty: 6, idsatuan: 2, harga: 1500000, total_harga: 9000000, tanggal_pekerjaan: '2026-11-14' },
      ],
    },
  ],

  timesheets: [
    {
      id: 1,
      idperusahaan: 1,
      idclient: 1,
      nama_project: 'Radiography Test Piping Line Boiler Area',
      iddaerahproject: 1,
      idpekerjaan: 1,
      shift: 'Siang',
      ambil_film_pendek: 40,
      produksi_film_pendek: 36,
      sisa_film_pendek: 3,
      gagal_film_pendek: 1,
      ambil_film_panjang: 10,
      produksi_film_panjang: 8,
      sisa_film_panjang: 2,
      gagal_film_panjang: 0,
      operasional_cost: 450000,
      kendaraan: 'B 9281 TKA (Hilux)',
      keterangan: 'Area boiler line B3 selesai 36 joint',
      tanggal: '2026-11-24',
      status: 'disetujui',
      status_daily: 'disetujui',
      idpersonil: 1,
      personils: ['Budi Santoso', 'Andi Wijaya'],
    },
    {
      id: 2,
      idperusahaan: 1,
      idclient: 2,
      nama_project: 'UT & Penetrant Test Turnaround Ethylene Plant',
      iddaerahproject: 1,
      idpekerjaan: 2,
      shift: 'Malam',
      ambil_film_pendek: 0,
      produksi_film_pendek: 0,
      sisa_film_pendek: 0,
      gagal_film_pendek: 0,
      ambil_film_panjang: 0,
      produksi_film_panjang: 0,
      sisa_film_panjang: 0,
      gagal_film_panjang: 0,
      operasional_cost: 320000,
      kendaraan: 'B 1442 UYT (Avanza)',
      keterangan: 'UT scanning nozzle N1-N8 selesai',
      tanggal: '2026-11-25',
      status: 'pending',
      status_daily: 'pending',
      idpersonil: 2,
      personils: ['Andi Wijaya'],
    },
    {
      id: 3,
      idperusahaan: 1,
      idclient: 3,
      nama_project: 'Radiography Test Tank Farm & Pipeline RU V',
      iddaerahproject: 2,
      idpekerjaan: 1,
      shift: 'Siang',
      ambil_film_pendek: 50,
      produksi_film_pendek: 46,
      sisa_film_pendek: 4,
      gagal_film_pendek: 0,
      ambil_film_panjang: 20,
      produksi_film_panjang: 18,
      sisa_film_panjang: 2,
      gagal_film_panjang: 0,
      operasional_cost: 600000,
      kendaraan: 'KT 8821 LP (Triton)',
      keterangan: 'Pipeline tie-in 12 inch completed',
      tanggal: '2026-11-25',
      status: 'disetujui',
      status_daily: 'disetujui',
      idpersonil: 3,
      personils: ['Hendra Gunawan'],
    },
    {
      id: 4,
      idperusahaan: 1,
      idclient: 5,
      nama_project: 'PWHT & Ultrasonic Weld Inspection',
      iddaerahproject: 5,
      idpekerjaan: 5,
      shift: 'Siang',
      ambil_film_pendek: 0,
      produksi_film_pendek: 0,
      sisa_film_pendek: 0,
      gagal_film_pendek: 0,
      ambil_film_panjang: 0,
      produksi_film_panjang: 0,
      sisa_film_panjang: 0,
      gagal_film_panjang: 0,
      operasional_cost: 275000,
      kendaraan: 'L 1904 KQ',
      keterangan: 'PWHT header drum batch 2',
      tanggal: '2026-11-25',
      status: 'pending',
      status_daily: 'pending',
      idpersonil: 5,
      personils: ['Dedi Kurniawan'],
    },
  ],

  informasiJadwal: {
    pembuka: 'Selamat Malam Rekan-rekan Tim NDT PT Tritama Multikarya, berikut jadwal aktivitas pekerjaan besok:',
    penutup: 'Harap membawa APD lengkap, dosimeter, dan survey meter yang terkalibrasi. Safety First!',
  },

  penjadwalans: [
    {
      id: 1,
      idperusahaan: 1,
      tanggal: getOffsetDate(1),
      revisi: 1,
      wa_sent_at: null,
      wa_status: 'Siap Kirim',
      items: [
        {
          idclient: 1,
          iddaerahproject: 1,
          waktu: '07:30 WIB',
          idpersonil: 1,
          idpekerjaan: 1,
          keterangan: 'Bawa kamera Ir-192 + 50 film 4x10',
        },
        {
          idclient: 1,
          iddaerahproject: 1,
          waktu: '07:30 WIB',
          idpersonil: 2,
          idpekerjaan: 1,
          keterangan: 'Bawa kamera Ir-192 + 50 film 4x10',
        },
        {
          idclient: 3,
          iddaerahproject: 2,
          waktu: '08:00 WITA',
          idpersonil: 3,
          idpekerjaan: 2,
          keterangan: 'UT Probe 4MHz + Couplant',
        },
      ],
    },
    {
      id: 2,
      idperusahaan: 1,
      tanggal: getOffsetDate(0),
      revisi: 0,
      wa_sent_at: '2026-11-24 19:30:00',
      wa_status: 'Terkirim',
      items: [
        {
          idclient: 5,
          iddaerahproject: 5,
          waktu: '08:00 WIB',
          idpersonil: 5,
          idpekerjaan: 5,
          keterangan: 'Thermocouple & chart recorder ready',
        },
      ],
    },
  ],

  pegawais: [
    { id: 1, idperusahaan: 1, nik: 'TMK-2021-001', nama: 'Budi Santoso', jenis_kelamin: 'Laki-laki', alamat: 'Perum Bumi Cilegon Indah Blok C4', tanggal_lahir: '1993-04-12', tanggal_masuk: '2021-02-01', nama_agama: 'Islam', nama_tipe: 'Radiographer Level II' },
    { id: 2, idperusahaan: 1, nik: 'TMK-2022-004', nama: 'Andi Wijaya', jenis_kelamin: 'Laki-laki', alamat: 'Jl. SA Tirtayasa No. 18, Serang', tanggal_lahir: '1995-08-21', tanggal_masuk: '2022-05-15', nama_agama: 'Islam', nama_tipe: 'Asisten Radiografer' },
    { id: 3, idperusahaan: 1, nik: 'TMK-2020-002', nama: 'Hendra Gunawan', jenis_kelamin: 'Laki-laki', alamat: 'Jl. Soekarno Hatta Km 4, Balikpapan', tanggal_lahir: '1990-11-03', tanggal_masuk: '2020-01-10', nama_agama: 'Kristen', nama_tipe: 'UT / MT / PT Level II' },
    { id: 4, idperusahaan: 1, nik: 'TMK-2023-009', nama: 'Rizky Pratama', jenis_kelamin: 'Laki-laki', alamat: 'Jl. MT Haryono No. 55, Cilacap', tanggal_lahir: '1997-01-29', tanggal_masuk: '2023-07-01', nama_agama: 'Islam', nama_tipe: 'Teknisi NDT' },
  ],

  absensis: [
    { id: 1, idperusahaan: 1, idpegawai: 1, nik: 'TMK-2021-001', nama: 'Budi Santoso', hari: 'Selasa', tanggal: getOffsetDate(0), datang: '07:42:10', pulang: '17:05:33', izin: '-', keterangan: 'Hadir di site Krakatau Posco' },
    { id: 2, idperusahaan: 1, idpegawai: 2, nik: 'TMK-2022-004', nama: 'Andi Wijaya', hari: 'Selasa', tanggal: getOffsetDate(0), datang: '07:48:22', pulang: '17:10:04', izin: '-', keterangan: 'Hadir di site Krakatau Posco' },
    { id: 3, idperusahaan: 1, idpegawai: 3, nik: 'TMK-2020-002', nama: 'Hendra Gunawan', hari: 'Selasa', tanggal: getOffsetDate(0), datang: '07:55:00', pulang: '17:00:18', izin: '-', keterangan: 'Hadir di Balikpapan' },
    { id: 4, idperusahaan: 1, idpegawai: 4, nik: 'TMK-2023-009', nama: 'Rizky Pratama', hari: 'Selasa', tanggal: getOffsetDate(0), datang: '-', pulang: '-', izin: 'Cuti Tahunan', keterangan: 'Izin keperluan keluarga' },
  ],
};

export function getOffsetDate(days = 0) {
  const d = new Date();
  d.setDate(d.getDate() + days);
  const yyyy = d.getFullYear();
  const mm = String(d.getMonth() + 1).padStart(2, '0');
  const dd = String(d.getDate()).padStart(2, '0');
  return `${yyyy}-${mm}-${dd}`;
}

export function formatWaSchedule(jadwal, statusLabel = null) {
  const { informasiJadwal, clients, daerahProjects, personils, pekerjaans } = store;
  const dateObj = new Date(jadwal.tanggal + 'T00:00:00');
  const formattedDate = `${String(dateObj.getDate()).padStart(2, '0')}/${String(dateObj.getMonth() + 1).padStart(2, '0')}/${dateObj.getFullYear()}`;

  let pesan = `${informasiJadwal.pembuka}\n\n`;
  pesan += `*Jadwal Aktifitas Pekerjaan*\n------------------------------------------\n`;
  pesan += `*Tanggal:* ${formattedDate}\n*Rev:* ${jadwal.revisi}`;
  if (statusLabel || jadwal.revisi > 0) {
    pesan += `\n*Status:* ${statusLabel || 'Perubahan'}`;
  }
  pesan += `\n\n`;

  const grouped = new Map();
  for (const item of jadwal.items) {
    const key = `${item.idclient}-${item.iddaerahproject}-${item.waktu}`;
    if (!grouped.has(key)) grouped.set(key, []);
    grouped.get(key).push(item);
  }

  let idx = 1;
  for (const [, groupItems] of grouped) {
    const first = groupItems[0];
    const client = clients.find((c) => c.id === Number(first.idclient));
    const daerah = daerahProjects.find((d) => d.id === Number(first.iddaerahproject));

    pesan += `------------------------------------------\n`;
    pesan += `${idx} - *${client ? client.nama_perusahaan : 'Client'}*\n`;
    pesan += `Lokasi: *${daerah ? daerah.nama_daerah : '-'}*\n`;
    pesan += `Sampai di Lokasi: *${first.waktu}*\n\n`;

    for (const gi of groupItems) {
      const personil = personils.find((p) => p.id === Number(gi.idpersonil));
      const pekerjaan = pekerjaans.find((pk) => pk.id === Number(gi.idpekerjaan));
      pesan += `- ${personil ? personil.nama : '-'} *(${pekerjaan ? pekerjaan.nama_pekerjaan : '-'})*\n`;
    }
    pesan += `\n*Keterangan*: ${first.keterangan || '-'}\n\n`;
    idx++;
  }

  pesan += `${informasiJadwal.penutup}\n`;
  return pesan;
}
