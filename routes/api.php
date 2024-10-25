<?php

use App\Http\Controllers\API\ApiAuth;
use App\Http\Controllers\API\ApiController;
use App\Http\Controllers\API\ApiDikantinOld;
use App\Http\Controllers\API\ApiMenuController;

use App\Http\Controllers\API\ApiTransaction;
use App\Http\Controllers\API\ChatController;
use App\Http\Controllers\API\SearchController;
use App\Http\Controllers\KantinController;
use App\Http\Controllers\PenjualanController;
use App\Http\Middleware\ApiKeyMiddleware;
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
// Route Login, Register, Forgot
// v1
Route::prefix('validate')->group(function () {
    // Customer
    Route::post('/login', [ApiController::class, 'loginUser']);
    Route::post('/getTokenCustomer', [ApiController::class, 'getTokenCustomer']);
    Route::post('/register', [ApiController::class, 'registerUser']);
    Route::post('/forgotPassword', [ApiAuth::class, 'forgotPassword']);
    // Route::post('/customerAccount', [ApiTransaction::class, 'editCustomer']);
    Route::post('/verifKode', [ApiAuth::class, 'verifKode']);
    Route::post('/confirmPassword', [ApiAuth::class, 'verifPasswordNew']);
    Route::get('/verified/{id}', [ApiController::class, 'verified'])->name('verifiedEmail');
    Route::post('/customerAccount', [ApiController::class, 'editCustomer']);
    Route::post('/imageProfile', [ApiController::class, 'profileImage']);
    Route::get('/profileShow', [ApiController::class, 'tampilCustomer']);

    //Kurir
    Route::post('/loginKurir', [ApiController::class, 'loginKurir']);
    Route::post('/getTokenKurir', [ApiController::class, 'getTokenKurir']);
    Route::post('/kurirProfile', [ApiController::class, 'kurirImage']);
    Route::post('/editProfile', [ApiController::class, 'editProfile']);
    Route::get('/kurirShow', [ApiController::class, 'tampilKurir']);
    Route::post('/logoutKurir', [ApiTransaction::class, 'offStatusProfile']);
    Route::put('/kurir/status', [ApiTransaction::class, "updateStatusKurir"]);

    // Kantin
    Route::post('/loginKantin', [ApiController::class, 'loginKantin']);
    Route::post('/getTokenKantin', [ApiController::class, 'getTokenKantin']);
    Route::post('/logoutKantin', [ApiController::class, 'logout']);
    Route::post('/updateprofile', [ApiController::class, 'updateprofile']);
    Route::post('/editStatus', [ApiController::class, 'editStatus']);
    Route::post('/userprofile', [ApiController::class, 'ubahprofile']);
});

// Route Product
Route::prefix('menu')->group(function () {
    // List Category of Product
    Route::get('/productBestToday/{searchAll?}', [ApiMenuController::class, 'productBestToday'])->where('searchAll', '.*');
    Route::get('/productWithDiscount/{searchAll?}', [ApiMenuController::class, 'productWithDiscount'])->where('searchAll', '.*');
    Route::get('/productAll/{searchAll?}', [ApiMenuController::class, 'product'])->where('searchAll', '.*');
    Route::get('/food/{searchAll?}', [ApiMenuController::class, 'product_food'])->where('searchAll', '.*');
    Route::get('/drink/{searchAll?}', [ApiMenuController::class, 'product_drink'])->where('searchAll', '.*');
    Route::get('/jajanan', [ApiMenuController::class, 'MenuSnack']);
    Route::get('/filterMenu/{idkantin}', [ApiMenuController::class, 'filterMenuPerkantin']);
    Route::get('/rekomendasiprodukk', [ApiMenuController::class, 'getRecommendationProduct']);

    // Menu Kantin
    Route::post('/apimenu', [ApiMenuController::class, 'apimenu']);
});
Route::get('/datakantin', [ApiMenuController::class, 'datakantin']);

// cancelled transaction
Route::post('/cancelled/transaksi', [ApiTransaction::class, 'cancelledTransaksi']);

