<?php

use App\Http\Controllers\AuthLoginController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GedungCotroller;
use App\Http\Controllers\JadwalLiburKantin;
use App\Http\Controllers\KantinController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\KurirController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanKurirController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MenuPublicController;
use App\Http\Controllers\NotificationCotroller;
use App\Http\Controllers\orderController;
use App\Http\Controllers\OrderDetailTransaksiController;
use App\Http\Controllers\OrderTransaksiController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\RekapitulasiController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SuccesController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MobileAppController;
use App\Http\Middleware\KasirMiddleware;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/', function () {
    return view('layout.pageLogin');
});

Route::post('loginWeb', [AuthLoginController::class, 'loginUser'])->name('loginUserWeb');
Route::get('google', [AuthLoginController::class, 'redirectToGoogle']);
Route::get('google/callback', [AuthLoginController::class, 'handleGoogleCallback']);

Auth::routes();
Route::middleware(['auth', 'auth.session'])->group(function () {


    Route::get("/kantin", [KantinController::class, "index"])->name("halaman_kantin");
    Route::get("/kantin/{id}", [KantinController::class, "edit"])->name('kantin-edit');
    Route::put("/kantin/{id}", [KantinController::class, "update"]);
    Route::delete("kantin", [KantinController::class, "destroy"]);
    Route::get("/kantin/add/create", [KantinController::class, "create"]);
    Route::post("/kantin/add/create", [KantinController::class, "store"]);





    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
    // Route::put('roles/{id}/edit', [RoleController::class, 'update'])->name('roles.update');

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/allOrder', [orderController::class, 'get_all_order']);
    Route::delete('/allOrder/{id}', [orderController::class, 'delete_order']);
    Route::get('/success', [SuccesController::class, 'get_order_solved']);
    Route::post('/success/{kode_tr}', [SuccesController::class, 'validate_success']);
    Route::post('/trouble/{kode_tr}', [SuccesController::class, 'trouble_transaction']);

    // transaksi


    Route::get('/transaksi', [TransaksiController::class, 'index']);

    Route::get('/riwayat_trs', [TransaksiController::class, 'riwayat_trs'])->name('riwayat');
    Route::get('/online_tanpakurir', [TransaksiController::class, 'online_tanpakurir'])->name('online_tanpakurir');
    Route::get('/online', [TransaksiController::class, 'order_online'])->name('online');
    Route::get('/transaksi/{id}', [TransaksiController::class, 'detail']);
    Route::get('/transaksiriwayat/{id}', [TransaksiController::class, 'cetak']);
    Route::get('/detail_tr/{id}', [TransaksiController::class, 'detail_tr']);
    Route::get('/detail_trr/{id}', [TransaksiController::class, 'detail_trr']);
    Route::delete('/transaksi/{id}', [TransaksiController::class, 'destroy']);
    Route::post('onlineTanpaKurirPay' , [TransaksiController::class , 'bayarOnlineTanpaKurir'])->name('online_tanpakurir.pay');
    Route::post('/konfirmasi_pesanankurir' , [TransaksiController::class , 'konfirmasi_pesanankurir'])->name('konfirmasi_pesanankurir');




    Route::get('/productAll', [MenuController::class, 'product']);
    Route::get('/searchProductAll', [MenuController::class, 'searchProduct']);
    Route::get('/menuAll', [MenuController::class, 'index']);
    Route::get('/menu/create', [MenuController::class, 'create']);
    Route::post('/menuCreate', [MenuController::class, 'store']);
    Route::get('/menu/{id}/edit', [MenuController::class, 'edit']);
    Route::put('/menu/{id}', [MenuController::class, 'update']);
    Route::delete('/menu/{id}', [MenuController::class, 'destroy']);
    Route::get('/rupiah', [MenuController::class, 'rupiah']);

    Route::get('/penjualan', [OrderTransaksiController::class, 'index']);
    Route::get('/penjualan/create', [OrderTransaksiController::class, 'create']);
    Route::post('/penjualan', [OrderTransaksiController::class, 'store']);
    Route::get('/penjualan/{id}/edit', [OrderTransaksiController::class, 'edit']);
    Route::put('/penjualan/{id}', [OrderTransaksiController::class, 'update']);
    Route::delete('/penjualan/{id}', [OrderTransaksiController::class, 'destroy']);

    Route::get('/detailpenjualan', [OrderDetailTransaksiController::class, 'index']);
    Route::get('/detailpenjualan/create', [OrderDetailTransaksiController::class, 'create']);
    Route::post('/detailpenjualan', [OrderDetailTransaksiController::class, 'store']);
    Route::get('/detailpenjualan/{id}/{id_menu}/edit', [OrderDetailTransaksiController::class, 'edit']);
    Route::put('/detailpenjualan/{id}/{id_menu}/', [OrderDetailTransaksiController::class, 'update']);
    Route::delete('/detailpenjualan/{id}', [OrderDetailTransaksiController::class, 'destroy']);

    Route::get('/kasir/{id}', [KasirController::class, 'struk']);
    Route::get('/kasir', [KasirController::class, 'index']);
    Route::post('/kasir', [KasirController::class, 'order']);
    Route::get('/kasir/{id}/{datetime}', [KasirController::class, 'reload']);
    Route::get('/kasir/hapussemua/{id}', [KasirController::class, 'hapussemua']);

    Route::get('/laporan', [LaporanController::class, 'index']);
    Route::get('/ceklaporan/cetak/{tglMulai}/{tglSelesai}/{idKantin}/{status}', [LaporanController::class, 'cekLaporan']);
    Route::get('/laporan/cetak/{tglMulai}/{tglSelesai}/{idKantin}/{status}', [LaporanController::class, 'cetak']);
    Route::get('/laporan/cetakSemua', [LaporanController::class, 'cetakSemua']);


    Route::post("/rekapitulasi/excel", [RekapitulasiController::class, "excel"])->name('rekapitulasi-excel');
    Route::get('/rekapitulasi', [RekapitulasiController::class, 'index']);
    Route::get('/cekRekapitulasi/cetak/{tglMulai}/{tglSelesai}', [RekapitulasiController::class, 'cekRekapitulasi']);
    Route::get('/rekapitulasi/cetak/{tglMulai}/{tglSelesai}', [RekapitulasiController::class, 'cetak']);
    Route::get('/detail_rekap/{id_kantin}', [RekapitulasiController::class, 'detail_rekap']);
    Route::get('/cekdetail_perkantin/{id_kantin}/{tglMulai}/{tglSelesai}', [RekapitulasiController::class, 'cekdetail_rekap']);
    Route::get('/cetakcekdetail_perkantin/{id_kantin}/{tglMulai}/{tglSelesai}', [RekapitulasiController::class, 'cetakcekdetail_rekap']);
    Route::get('/cetakdetail_perkantin/{id_kantin}', [RekapitulasiController::class, 'cetakdetail_rekap']);
    Route::get('/rekapitulasi/cetak-semua', [RekapitulasiController::class, 'cetakSemua'])->name('cetak.semua');

    // Route::get('/cekRekapitulasi/cetak/{tglMulai}/{tglSelesai}', [LaporanKurirController::class, 'cekRekapitulasi']);
    // Route::get('/kurir/cetak/{tglMulai}/{tglSelesai}', [LaporanKurirController::class, 'cetak']);
    // Route::get('/kurir/cetak-semua', [LaporanKurirController::class, 'cetakSemua'])->name('cetak.semua');



    Route::get('/pelanggan', [CustomerController::class, 'index']);
    Route::get('/konfirmasicust', [CustomerController::class, 'confirmasiCustomer']);
    Route::post('/verifikasi', [CustomerController::class, 'VerifikasiCustomer']);
    Route::get('/autocomplete', [CustomerController::class, 'search'])->name('autocomplete');
    Route::get('/customer/create', [CustomerController::class, 'create']);
    Route::post('/prosesCustomer', [CustomerController::class, 'store']);
    Route::get('/customer/{id}/edit', [CustomerController::class, 'edit']);
    Route::put('/customer/{id}', [CustomerController::class, 'update']);
    Route::post('/deleteCustomer/{id}', [CustomerController::class, 'destroy'])->name('deleteCustomer');

    Route::post("/laporan/cetak/excel", [LaporanController::class, "cetakExcel"])->name('laporan-excel');


    Route::get('/keuangan', [KeuanganController::class, "index"]);
    Route::get('/keuangan/kantin/history/{id}', [KeuanganController::class, "historyKantin"])->name('history-kantin');
    Route::get('/keuangan/kurir/history/{id}', [KeuanganController::class, "historyKurir"])->name('history-kurir');
    Route::post('/keuangan/kantin', [KeuanganController::class, 'berikanDanaKantin'])->name('berikan-dana-kantin');
    Route::post('/keuangan/kurir', [KeuanganController::class, 'berikanDanaKurir'])->name('berikan-dana-kurir');
    Route::post('/keuangan/ubahsaldokantin', [KeuanganController::class, 'UbahSaldoKantin']);

    Route::get("/keuangan/kantin/{id}/history/{start}/{end}", [KeuanganController::class, "procesHistoryKantin"]);
    Route::get("/keuangan/kurir/{id}/history/{start}/{end}", [KeuanganController::class, "procesHistoryKurir"]);
    Route::post("/keuangan/history/kantin/export", [KeuanganController::class, "exportHistoryKantin"])->name("export-kantin");
    Route::post("/keuangan/history/kurir/export", [KeuanganController::class, 'exportHistoryKurir'])->name('export-kurir');
    Route::resource('mobileapp', MobileAppController::class);


Route::get('/kurirr', [LaporanKurirController::class, 'index']);
Route::post('/kurirr/export', [LaporanKurirController::class, 'export'])->name('kurir-excel');

Route::get('/cekOnkirKurir/cetak/{tglMulai}/{tglSelesai}', [LaporanKurirController::class, 'cekOnkirKurir']);

Route::get('/kurirku', [KurirController::class, 'index']);
Route::post('/ubahsemuaongkir', [KurirController::class, 'ubahSemuaOngkir'])->name("ubahSemuaOngkir");
Route::delete('/kurir/{id}', [KurirController::class, 'destroy']);

Route::get('/gedungAll', [GedungCotroller::class, 'index']);
Route::post('/tambah_gedung', [GedungCotroller::class, 'tambah_gedung'])->name('barang.tambahbarang');
Route::delete('/hapusgedung/{id}', [GedungCotroller::class, 'hapusgedung'])->name('hapusgedung.destroy');
Route::get('/gedung/{id}/edit', [GedungCotroller::class, 'edit']);
Route::put("/gedung/{id}", [GedungCotroller::class, "update"]);
// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/jadwal', [JadwalLiburKantin::class, 'index']);
Route::get('/tes', [JadwalLiburKantin::class, 'tess']);
Route::post('/tambahjadwal',[JadwalLiburKantin::class,'tambahdata']);
Route::post('/editjadwal',[JadwalLiburKantin::class,'editdata']);
Route::delete('/hapusjadwal/{id}', [JadwalLiburKantin::class,'hapusjadwal']);

Route::get('/ubah_status/{id}', [KantinController::class, 'ubahstatus']);


});

Route::get("/menus/all", [MenuPublicController::class, "findAll"]);

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
