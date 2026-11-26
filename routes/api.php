<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiUserController;
use App\Http\Controllers\Api\ApiProdukTokoController;
use App\Http\Controllers\Api\ApiKategoriProdukTokoController;
use App\Http\Controllers\Api\ApiPesananController;
use App\Http\Controllers\Api\ApiDetailPesananController;
use App\Http\Controllers\Api\ApiKotakMasukController;
use App\Http\Controllers\Api\ApiExportDataController;
use App\Http\Controllers\Api\ApiMetodePembayaranController;
use App\Http\Controllers\Api\ApiPpnController;
use App\Http\Controllers\Api\ApiHelperController;
use App\Http\Controllers\Api\ApiInvoiceController;
use App\Http\Controllers\Api\ApiTrackingController;
use App\Http\Controllers\Api\ApiKaryawanController;
use App\Http\Controllers\Api\ApiPekerjaanController;
use App\Http\Controllers\Api\ApiClientController;
use App\Http\Controllers\Api\ApiPersonilController;
use App\Http\Controllers\Api\ApiBarangController;
use App\Http\Controllers\Api\ApiTimeSheetController;
use App\Http\Controllers\Api\ApiProjectClientController;
use App\Http\Controllers\Api\ApiDaerahProjectController;
use App\Http\Controllers\Api\ApiHistoryPersonilController;
use App\Http\Controllers\Api\ApiReshootProduksiController;
use App\Http\Controllers\Api\ApiUploadReportController;
use App\Http\Controllers\Api\ApiIsotopController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });


Route::controller(ApiUserController::class)->group(function () {
    Route::post('user/login', 'login');
    Route::post('user/gantipassword', 'gantipassword');
}); 

Route::controller(ApiInvoiceController::class)->group(function () {
    Route::post('invoice/show', 'show');
}); 

Route::controller(ApiHelperController::class)->group(function () {
    Route::post('helper/urlimage', 'urlimage');
}); 

Route::controller(ApiTrackingController::class)->group(function () {
    Route::post('tracking/show', 'show');
}); 

Route::controller(ApiKaryawanController::class)->group(function () {
    Route::post('karyawan/show', 'show');
});

Route::controller(ApiClientController::class)->group(function () {
    Route::post('client/show', 'show');
}); 

Route::controller(ApiPekerjaanController::class)->group(function () {
    Route::post('pekerjaan/show', 'show');
}); 

Route::controller(ApiPersonilController::class)->group(function () {
    Route::post('personil/show', 'show');
    Route::post('personil', 'index');
    Route::post('personil/kirimfilm', [ApiPersonilController::class, 'kirimfilm']);
    Route::post('personil/showsaldo', 'showsaldo');

}); 

Route::controller(ApiBarangController::class)->group(function () {
    Route::post('barang/show', 'show');
    Route::post('barang/datasurvey', 'datasurvey');

}); 

Route::controller(ApiTimeSheetController::class)->group(function () {
    Route::post('timesheet/store', 'store');
    Route::post('timesheet/store2', 'store2');
    Route::post('timesheet/show', 'show');
    Route::post('timesheet/show2', 'show2');
    Route::post('timesheet/edit', 'edit');
    Route::post('timesheet/update', 'update');
    Route::post('timesheet/destroy', 'destroy');
    Route::post('timesheet/totaltimesheet', 'totaltimesheet');
    Route::post('timesheet/datatimesheet', 'datatimesheet');
    Route::post('timesheet/uploadreport', 'uploadreport');
}); 

Route::controller(ApiProjectClientController::class)->group(function () {
    Route::post('project-client/show', 'show');
}); 

Route::controller(ApiDaerahProjectController::class)->group(function () {
    Route::post('daerah-project/show', 'show');
}); 

Route::controller(ApiHistoryPersonilController::class)->group(function () {
    Route::post('history-personil/show', 'show');
}); 

Route::controller(ApiReshootProduksiController::class)->group(function () {
    Route::post('reshoot-produksi/show', 'show');
    Route::post('reshoot-produksi/detail', 'detail');
}); 

Route::controller(ApiUploadReportController::class)->group(function () {
    Route::post('upload-report/store', 'store');
}); 

Route::controller(ApiIsotopController::class)->group(function () {
    Route::post('isotop/show', 'show');
}); 