Route::prefix('transaction')->group(function () {
    Route::post('/', [ApiTransaction::class, 'transaksiCustomer']);
    Route::post('/OnlineDitempat', [ApiTransaction::class, 'transaksiCustomerOnlineDiTempat']);

    // Button Request Pesanan
    Route::post('/konfirmasiPesanan', [ApiController::class, 'konfirmasiPesananNew']);

    // Button Request Transaksi terbaru
    Route::post('/kodeTrToQrCode', [ApiTransaction::class, 'selectKodeTr']);

    // Select Hours Now
    Route::post('/setOperationHour', [ApiController::class, 'operationalHour']);

    // cancelled
    // Route::get('/cancelled', [ApiTransaction::class, 'cancelledTransaksi']);

    // List Pesanan
    Route::get('/belumBayar', [ApiTransaction::class, 'pesananBelumBayar']);
    Route::get('/diproses', [ApiTransaction::class, 'pesananDiproses']);
    Route::get('/dikirim', [ApiTransaction::class, 'pesananDikirim']);
    Route::get('/diterima', [ApiTransaction::class, 'pesananDiterima']);
    Route::get('/untukDikirim', [ApiTransaction::class, 'pesananUntukDikirim']);
    Route::get('/konfirmasi', [ApiTransaction::class, 'pesananKonfirmasi']);
    Route::get('/riwayatTransaction', [ApiTransaction::class, 'riwayatCustomer']);
    Route::get('/riwayatKurir', [ApiTransaction::class, 'riwayatPesananKurir']);
    
    // list Orders Kantin and History Knatin
    Route::post('/listOrderKantin', [ApiController::class, 'listOrdersKantin']);
    Route::get('/riwayatKantin', [ApiDikantinOld::class, 'riwayatKantin']);
    Route::get('/RPH', [ApiDikantinOld::class, 'rekapPendapatanHarian']);
    Route::get('/RHP', [ApiDikantinOld::class, 'rekapHarianPerbarang']);
});

//Chat Route
Route::post('/getid', [ChatController::class, 'getIdChat']);
Route::post('/getidkurir', [ChatController::class, 'getIdChatKurir']);
Route::get('/getallmessage/{id}', [ChatController::class, 'getAllMessage']);
Route::post('/sendmessage', [ChatController::class, 'SendMessage']);
// List Riwayat Kantin
Route::post('/api-riwayat', [ApiDikantinOld::class, 'api_riwayat']);

// Count Data Succes And Process
Route::post('/apisucces-date', [ApiDikantinOld::class, 'apisucces_date']);
Route::post('/apiproses-date', [ApiDikantinOld::class, 'apiproses_date']);


// Isi Dashboard Kantin
Route::get("/transaction/count", [ApiDikantinOld::class, "countTransaction"]);
Route::get('/dataPenjualan', [ApiDikantinOld::class, 'dashboardPenjualan']);
Route::post('/statistik', [ApiDikantinOld::class, 'Statistik']);
Route::post('/rentangpendapatan', [ApiDikantinOld::class, 'rentangPendapatan']);
Route::post('/menuTerlaris', [ApiDikantinOld::class, 'menuTerlaris']);

// Request Kantin
Route::post('/updatestatus', [ApiDikantinOld::class, 'updateStatusPenjualan']);
Route::post('/updateBuka', [ApiDikantinOld::class, 'updateBuka']);
Route::post('/updateTutup', [ApiDikantinOld::class, 'updateTutup']);
Route::post('/updateada', [ApiDikantinOld::class, 'updateAda']);
Route::post('/updatehabis', [ApiDikantinOld::class, 'updateHabis']);
Route::get('/update', [ApiDikantinOld::class, 'barangada']);
Route::get('/baranghabis', [ApiDikantinOld::class, 'baranghabis']);
Route::get('/ubahHarga', [ApiDikantinOld::class, 'ubahHarga']);
Route::get('/updateselesai', [ApiDikantinOld::class, 'orderselesai']);
Route::get('/updatemenu', [ApiDikantinOld::class, 'menuada']);
Route::get('/customer/get-by-id-customer', [ApiDikantinOld::class, 'showByIdCustomer']);
Route::get("/customer/biayaKurir", [ApiController::class, "getBiayaKurir"]);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});



Route::get('/transaction/{id_customer}', [ApiTransaction::class, 'tampilTransaksi']);
Route::post('/pesananStatus/{kode_tr}/{status_pesanan}/{status_konfirm}', [ApiTransaction::class, 'tampilStatus']);

Route::post('/kurirStatus/{kode_tr}/{status_konfirm}', [ApiTransaction::class, 'statusKurir']);
Route::get('/detailTransaksi/{kode_tr}', [ApiTransaction::class, 'detailPesanan']);

// Route tambahan dari web lama
Route::post('/kon/save', [PenjualanController::class, 'store'])->name('penjualan.save');
Route::post('/penjualan/tambahJumlah', [PenjualanController::class, 'tambahJumlah'])->name('penjualan.tambahJumlah');
Route::post('/penjualan/kurangJumlah', [PenjualanController::class, 'kurangJumlah'])->name('penjualan.kurangJumlah');
Route::post('/penjualan/hapusItem', [PenjualanController::class, 'hapusItem'])->name('penjualan.hapusItem');



