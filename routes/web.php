<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PerusahaanController;
use App\Http\Controllers\TipePekerjaController;
use App\Http\Controllers\KontrakKerjaController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\KriteriaPenilaianController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\CutiController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\GantiPasswordController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\AgamaController;
use App\Http\Controllers\DaerahController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\KotakMasukController;
use App\Http\Controllers\SatuanController;

use App\Http\Controllers\ProjectController;
use App\Http\Controllers\BarangJasaController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\DetailProjectController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\PersonilController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BarangMasukKeluarController;

use App\Http\Controllers\DetailFilmProjectController;
use App\Http\Controllers\DetailPersonilProjectController;
use App\Http\Controllers\DaerahProjectController;
use App\Http\Controllers\DaerahPersonilController;
use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\TimeSheetController;
use App\Http\Controllers\LaporanFilmController;
use App\Http\Controllers\LaporanReshootProduksiController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\IsotopController;
use App\Http\Controllers\DeskripsiItemController;
use App\Http\Controllers\DeskripsiLainyaController;
use App\Http\Controllers\PenjadwalanController;
use App\Http\Controllers\InformasiJadwalController;
use Yaza\LaravelGoogleDriveStorage\Gdrive;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Auth::routes();

Route::get('/qrcodewa', function () {
	return "test";
	// Storage::disk('google')->put('test.txt', 'Hello World');
    // return view('qrcodewa.index');
});

Route::get('/upload', function() {
	// return "test";
	Gdrive::makeDir('MyFolder');
    Storage::disk('google')->put('MyFolder/test.txt', 'Hello World');
});

