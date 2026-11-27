<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


// upload ktp dan selfi
Route::post('/upload-gambar-ktp-dan-selfi', function (Request $request) {
    $no_pengajuan = $request->no_pengajuan;

    $basePath = $_SERVER['DOCUMENT_ROOT'] . "/img/pengajuanasrama/$no_pengajuan";

    // Foto KTP
    if ($request->hasFile('foto_ktp')) {
        $foto_ktp = $request->file('foto_ktp');

        $path = "$basePath/ktp/";

        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        $foto_ktp->move($path, $request->fotoktpName);
    }

    // Foto Selfie
    if ($request->hasFile('foto_selfi')) {
        $foto_selfi = $request->file('foto_selfi');

        $path = "$basePath/selfi/";

        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        $foto_selfi->move($path, $request->fotoselfiName);
    }

    return response()->json([
        'status' => 200,
        'message' => 'Upload berhasil'
    ]);
});

// bukti pembayaran
Route::post('/upload-bukti-pembayaran', function (Request $request) {

    $no_pengajuan = $request->no_pengajuan;

    $basePath = $_SERVER['DOCUMENT_ROOT'] . "/img/pengajuanasrama/$no_pengajuan";

    // Foto Bukti Pembayaran
    if ($request->hasFile('bukti_pembayaran')) {

        $bukti_pembayaran = $request->file('bukti_pembayaran');

        $path = "$basePath/bukti_pembayaran/";

        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        $bukti_pembayaran->move($path, $request->buktipembayaranName);
    }

    return response()->json([
        'status' => 200,
        'message' => 'Upload bukti pembayaran berhasil'
    ]);
});