Route::post("/auth/kantin/sign", [KantinController::class, "login"]);
Route::put("/kantin/fcmtoken", [KantinController::class, "updateFcmToken"]);

Route::get("/kurir/pendapatan", [ApiController::class, "getPendapatanKurir"]);
Route::get('/units', [ApiController::class, 'getAllGedung']);
Route::put("/user/keterangan", [ApiController::class, 'updateUserKeterangan']);
Route::put("/user/unit", [ApiController::class, 'updateUserGedung']);


Route::get("user/transaksi/online/{id}", [ApiController::class, 'getTransactionById']);
Route::post('user/transaksi/online', [ApiController::class, 'bayarOnline']);




// versi 2

Route::prefix('/v2/validate')->group(function () {
    // Customer
    Route::post('/login', [ApiController::class, 'loginUser']);
    Route::post('/getTokenCustomer', [ApiController::class, 'getTokenCustomer']);
    Route::post('/register', [ApiController::class, 'registerUser']);
    Route::post('/forgotPassword', [ApiAuth::class, 'forgotPassword']);
    // Route::post('/customerAccount', [ApiTransaction::class, 'editCustomer']);
    Route::post('/verifKode', [ApiAuth::class, 'verifKode']);
    Route::post('/confirmPassword', [ApiAuth::class, 'verifPasswordNew']);
    Route::get('/verified/{id}', [ApiController::class, 'verified']);
    Route::post('/customerAccount', [ApiController::class, 'editCustomer']);
    Route::post('/imageProfile', [ApiController::class, 'profileImage']);
    Route::get('/profileShow', [ApiController::class, 'tampilCustomer']);

    //Kurir
    Route::post('/loginKurir', [ApiController::class, 'loginKurir']);
    Route::post('/getTokenKurir', [ApiController::class, 'getTokenKurir']);
    Route::post('/kurirProfile', [ApiController::class, 'kurirImage']);
    Route::post('/editProfile', [ApiController::class, 'editProfile']);
    Route::get('/kurirShow', [ApiController::class, 'tampilKurir']);
    Route::post('/logoutKurir', [ApiTransaction::class, 'offStatusProfile']);
    Route::put('/kurir/status', [ApiTransaction::class, "updateStatusKurir"]);

    // Kantin
    Route::post('/loginKantin', [ApiController::class, 'loginKantin']);
    Route::post('/getTokenKantin', [ApiController::class, 'getTokenKantin']);
    Route::post('/logoutKantin', [ApiController::class, 'logout']);
    Route::post('/updateprofile', [ApiController::class, 'updateprofile']);
    Route::post('/editStatus', [ApiController::class, 'editStatus']);
    Route::post('/userprofile', [ApiController::class, 'ubahprofile']);
});

// Route Product
Route::prefix('/v2/menu')->group(function () {
    // List Category of Product
    Route::get('/productBestToday/{searchAll?}', [ApiMenuController::class, 'productBestToday']);
    Route::get('/productWithDiscount/{searchAll?}', [ApiMenuController::class, 'productWithDiscount']);
    Route::get('/productAll/{searchAll?}', [ApiMenuController::class, 'product'])->where('searchAll', '.*');
    Route::get('/food/{searchAll?}', [ApiMenuController::class, 'product_food']);
    Route::get('/drink/{searchAll?}', [ApiMenuController::class, 'product_drink'])->where('searchAll', '.*');

    // Menu Kantin
    Route::post('/apimenu', [ApiMenuController::class, 'apimenu']);
});

Route::prefix('/v2/transaction')->group(function () {
    Route::post('/', [ApiTransaction::class, 'transaksiCustomer']);
    Route::post('/OnlineDitempat', [ApiTransaction::class, 'transaksiCustomerOnlineDiTempat']);

    // Button Request Pesanan
    Route::post('/konfirmasiPesanan', [ApiController::class, 'konfirmasiPesananNew']);

    // Button Request Transaksi terbaru
    Route::post('/kodeTrToQrCode', [ApiTransaction::class, 'selectKodeTr']);

    // Select Hours Now
    Route::post('/setOperationHour', [ApiController::class, 'operationalHour']);

    // List Pesanan
    Route::get('/belumBayar', [ApiTransaction::class, 'pesananBelumBayar']);
    Route::get('/diproses', [ApiTransaction::class, 'pesananDiproses']);
    Route::get('/dikirim', [ApiTransaction::class, 'pesananDikirim']);
    Route::get('/diterima', [ApiTransaction::class, 'pesananDiterima']);
    Route::get('/untukDikirim', [ApiTransaction::class, 'pesananUntukDikirim']);
    Route::get('/konfirmasi', [ApiTransaction::class, 'pesananKonfirmasi']);
    Route::get('/riwayatTransaction', [ApiTransaction::class, 'riwayatCustomer']);
    Route::get('/riwayatKurir', [ApiTransaction::class, 'riwayatPesananKurir']);

    // list Orders Kantin and History Knatin
    Route::post('/listOrderKantin', [ApiController::class, 'listOrdersKantin']);
    Route::get('/riwayatKantin', [ApiDikantinOld::class, 'riwayatKantin']);
    Route::get('/RPH', [ApiDikantinOld::class, 'rekapPendapatanHarian']);
    Route::get('/RHP', [ApiDikantinOld::class, 'rekapHarianPerbarang']);
});