Route::middleware(['auth' => 'prevent-back-history'])->group(function(){
	// Route::get('/', [LoginController::class, 'index']);
	// Route::post('login', [LoginController::class, 'login']);
	// Route::post('login', [ 'as' => 'login', 'uses' => 'LoginController@login']);
	Route::get('/', [LoginController::class, 'index']);
	Route::post('login', [LoginController::class, 'login']);

	Route::get('/loginpage', [LoginController::class, 'loginpage']);
	// Route::post('login', [App\Http\Controllers\LoginController::class, 'login']);
	Route::get('logout', [LoginController::class, 'logout']);

	Route::get('home', [App\Http\Controllers\HomeController::class, 'index']);

	Route::get('pegawai', [App\Http\Controllers\PegawaiController::class, 'index']);
	Route::get('pegawai/create', [App\Http\Controllers\PegawaiController::class, 'create']);
	Route::post('pegawai/store', [App\Http\Controllers\PegawaiController::class, 'store']);
	Route::get('pegawai/{id}/edit', [App\Http\Controllers\PegawaiController::class, 'edit']);
	Route::post('pegawai/update', [App\Http\Controllers\PegawaiController::class, 'update']);
	Route::get('pegawai/{id}/destroy', [App\Http\Controllers\PegawaiController::class, 'destroy']);
	Route::get('pegawai/{id}/show', [App\Http\Controllers\PegawaiController::class, 'show']);

	Route::get('lokasi_perusahaan', [App\Http\Controllers\LokasiPerusahaanController::class, 'index']);
	Route::get('lokasi_perusahaan/create', [App\Http\Controllers\LokasiPerusahaanController::class, 'create']);
	Route::post('lokasi_perusahaan/store', [App\Http\Controllers\LokasiPerusahaanController::class, 'store']);
	Route::get('lokasi_perusahaan/{id}/edit', [App\Http\Controllers\LokasiPerusahaanController::class, 'edit']);
	Route::get('lokasi_perusahaan/{id}/destroy', [App\Http\Controllers\LokasiPerusahaanController::class, 'destroy']);

	Route::get('absensi', [App\Http\Controllers\AbsensiController::class, 'index']);
	Route::get('absensi/{id}/show', [App\Http\Controllers\AbsensiController::class, 'show']);
	Route::get('absensi/{tanggalawal}/{tanggalakhir}/laporan', [App\Http\Controllers\AbsensiController::class, 'laporan']);

	Route::get('tipepekerja', [TipePekerjaController::class, 'index']);
	Route::get('tipepekerja/create', [TipePekerjaController::class, 'create']);
	Route::post('tipepekerja/store', [TipePekerjaController::class, 'store']);
	Route::get('tipepekerja/{id}/edit', [TipePekerjaController::class, 'edit']);
	Route::post('tipepekerja/update', [TipePekerjaController::class, 'update']);
	Route::get('tipepekerja/{id}/destroy', [TipePekerjaController::class, 'destroy']);
	Route::get('tipepekerja/{id}/show', [TipePekerjaController::class, 'show']);

	Route::get('kontrakkerja', [KontrakKerjaController::class, 'index']);
	Route::get('kontrakkerja/create', [KontrakKerjaController::class, 'create']);
	Route::post('kontrakkerja/store', [KontrakKerjaController::class, 'store']);
	Route::get('kontrakkerja/{id}/edit', [KontrakKerjaController::class, 'edit']);
	Route::post('kontrakkerja/update', [KontrakKerjaController::class, 'update']);
	Route::get('kontrakkerja/{id}/destroy', [KontrakKerjaController::class, 'destroy']);
	Route::get('kontrakkerja/{id}/show', [KontrakKerjaController::class, 'show']);
	Route::get('kontrakkerja/datakaryawan', [KontrakKerjaController::class, 'datakaryawan']);
	Route::get('kontrakkerja/formtablekaryawan', [KontrakKerjaController::class, 'formtablekaryawan']);

	Route::get('nilai', [NilaiController::class, 'index']);
	Route::get('nilai/create', [NilaiController::class, 'create']);
	Route::post('nilai/store', [NilaiController::class, 'store']);
	Route::get('nilai/{id}/edit', [NilaiController::class, 'edit']);
	Route::post('nilai/update', [NilaiController::class, 'update']);
	Route::get('nilai/{id}/destroy', [NilaiController::class, 'destroy']);
	Route::get('nilai/{id}/show', [NilaiController::class, 'show']);

	Route::get('kriteriapenilaian', [KriteriaPenilaianController::class, 'index']);
	Route::get('kriteriapenilaian/create', [KriteriaPenilaianController::class, 'create']);
	Route::post('kriteriapenilaian/store', [KriteriaPenilaianController::class, 'store']);
	Route::get('kriteriapenilaian/{id}/edit', [KriteriaPenilaianController::class, 'edit']);
	Route::post('kriteriapenilaian/update', [KriteriaPenilaianController::class, 'update']);
	Route::get('kriteriapenilaian/{id}/destroy', [KriteriaPenilaianController::class, 'destroy']);
	Route::get('kriteriapenilaian/{id}/show', [KriteriaPenilaianController::class, 'show']);

	Route::get('penilaian', [PenilaianController::class, 'index']);
	Route::get('penilaian/create', [PenilaianController::class, 'create']);
	Route::post('penilaian/store', [PenilaianController::class, 'store']);
	Route::get('penilaian/{id}/edit', [PenilaianController::class, 'edit']);
	Route::post('penilaian/update', [PenilaianController::class, 'update']);
	Route::get('penilaian/{id}/destroy', [PenilaianController::class, 'destroy']);
	Route::get('penilaian/{id}/show', [PenilaianController::class, 'show']);

	Route::get('cuti', [CutiController::class, 'index']);
	Route::get('cuti/create', [CutiController::class, 'create']);
	Route::post('cuti/store', [CutiController::class, 'store']);
	Route::get('cuti/{id}/edit', [CutiController::class, 'edit']);
	Route::post('cuti/update', [CutiController::class, 'update']);
	Route::get('cuti/{id}/destroy', [CutiController::class, 'destroy']);
	Route::get('cuti/{id}/show', [CutiController::class, 'show']);
	Route::get('cuti/{id}/datacuti', [CutiController::class, 'datacuti']);

	Route::get('jabatan', [JabatanController::class, 'index']);
	Route::get('jabatan/create', [JabatanController::class, 'create']);
	Route::post('jabatan/store', [JabatanController::class, 'store']);
	Route::get('jabatan/{id}/edit', [JabatanController::class, 'edit']);
	Route::post('jabatan/update', [JabatanController::class, 'update']);
	Route::get('jabatan/{id}/destroy', [JabatanController::class, 'destroy']);
	Route::get('jabatan/{id}/show', [JabatanController::class, 'show']);

	Route::get('agama', [AgamaController::class, 'index']);
	Route::get('agama/create', [AgamaController::class, 'create']);
	Route::post('agama/store', [AgamaController::class, 'store']);
	Route::get('agama/{id}/edit', [AgamaController::class, 'edit']);
	Route::post('agama/update', [AgamaController::class, 'update']);
	Route::get('agama/{id}/destroy', [AgamaController::class, 'destroy']);
	Route::get('agama/{id}/show', [AgamaController::class, 'show']);

	Route::get('daerah/{id}/showkabupatenkota', [DaerahController::class, 'showkabupatenkota']);

	Route::get('karyawan', [KaryawanController::class, 'index']);
	Route::get('karyawan/create', [KaryawanController::class, 'create']);
	Route::post('karyawan/store', [KaryawanController::class, 'store']);
	Route::get('karyawan/{id}/edit', [KaryawanController::class, 'edit']);
	Route::post('karyawan/update', [KaryawanController::class, 'update']);
	Route::get('karyawan/{id}/destroy', [KaryawanController::class, 'destroy']);
	Route::get('karyawan/{id}/show', [KaryawanController::class, 'show']);
	Route::get('karyawan/{id}/resetpassword', [KaryawanController::class, 'resetpassword']);

	Route::get('kotakmasuk', [KotakMasukController::class, 'index']);
	Route::get('kotakmasuk/create', [KotakMasukController::class, 'create']);
	Route::post('kotakmasuk/store', [KotakMasukController::class, 'store']);
	Route::get('kotakmasuk/{id}/edit', [KotakMasukController::class, 'edit']);
	Route::post('kotakmasuk/update', [KotakMasukController::class, 'update']);
	Route::get('kotakmasuk/{id}/destroy', [KotakMasukController::class, 'destroy']);
	Route::get('kotakmasuk/{id}/show', [KotakMasukController::class, 'show']);

	Route::get('satuan', [SatuanController::class, 'index']);
	Route::get('satuan/create', [SatuanController::class, 'create']);
	Route::post('satuan/store', [SatuanController::class, 'store']);
	Route::get('satuan/{id}/edit', [SatuanController::class, 'edit']);
	Route::post('satuan/update', [SatuanController::class, 'update']);
	Route::get('satuan/{id}/destroy', [SatuanController::class, 'destroy']);
	Route::get('satuan/{id}/show', [SatuanController::class, 'show']);

	// Route::get('pesanan', [PesananController::class, 'index']);
	// Route::get('pesanan/{id}/show', [PesananController::class, 'show']);

	// Route::get('detailpesanan', [DetailPesananController::class, 'index']);

	Route::get('resetpassword', [ResetPasswordController::class, 'index']);
	Route::get('resetpassword/{id}/reset', [ResetPasswordController::class, 'reset']);

	Route::get('gantipassword', [GantiPasswordController::class, 'index']);
	Route::post('gantipassword/update', [GantiPasswordController::class, 'update']);

	Route::get('project', [ProjectController::class, 'index']);
	Route::get('project/create', [ProjectController::class, 'create']);
	Route::post('project/store', [ProjectController::class, 'store']);
	Route::get('project/{id}/edit', [ProjectController::class, 'edit']);
	Route::post('project/update', [ProjectController::class, 'update']);
	Route::get('project/{id}/destroy', [ProjectController::class, 'destroy']);
	Route::get('project/{id}/show', [ProjectController::class, 'show']);
	Route::get('project/createstatus', [ProjectController::class, 'createstatus']);
	Route::post('project/updatestatus', [ProjectController::class, 'updatestatus']);
	Route::any('project/createfilm', [ProjectController::class, 'createfilm']);
	Route::post('project/storefilm', [ProjectController::class, 'storefilm']);
	Route::get('project/{id}/editfilm', [ProjectController::class, 'editfilm']);

	Route::get('barang-jasa', [BarangJasaController::class, 'index']);
	Route::get('barang-jasa/create', [BarangJasaController::class, 'create']);
	Route::post('barang-jasa/store', [BarangJasaController::class, 'store']);
	Route::get('barang-jasa/{id}/edit', [BarangJasaController::class, 'edit']);
	Route::post('barang-jasa/update', [BarangJasaController::class, 'update']);
	Route::get('barang-jasa/{id}/destroy', [BarangJasaController::class, 'destroy']);
	Route::get('barang-jasa/{id}/show', [BarangJasaController::class, 'show']);

	Route::get('invoice', [InvoiceController::class, 'index']);
	Route::get('invoice/create-langsung', [InvoiceController::class, 'createlangsung']);
	Route::get('invoice/buat-invoice', [InvoiceController::class, 'buatinvoice']);
	Route::get('invoice/update-invoice', [InvoiceController::class, 'formupdate']);
	Route::get('invoice/create', [InvoiceController::class, 'create']);
	Route::post('invoice/store', [InvoiceController::class, 'store']);
	Route::post('invoice/store-langsung', [InvoiceController::class, 'storelangsung']);
	Route::post('invoice/store-invoice', [InvoiceController::class, 'storeinvoice']);
	Route::get('invoice/{id}/edit', [InvoiceController::class, 'edit']);
	Route::post('invoice/update', [InvoiceController::class, 'update']);
	Route::get('invoice/{id}/destroy', [InvoiceController::class, 'destroy']);
	Route::get('invoice/{id}/show', [InvoiceController::class, 'show']);
	Route::get('invoice/dataproject', [InvoiceController::class, 'dataproject']);
	Route::get('invoice/createdetail', [InvoiceController::class, 'createdetail']);
	Route::get('invoice/createstatus', [InvoiceController::class, 'createstatus']);
	Route::post('invoice/updatestatus', [InvoiceController::class, 'updatestatus']);
	Route::post('invoice/updatestatusinvoicedicetak', [InvoiceController::class, 'updatestatusinvoicedicetak']);
	Route::get('invoice/cetakinvoice', [InvoiceController::class, 'cetakinvoice']);
	Route::get('invoice/cetakkwitansi', [InvoiceController::class, 'cetakkwitansi']);
	Route::get('invoice/laporan/{tanggalawal}/{tanggalakhir}/{pencarian}', [InvoiceController::class, 'laporan']);
	

	Route::get('detail-project', [DetailProjectController::class, 'index']);
	Route::get('detail-project/create', [DetailProjectController::class, 'create']);
	Route::post('detail-project/store', [DetailProjectController::class, 'store']);
	Route::get('detail-project/{id}/edit', [DetailProjectController::class, 'edit']);
	Route::post('detail-project/update', [DetailProjectController::class, 'update']);
	Route::get('detail-project/{id}/destroy', [DetailProjectController::class, 'destroy']);
	Route::get('detail-project/{id}/show', [DetailProjectController::class, 'show']);
	Route::get('detail-project/dataproject', [DetailProjectController::class, 'dataproject']);
	Route::get('detail-project/createdetail', [DetailProjectController::class, 'createdetail']);

	Route::get('tracking', [TrackingController::class, 'index']);
	Route::get('tracking/create', [TrackingController::class, 'create']);
	Route::post('tracking/store', [TrackingController::class, 'store']);
	Route::get('tracking/{id}/edit', [TrackingController::class, 'edit']);
	Route::post('tracking/update', [TrackingController::class, 'update']);
	Route::get('tracking/{id}/destroy', [TrackingController::class, 'destroy']);
	Route::get('tracking/{id}/show', [TrackingController::class, 'show']);
	Route::post('tracking/datatracking', [TrackingController::class, 'datatracking']);
	Route::get('tracking/laporan/{tanggalawal}/{tanggalakhir}/{pencarian}', [TrackingController::class, 'laporan']);

	Route::get('client', [ClientController::class, 'index']);
	Route::get('client/create', [ClientController::class, 'create']);
	Route::post('client/store', [ClientController::class, 'store']);
	Route::get('client/{id}/edit', [ClientController::class, 'edit']);
	Route::post('client/update', [ClientController::class, 'update']);
	Route::get('client/{id}/destroy', [ClientController::class, 'destroy']);
	Route::get('client/{id}/show', [ClientController::class, 'show']);

	Route::get('personil', [PersonilController::class, 'index']);
	Route::get('personil/create', [PersonilController::class, 'create']);
	Route::post('personil/store', [PersonilController::class, 'store']);
	Route::get('personil/{id}/edit', [PersonilController::class, 'edit']);
	Route::post('personil/update', [PersonilController::class, 'update']);
	Route::get('personil/{id}/destroy', [PersonilController::class, 'destroy']);
	Route::get('personil/{id}/show', [PersonilController::class, 'show']);
	Route::get('personil/{id}/reset', [PersonilController::class, 'reset']);

	Route::get('barang', [BarangController::class, 'index']);
	Route::get('barang/create', [BarangController::class, 'create']);
	Route::post('barang/store', [BarangController::class, 'store']);
	Route::get('barang/{id}/edit', [BarangController::class, 'edit']);
	Route::post('barang/update', [BarangController::class, 'update']);
	Route::get('barang/{id}/destroy', [BarangController::class, 'destroy']);
	Route::get('barang/{id}/show', [BarangController::class, 'show']);
	Route::get('barang/datamasukkeluarbarang', [BarangController::class, 'datamasukkeluarbarang']);

	Route::get('barang-masuk-keluar', [BarangMasukKeluarController::class, 'index']);
	Route::get('barang-masuk-keluar/create', [BarangMasukKeluarController::class, 'create']);
	Route::post('barang-masuk-keluar/store', [BarangMasukKeluarController::class, 'store']);
	Route::get('barang-masuk-keluar/{id}/edit', [BarangMasukKeluarController::class, 'edit']);
	Route::post('barang-masuk-keluar/update', [BarangMasukKeluarController::class, 'update']);
	Route::get('barang-masuk-keluar/{id}/destroy', [BarangMasukKeluarController::class, 'destroy']);
	Route::get('barang-masuk-keluar/{id}/show', [BarangMasukKeluarController::class, 'show']);

	Route::get('daerah-project', [DaerahProjectController::class, 'index']);
	Route::get('daerah-project/create', [DaerahProjectController::class, 'create']);
	Route::post('daerah-project/store', [DaerahProjectController::class, 'store']);
	Route::get('daerah-project/{id}/edit', [DaerahProjectController::class, 'edit']);
	Route::post('daerah-project/update', [DaerahProjectController::class, 'update']);
	Route::get('daerah-project/{id}/destroy', [DaerahProjectController::class, 'destroy']);
	Route::get('daerah-project/{id}/show', [DaerahProjectController::class, 'show']);
	
	Route::get('daerah-personil', [DaerahPersonilController::class, 'index']);
	Route::get('daerah-personil/create', [DaerahPersonilController::class, 'create']);
	Route::post('daerah-personil/store', [DaerahPersonilController::class, 'store']);
	Route::get('daerah-personil/{id}/edit', [DaerahPersonilController::class, 'edit']);
	Route::post('daerah-personil/update', [DaerahPersonilController::class, 'update']);
	Route::get('daerah-personil/{id}/destroy', [DaerahPersonilController::class, 'destroy']);
	Route::get('daerah-personil/{id}/show', [DaerahPersonilController::class, 'show']);
	Route::post('daerah-personil/data-daerah-personil', [DaerahPersonilController::class, 'datadaerah']);

	Route::get('kategori-barang', [KategoriBarangController::class, 'index']);
	Route::get('kategori-barang/create', [KategoriBarangController::class, 'create']);
	Route::post('kategori-barang/store', [KategoriBarangController::class, 'store']);
	Route::get('kategori-barang/{id}/edit', [KategoriBarangController::class, 'edit']);
	Route::post('kategori-barang/update', [KategoriBarangController::class, 'update']);
	Route::get('kategori-barang/{id}/destroy', [KategoriBarangController::class, 'destroy']);
	Route::get('kategori-barang/{id}/show', [KategoriBarangController::class, 'show']);

	Route::get('detail-film-project', [DetailFilmProjectController::class, 'index']);
	Route::get('detail-film-project/{id}/destroy', [DetailFilmProjectController::class, 'destroy']);

	Route::get('timesheet', [TimeSheetController::class, 'index']);
	Route::get('timesheet/create', [TimeSheetController::class, 'create']);
	Route::post('timesheet/store', [TimeSheetController::class, 'store']);
	Route::get('timesheet/{id}/edit', [TimeSheetController::class, 'edit']);
	Route::post('timesheet/update', [TimeSheetController::class, 'update']);
	Route::get('timesheet/{id}/destroy', [TimeSheetController::class, 'destroy']);
	Route::get('timesheet/{id}/show', [TimeSheetController::class, 'show']);
	Route::get('timesheet/personil', [TimeSheetController::class, 'personil']);
	Route::get('timesheet/laporan/{tanggalawal}/{tanggalakhir}', [TimeSheetController::class, 'laporan']);

	Route::get('daily-report', [TimeSheetController::class, 'dailyreport']);
	Route::get('daily-report/formedit', [TimeSheetController::class, 'formedit']);
	Route::get('daily-report/{id}/editstatus', [TimeSheetController::class, 'editstatus']);
	Route::post('daily-report/updatedaily', [TimeSheetController::class, 'updatedaily']);

	Route::get('perhitungan-timesheet', [TimeSheetController::class, 'perhitungan']);
	Route::post('perhitungan-timesheet/show', [TimeSheetController::class, 'detailtimesheet']);
	Route::get('perhitungan-timesheet/datatimesheet', [TimeSheetController::class, 'datatimesheet']);
	
	Route::get('detail-personil-project/{idfilmproject}/show', [DetailPersonilProjectController::class, 'show']);

	Route::get('laporan-film', [LaporanFilmController::class, 'index']);
	Route::get('laporan-film/create', [LaporanFilmController::class, 'create']);
	Route::get('laporan-film/{id}/edit', [LaporanFilmController::class, 'edit']);
	Route::post('laporan-film/update', [LaporanFilmController::class, 'update']);

	Route::get('laporan-reshoot-produksi', [LaporanReshootProduksiController::class, 'index']);
	Route::get('laporan-reshoot-produksi/datareshoot', [LaporanReshootProduksiController::class, 'datareshoot']);
	Route::post('laporan-reshoot-produksi/show', [LaporanReshootProduksiController::class, 'show']);
	Route::get('laporan-reshoot-produksi/laporan/{tanggalawal}/{tanggalakhir}', [LaporanReshootProduksiController::class, 'laporan']);

	Route::get('isotop', [IsotopController::class, 'index']);
	Route::get('isotop/create', [IsotopController::class, 'create']);
	Route::post('isotop/store', [IsotopController::class, 'store']);
	Route::get('isotop/{id}/edit', [IsotopController::class, 'edit']);
	Route::post('isotop/update', [IsotopController::class, 'update']);
	Route::get('isotop/{id}/destroy', [IsotopController::class, 'destroy']);
	Route::get('isotop/{id}/show', [IsotopController::class, 'show']);

	Route::get('deskripsi-item', [DeskripsiItemController::class, 'index']);
	Route::get('deskripsi-item/create', [DeskripsiItemController::class, 'create']);
	Route::post('deskripsi-item/store', [DeskripsiItemController::class, 'store']);
	Route::get('deskripsi-item/{id}/edit', [DeskripsiItemController::class, 'edit']);
	Route::post('deskripsi-item/update', [DeskripsiItemController::class, 'update']);
	Route::get('deskripsi-item/{id}/destroy', [DeskripsiItemController::class, 'destroy']);
	Route::get('deskripsi-item/{id}/show', [DeskripsiItemController::class, 'show']);

	Route::get('deskripsi-lainnya', [DeskripsiLainyaController::class, 'index']);
	Route::get('deskripsi-lainnya/create', [DeskripsiLainyaController::class, 'create']);
	Route::post('deskripsi-lainnya/store', [DeskripsiLainyaController::class, 'store']);
	Route::get('deskripsi-lainnya/{id}/edit', [DeskripsiLainyaController::class, 'edit']);
	Route::post('deskripsi-lainnya/update', [DeskripsiLainyaController::class, 'update']);
	Route::get('deskripsi-lainnya/{id}/destroy', [DeskripsiLainyaController::class, 'destroy']);
	Route::get('deskripsi-lainnya/{id}/show', [DeskripsiLainyaController::class, 'show']);

	Route::get('penjadwalan', [PenjadwalanController::class, 'index']);
	Route::get('penjadwalan/create', [PenjadwalanController::class, 'create']);
	Route::post('penjadwalan/store', [PenjadwalanController::class, 'store']);
	Route::get('penjadwalan/{id}/edit', [PenjadwalanController::class, 'edit']);
	Route::get('penjadwalan/{tanggal}/edittanggal', [PenjadwalanController::class, 'edittanggal']);
	Route::post('penjadwalan/update', [PenjadwalanController::class, 'update']);
	Route::get('penjadwalan/{id}/destroy', [PenjadwalanController::class, 'destroy']);
	Route::get('penjadwalan/{id}/show', [PenjadwalanController::class, 'show']);
	Route::get('penjadwalan/update-jadwal', [PenjadwalanController::class, 'updatejadwal']);
	Route::get('penjadwalan/update-multiple', [PenjadwalanController::class, 'updatemultiple']);
	Route::get('penjadwalan/form-utama', [PenjadwalanController::class, 'formutama']);
	Route::get('detail-pekerjaan', [PenjadwalanController::class, 'datatrackingpekerjaan']);
	Route::get('penjadwalan/form-daftar-personil', [PenjadwalanController::class, 'formdaftarpersonil']);
	Route::get('penjadwalan/data-personil', [PenjadwalanController::class, 'datapersonil']);

	Route::get('informasi-jadwal', [InformasiJadwalController::class, 'index']);
	Route::get('informasi-jadwal/create', [InformasiJadwalController::class, 'create']);
	Route::post('informasi-jadwal/store', [InformasiJadwalController::class, 'store']);
	Route::get('informasi-jadwal/{id}/edit', [InformasiJadwalController::class, 'edit']);
	Route::post('informasi-jadwal/update', [InformasiJadwalController::class, 'update']);
	Route::get('informasi-jadwal/{id}/destroy', [InformasiJadwalController::class, 'destroy']);
	Route::get('informasi-jadwal/{id}/show', [InformasiJadwalController::class, 'show']);
});
// Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