Route::prefix("v2")->group(function () {
    // List Riwayat Kantin
    Route::post('/api-riwayat', [ApiDikantinOld::class, 'api_riwayat']);

    // Count Data Succes And Process
    Route::post('/apisucces-date', [ApiDikantinOld::class, 'apisucces_date']);
    Route::post('/apiproses-date', [ApiDikantinOld::class, 'apiproses_date']);


    // Isi Dashboard Kantin
    Route::get("/transaction/count", [ApiDikantinOld::class, "countTransaction"]);
    Route::get('/dataPenjualan', [ApiDikantinOld::class, 'dashboardPenjualan']);
    Route::post('/statistik', [ApiDikantinOld::class, 'Statistik']);
    Route::post('/rentangpendapatan', [ApiDikantinOld::class, 'rentangPendapatan']);
    Route::post('/menuTerlaris', [ApiDikantinOld::class, 'menuTerlaris']);

    // Request Kantin
    Route::post('/updatestatus', [ApiDikantinOld::class, 'updateStatusPenjualan']);
    Route::post('/updateBuka', [ApiDikantinOld::class, 'updateBuka']);
    Route::post('/updateTutup', [ApiDikantinOld::class, 'updateTutup']);
    Route::post('/updateada', [ApiDikantinOld::class, 'updateAda']);
    Route::post('/updatehabis', [ApiDikantinOld::class, 'updateHabis']);
    Route::get('/update', [ApiDikantinOld::class, 'barangada']);
    Route::get('/baranghabis', [ApiDikantinOld::class, 'baranghabis']);
    Route::get('/ubahHarga', [ApiDikantinOld::class, 'ubahHarga']);
    Route::get('/updateselesai', [ApiDikantinOld::class, 'orderselesai']);
    Route::get('/updatemenu', [ApiDikantinOld::class, 'menuada']);
    Route::get('/customer/get-by-id-customer', [ApiDikantinOld::class, 'showByIdCustomer']);
    Route::get("/customer/biayaKurir", [ApiController::class, "getBiayaKurir"]);

    Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
        return $request->user();
    });



    Route::get('/transaction/{id_customer}', [ApiTransaction::class, 'tampilTransaksi']);
    Route::post('/pesananStatus/{kode_tr}/{status_pesanan}/{status_konfirm}', [ApiTransaction::class, 'tampilStatus']);

    Route::post('/kurirStatus/{kode_tr}/{status_konfirm}', [ApiTransaction::class, 'statusKurir']);
    Route::get('/detailTransaksi/{kode_tr}', [ApiTransaction::class, 'detailPesanan']);

    // Route tambahan dari web lama
    Route::post('/kon/save', [PenjualanController::class, 'store']);
    Route::post('/penjualan/tambahJumlah', [PenjualanController::class, 'tambahJumlah']);
    Route::post('/penjualan/kurangJumlah', [PenjualanController::class, 'kurangJumlah']);
    Route::post('/penjualan/hapusItem', [PenjualanController::class, 'hapusItem']);



    Route::post("/auth/kantin/sign", [KantinController::class, "login"]);
    Route::put("/kantin/fcmtoken", [KantinController::class, "updateFcmToken"]);

    Route::get("/kurir/pendapatan", [ApiController::class, "getPendapatanKurir"]);
    Route::get('/units', [ApiController::class, 'getAllGedung']);
    Route::put("/user/keterangan", [ApiController::class, 'updateUserKeterangan']);
    Route::put("/user/unit", [ApiController::class, 'updateUserGedung']);


    Route::get("user/transaksi/online/{id}", [ApiController::class, 'getTransactionById']);
    Route::post('user/transaksi/online', [ApiController::class, 'bayarOnline']);
});



// version
Route::get("/version", [APiController::class, "getLastVersion"]);
Route::post('/searchFrequency', [SearchController::class, 'updateSearchFrequency']);
