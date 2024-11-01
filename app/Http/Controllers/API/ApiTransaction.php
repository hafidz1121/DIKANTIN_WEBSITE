<?php

namespace App\Http\Controllers\API;


use App\Models\Menu;
use App\Models\Kurir;
use App\Models\Kantin;
use App\Models\Customer;
use App\Models\Conversation;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\DetailTransaksi;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Crypt;
use App\Service\NotificationService;
use App\Http\Middleware\ApiKeyMiddleware;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Messaging\Notification;

class ApiTransaction extends Controller
{
    private NotificationService $service;
    public function __construct()
    {
        $this->middleware(ApiKeyMiddleware::class);
        // $this->service = new NotificationService();
    }

    // List Riwayat Pesanan Pada Setiap Customer
    public function riwayatCustomer(Request $request)
    {
        //Mencari user dari token yang di dapatkan dari request
        $token = $request->bearerToken();
        $user = Customer::where('token', $token)->first();

        if (isset($user)) {
            // return 'anu';
            $customer = $user->id_customer;
            $searchAll = $request->get('searchAll');
            $searchDate = $request->get('searchDate');

            // return $searchAll;
            if ($searchAll == '' && $searchDate == '') {
                $riwayatCutomer = Menu::select('transaksi.kode_tr', 'menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'menu.diskon', DB::raw('SUM(detail_transaksi.QTY) as penjualan_hari_ini'), DB::raw('SUM(detail_transaksi.subtotal_bayar) as jumlah_subtotal'), 'transaksi.created_at')
                    ->join('detail_transaksi', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                    ->join('transaksi', 'detail_transaksi.kode_tr', '=', 'transaksi.kode_tr')
                    ->join('customer', 'transaksi.id_customer', '=', 'customer.id_customer')
                    ->where('customer.id_customer', $customer)
                    ->where('transaksi.status_pengiriman', 'terima')
                    ->where(function ($query) use ($request) {
                        $query->where('transaksi.status_konfirm', '3')
                            ->orWhere('transaksi.status_konfirm', '2');
                    })
                    ->where('transaksi.status_pesanan', '3')
                    ->groupBy('transaksi.kode_tr', 'menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'menu.diskon', 'transaksi.created_at')
                    ->orderBy('transaksi.created_at', 'desc')
                    // ->limit(10)
                    ->get();

                return $this->sendMassage($riwayatCutomer, 200, true);
            } elseif ($searchAll == '' && $searchDate != '') {
                $riwayatCutomer = Menu::select('transaksi.kode_tr', 'menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'menu.diskon', DB::raw('SUM(detail_transaksi.QTY) as penjualan_hari_ini'), DB::raw('SUM(detail_transaksi.subtotal_bayar) as jumlah_subtotal'), 'transaksi.created_at')
                    ->join('detail_transaksi', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                    ->join('transaksi', 'detail_transaksi.kode_tr', '=', 'transaksi.kode_tr')
                    ->join('customer', 'transaksi.id_customer', '=', 'customer.id_customer')
                    ->where('customer.id_customer', $customer)
                    ->where('transaksi.status_pengiriman', 'terima')
                    ->where(function ($query) use ($request) {
                        $query->where('transaksi.status_konfirm', '3')
                            ->orWhere('transaksi.status_konfirm', '2');
                    })
                    ->where('transaksi.status_pesanan', '3')
                    ->whereDate('transaksi.created_at', $request->get('searchDate'))
                    ->groupBy('transaksi.kode_tr', 'menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'menu.diskon', 'transaksi.created_at')
                    ->orderBy('transaksi.created_at', 'desc')
                    // ->limit(10)
                    ->get();

                return $this->sendMassage($riwayatCutomer, 200, true);
            } elseif ($searchAll != '' && $searchDate == '') {
                $riwayatCutomer = Menu::select('transaksi.kode_tr', 'menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'menu.diskon', DB::raw('SUM(detail_transaksi.QTY) as penjualan_hari_ini'), DB::raw('SUM(detail_transaksi.subtotal_bayar) as jumlah_subtotal'), 'transaksi.created_at')
                    ->join('detail_transaksi', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                    ->join('transaksi', 'detail_transaksi.kode_tr', '=', 'transaksi.kode_tr')
                    ->join('customer', 'transaksi.id_customer', '=', 'customer.id_customer')
                    ->where('customer.id_customer', $customer)
                    ->where('transaksi.status_pengiriman', 'terima')
                    ->where(function ($query) use ($request) {
                        $query->where('transaksi.status_konfirm', '3')
                            ->orWhere('transaksi.status_konfirm', '2');
                    })
                    ->where('transaksi.status_pesanan', '3')
                    ->where('menu.nama', 'LIKE', $request->get('searchAll') . '%')
                    ->groupBy('transaksi.kode_tr', 'menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'menu.diskon', 'transaksi.created_at')
                    ->orderBy('transaksi.created_at', 'desc')
                    // ->limit(10)
                    ->get();

                return $this->sendMassage($riwayatCutomer, 200, true);
            } elseif ($searchAll != '' && $searchDate != '') {
                $riwayatCutomer = Menu::select('transaksi.kode_tr', 'menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'menu.diskon', DB::raw('SUM(detail_transaksi.QTY) as penjualan_hari_ini'), DB::raw('SUM(detail_transaksi.subtotal_bayar) as jumlah_subtotal'), 'transaksi.created_at')
                    ->join('detail_transaksi', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                    ->join('transaksi', 'detail_transaksi.kode_tr', '=', 'transaksi.kode_tr')
                    ->join('customer', 'transaksi.id_customer', '=', 'customer.id_customer')
                    ->where('customer.id_customer', $customer)
                    ->where('transaksi.status_pengiriman', 'terima')
                    ->where(function ($query) use ($request) {
                        $query->where('transaksi.status_konfirm', '3')
                            ->orWhere('transaksi.status_konfirm', '2');
                    })
                    ->where('transaksi.status_pesanan', '3')
                    ->where('menu.nama', 'LIKE', $request->get('searchAll') . '%')
                    ->whereDate('transaksi.created_at', $request->get('searchDate'))
                    ->groupBy('transaksi.kode_tr', 'menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'menu.diskon', 'transaksi.created_at')
                    ->orderBy('transaksi.created_at', 'desc')
                    // ->limit(10)
                    ->get();

                return $this->sendMassage($riwayatCutomer, 200, true);
            } else {
                return $this->sendMassage([], 500, false);
            }
        } else {
            return $this->sendMassage([], 404, false);
        }
    }


    public function tampilTransaksi($id_customer)
    {
        $customer = Transaksi::where('id_customer', $id_customer)->first();

        if (!$customer) {
            return response()->json(['message' => 'Tranksaksi tidak ditemukan'], 404);
        }

        return response()->json($customer);
    }

    // public function detailPesanan($kode_tr)
    // {
    //     $detail = Transaksi::findOrFail($kode_tr);

    //     if ($detail) {
    //         $trans = DB::table('menu')->join('detail_transaksi', 'detail_transaksi.kode_menu', '=', 'menu.id_menu')->select('menu.nama', 'detail_transaksi.QTY')->where('detail_transaksi.kode_tr', '=', $kode_tr)->get();
    //         return response()->json([$trans]);
    //     } else {
    //         return response()->json(['message', 'Transaksi tidak ditemukan'], 404);
    //     }
    // }

    public function tampilStatus($kode_tr, $status_pesanan, $status_konfirm)
    {
        $transaction = Transaksi::findOrFail($kode_tr);

        if ($transaction) {
            if ($status_pesanan == '1') {
                if ($status_konfirm == '1') {
                    $transaction->status_konfirm = '1';
                    $transaction->save();
                    return $this->sendMassage('Memasak', 200, true);
                } elseif ($status_konfirm == '2') {
                    $transaction->status_konfirm = '2';
                    $transaction->save();
                    return $this->sendMassage('Menunggu kurir', 200, true);
                } else {
                    return $this->sendMassage('Diproses', 200, true);
                }
            }

            if ($status_pesanan == '2') {
                if ($status_konfirm == '3') {
                    $transaction->status_konfirm = '3';
                    $transaction->save();
                    return $this->sendMassage('Proses', 200, true);
                }
            }

            if ($status_pesanan == '3') {
                if ($status_konfirm == '4') {
                    $transaction->status_konfirm = '4';
                    $transaction->save();
                    return $this->sendMassage('Menunggu', 200, true);
                } elseif ($status_konfirm == '5') {
                    $transaction->status_konfirm = '5';
                    $transaction->save();
                    return $this->sendMassage('Selesai', 200, true);
                }
            }
        }
    }

    public function selectKodeTr(Request $request)
    {
        $token = $request->bearerToken();
        $user = Customer::where('token', $token)->first();

        if (!$user) {
            return $this->sendMassage('Token tidak valid', 401, false);
        }

        $getKodeTransaksi = Transaksi::select('kode_tr')->where('id_customer', $user->id_customer)->where('status_pengiriman', null)->orderBy('transaksi.created_at', 'desc')
            ->first();

        if (isset($getKodeTransaksi)) {
            return $this->sendMassage($getKodeTransaksi->kode_tr, 200, true);
        } else {
            return $this->sendMassage([], 400, false);
        }
    }

    public function statusKurir($kode_tr, $status_konfirm)
    {
        $kurir = Transaksi::findOrFail($kode_tr);

        if ($kurir) {
            if ($status_konfirm == '6') {
                $kurir->status_konfirm = '6';
                $kurir->status_pengiriman = 'Proses';
                $kurir->save();
                return $this->sendMassage($kurir->status_pengiriman, 200, true);
            } elseif ($status_konfirm == '7') {
                $kurir->status_konfirm = '7';
                $kurir->status_pengiriman = 'Kirim';
                $kurir->save();
                return $this->sendMassage($kurir->status_pengiriman, 200, true);
            }
        }
    }

    // List Pesanan Pada Setiap Customer
    public function transaksiCustomer(Request $request)
    {

        try {
            $now = Carbon::now();
            $threePM = $now->copy()->setHour(15)->setMinute(0)->setSecond(0);
            if ($now->isAfter($threePM) && env('APP_ENV') == "production") {
                return response()->json("Batas Pelayanan Transaksi adalah Jam 7 pagi hingga Jam 3 sore", 400);
            }

            $dataDetailOrderan = $request->detail_orderan;
            $token = $request->bearerToken();
            $user = Customer::where('token', $token)->first();
            $customer = $user->id_customer;
            $totalOngkir = Kurir::select('total_biaya_kurir')->where('id_kurir', 3219)->first();

            $dataOrderan = $request->orderan;
            $today = Carbon::now();

            $randomNumber = Carbon::now()->getTimestamp() * rand(1, 9);



            $kodeTr = "TRDKN" . $randomNumber;


            $Transaksi = new Transaksi();
            $Transaksi->kode_tr = $kodeTr;
            $Transaksi->status_konfirm = "1";
            $Transaksi->status_pesanan = "1";
            $Transaksi->tanggal = $today;
            $Transaksi->id_customer = $customer;

            // $Transaksi->id_kurir = $dataDetailOrderan['id_kurir'];
            $Transaksi->total_bayar = $dataDetailOrderan['total_bayar'];
            $Transaksi->total_harga = $dataDetailOrderan['total_harga'];
            $Transaksi->kembalian = $dataDetailOrderan['kembalian'];
            $Transaksi->status_pengiriman = "proses";
            // $Transaksi->bukti_pengiriman = $dataDetailOrderan['bukti_pengiriman'];
            $Transaksi->no_meja = 0;
            $Transaksi->model_pembayaran = $dataDetailOrderan['model_pembayaran'];
            $Transaksi->total_biaya_kurir = $totalOngkir->total_biaya_kurir; // set 300 pada setiap 1 transaksi online
            $Transaksi->expired_at = now()->addMinutes(1);
            $Transaksi->save();

            foreach ($dataOrderan as $key => $value) {
                $kantinMenu = Menu::find($value['kode_menu']);
                $userKantin = User::with('Kantin')->where('id_kantin', $kantinMenu->id_kantin)->first();

                Conversation::create([
                    "id_transaksi" => $kodeTr,
                    "id_customer" => $customer,
                    "id_partisipan" => $userKantin->id_user,
                    "tipe_partisipan" => 'kantin'
                ]);

                $detail = new DetailTransaksi();
                $hargaPokokMenu = Menu::where('id_menu', $value['kode_menu'])->first();
                $detail->kode_tr = $kodeTr;
                $detail->kode_menu = $value['kode_menu'];
                $detail->QTY = $value['qty_barang'];
                $detail->subtotal_hargapokok = $hargaPokokMenu->harga_pokok * $value['qty_barang'];
                $detail->subtotal_bayar = $value['total_harga_barang'];
                $detail->catatan = $value['catatan'];
                $detail->status_konfirm = 'menunggu';
                $detail->save();
                // $this->service->sendNotifToSpesidicToken(
                //     $userKantin->token_fcm,
                //     Notification::create('Pesanan Baru', 'Ada Pesanan Baru nih')
                //     ,
                //     [
                //         'detail' => $detail
                //     ]
                // );
            }
            // send message to customer
            return $this->sendMassage("Data berhasil di tambahkan", 200, true);
        } catch (\Throwable $th) {
            //throw $th;
            return $this->sendMassage($th->getMessage(), 500, false);
        }
    }

    public function transaksiCustomerOnlineDiTempat(Request $request)
    {
        try {
            $dataDetailOrderan = $request->detail_orderan;
            $token = $request->bearerToken();
            $user = Customer::where('token', $token)->first();
            $customer = $user->id_customer;

            $dataOrderan = $request->orderan;
            $today = Carbon::now();

            $randomNumber = Carbon::now()->getTimestamp() * rand(1, 9);
            $kodeTr = "TRDKN" . $randomNumber;

            $Transaksi = new Transaksi();
            $Transaksi->kode_tr = $kodeTr;
            $Transaksi->tanggal = $today;
            $Transaksi->id_customer = $customer;
            $Transaksi->total_harga = $dataDetailOrderan['total_harga'];
            $Transaksi->total_bayar = 0;
            $Transaksi->kembalian = 0;
            $Transaksi->model_pembayaran = $dataDetailOrderan['model_pembayaran'];
            // $Transaksi->total_biaya_kurir = 3000; // set 300 pada setiap 1 transaksi online
            $Transaksi->expired_at = now()->addMinutes(1);
            $Transaksi->save();

            foreach ($dataOrderan as $key => $value) {
                $kantinMenu = Menu::find($value['kode_menu']);
                $userKantin = User::with('Kantin')->where('id_kantin', $kantinMenu->id_kantin)->first();

                $detail = new DetailTransaksi();
                $hargaPokokMenu = Menu::where('id_menu', $value['kode_menu'])->first();
                $detail->kode_tr = $kodeTr;
                $detail->kode_menu = $value['kode_menu'];
                $detail->QTY = $value['qty_barang'];
                $detail->subtotal_hargapokok = $hargaPokokMenu->harga_pokok * $value['qty_barang'];
                $detail->subtotal_bayar = $value['total_harga_barang'];
                $detail->catatan = $value['catatan'];
                $detail->status_konfirm = 'menunggu';
                $detail->save();
            }
            // send message to customer
            return $this->sendMassage("Data berhasil di tambahkan", 200, true);
        } catch (\Throwable $th) {
            //throw $th;
            return $this->sendMassage($th->getMessage(), 500, false);
        }
    }

    public function pesananBelumBayar(Request $request)
    {
        $token = $request->bearerToken();
        $user = Customer::where('token', $token)->first();
        $idCustomer = $user->id_customer;

        if (!$user) {
            return $this->sendMassage('Token tidak valid', 401, false);
        }

        $transaksi = Transaksi::with([
            'detail_transaksi' => function ($query) {
                $query->where('cancelled', '0');
            },
            'detail_transaksi.Menu'
        ])
        ->where('id_customer', $user->id_customer)
        ->where('status_pengiriman', null)
        ->orderBy('transaksi.created_at', 'desc')
        ->get();

        if (sizeof($transaksi) != 0) {

            $result = [];

            foreach ($transaksi as $key => $value) {
                $status_konfirm = $value['status_konfirm'];
                $status_pesanan = $value['status_pesanan'];
                $status_pengiriman = $value['status_pengiriman'];
                $value['total_bayar'] = $value['total_bayar'];
                $value['total_harga'] = $value['total_harga'];


                $kode_tr = $value['kode_tr'];

                $status = null;

                if ($status_konfirm == null && $status_pesanan == null && $status_pengiriman == null) {

                    $selectMemasak = Transaksi::select('detail_transaksi.status_konfirm')
                        ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
                        ->where('detail_transaksi.status_konfirm', 'memasak')
                        ->where('id_customer', $idCustomer)
                        ->where('transaksi.kode_tr', $kode_tr)
                        ->where('transaksi.status_pengiriman', null)
                        ->first();

                }

                $temp = [
                    'transaksi' => $value,
                ];

                $result[] = $temp;
            }
            // return $idCustomer;
            return $this->sendMassage($result, 200, true);
        } else {
            return $this->sendMassage([], 200, true);
        }
    }

    public function pesananDiproses(Request $request)
    {
        $token = $request->bearerToken();
        $user = Customer::where('token', $token)->first();
        $idCustomer = $user->id_customer;
        if (!$user) {
            return $this->sendMassage('Token tidak valid', 401, false);
        }

        // $transaksi = Transaksi::with('detail_transaksi.Menu')
        //     ->where('id_customer', $user->id_customer)
        //     ->where('status_pengiriman', 'proses')
        //     // ->where('detail_transaksi.cancelled', '0')
        //     ->orderBy('transaksi.created_at', 'desc')
        //     ->get();

        $transaksi = Transaksi::with([
            'detail_transaksi' => function ($query) {
                $query->where('cancelled', '0');
            },
            'detail_transaksi.Menu'
        ])
            ->where('id_customer', $user->id_customer)
            ->where('status_pengiriman', 'proses')
            ->orderBy('created_at', 'desc')
            ->get();Log::info("dataaa", [$transaksi]);

        // $transaksiCancelled = DetailTransaksi::whereHas('transaksi', function($query) use ($user) {
        //     $query->where('id_customer', $user->id_customer)
        //             ->where('status_pengiriman', 'proses');
        // })
        // ->where('cancelled', '1')
        // ->with('Menu')
        // ->orderBy('created_at', 'desc')
        // ->get();


        if (sizeof($transaksi) != 0) {
            // return $idCustomer;
            $result = [];

            foreach ($transaksi as $key => $value) {
                $status_konfirm = $value['status_konfirm'];
                $status_pesanan = $value['status_pesanan'];
                $status_pengiriman = $value['status_pengiriman'];
                $kode_tr = $value['kode_tr'];
                $value['total_bayar'] = $value['total_bayar'];
                $value['total_harga'] = $value['total_harga'];

                $status = null;

                if ($status_konfirm == '1' && $status_pesanan == '1' && $status_pengiriman == 'proses') {

                    $selectMemasak = Transaksi::select('detail_transaksi.status_konfirm')
                        ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
                        ->where('detail_transaksi.status_konfirm', 'memasak')
                        ->where('id_customer', $idCustomer)
                        ->where('transaksi.kode_tr', $kode_tr)
                        ->where('transaksi.status_pengiriman', 'proses')
                        ->first();

                    if ($selectMemasak) {
                        if ($selectMemasak->status_konfirm == 'memasak') {
                            $status = 'Memasak';
                        } else {
                            $status = 'Menunggu Konfirmasi';
                        }
                    } else {
                        $status = 'Menunggu Konfirmasi';
                    }

                } else if ($status_konfirm == '1' && $status_pesanan == '2' && $status_pengiriman == 'proses') {
                    $status = 'Memasak';
                } else if ($status_konfirm == '1' && $status_pesanan == '3' && $status_pengiriman == 'proses') {
                    $status = 'Menunggu kurir';
                }

                $temp = [
                    'status' => $status,
                    'transaksi' => $value,
                    // 'cancelled_transaksi' => $transaksiCancelled,
                ];

                $result[] = $temp;
            }

            return $this->sendMassage($result, 200, true);
        } else {
            return $this->sendMassage([], 200, true);
        }
    }



    public function pesananDikirim(Request $request)
    {
        $token = $request->bearerToken();
        $user = Customer::where('token', $token)->first();


        if (!$user) {
            return $this->sendMassage('Token tidak valid', 401, false);
        }

        // $transaksi = Transaksi::with('detail_transaksi.Menu')
        //     ->where('id_customer', $user->id_customer)
        //     ->where('status_pengiriman', 'kirim')
        //     ->orderBy('transaksi.created_at', 'desc')
        //     ->get();

        $transaksi = Transaksi::with([
            'detail_transaksi' => function ($query) {
                $query->where('cancelled', '0');
            },
            'detail_transaksi.Menu'
        ])
            ->where('id_customer', $user->id_customer)
            ->where('status_pengiriman', 'kirim')
            ->orderBy('created_at', 'desc')
            ->get();

        // return $this->sendMassage($transaksi, 200, true);

        if (sizeof($transaksi) != 0) {

            $result = [];

            foreach ($transaksi as $key => $value) {
                $status_konfirm = $value['status_konfirm'];
                $status_pesanan = $value['status_pesanan'];
                $status_pengiriman = $value['status_pengiriman'];
                $value['total_bayar'] = $value['total_bayar'];
                $value['total_harga'] = $value['total_harga'];
                $status = null;

                if ($status_konfirm == '2' && $status_pesanan == '3' && $status_pengiriman == 'kirim') {
                    $status = 'proses';
                }

                $temp = [
                    'status' => $status,
                    'transaksi' => $value,
                ];

                $result[] = $temp;

            }

            return $this->sendMassage($result, 200, true);
        } else {
            return $this->sendMassage([], 200, true);
        }
    }

    public function pesananDiterima(Request $request)
    {
        $token = $request->bearerToken();
        $user = Customer::where('token', $token)->first();

        if (!$user) {
            return $this->sendMassage('Token tidak valid', 401, false);
        }

        // $transaksi = Transaksi::with('detail_transaksi.Menu')
        //     ->where('id_customer', $user->id_customer)
        //     ->where('transaksi.status_konfirm', '2')
        //     ->where('transaksi.status_pesanan', '3')
        //     ->where('status_pengiriman', 'terima')
        //     ->orderBy('transaksi.created_at', 'desc')
        //     ->get();

        $transaksi = Transaksi::with([
            'detail_transaksi' => function ($query) {
                $query->where('cancelled', '0');
            },
            'detail_transaksi.Menu'
        ])
            ->where('id_customer', $user->id_customer)
            ->where('transaksi.status_konfirm', '2')
            ->where('transaksi.status_pesanan', '3')
            ->where('status_pengiriman', 'terima')
            ->orderBy('transaksi.created_at', 'desc')
            ->get();

        if (sizeof($transaksi) != 0) {

            $result = [];

            foreach ($transaksi as $key => $value) {
                $status_konfirm = $value['status_konfirm'];
                $status_pesanan = $value['status_pesanan'];
                $status_pengiriman = $value['status_pengiriman'];
                $value['total_bayar'] = $value['total_bayar'];
                $value['total_harga'] = $value['total_harga'];

                $status = null;

                if ($status_konfirm == '2' && $status_pesanan == '3' && $status_pengiriman == 'terima') {
                    $status = 'Menunggu';
                }

                $temp = [
                    'status' => $status,
                    'transaksi' => $value,
                ];

                $result[] = $temp;

            }

            return $this->sendMassage($result, 200, true);
        } else {
            return $this->sendMassage([], 200, true);
        }
    }

    public function pesananUntukDikirim(Request $request)
    {
        $token = $request->bearerToken();
        $user = Kurir::where('token', $token)->first();


        if (!$user) {
            return $this->sendMassage('Token tidak valid', 401, false);
        }

        $transaksi = Transaksi::with([
            'detail_transaksi' => function ($query) {
                $query->where('cancelled', '0');
            },
            'detail_transaksi.Menu'
        ])
            ->leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
            ->where('transaksi.id_kurir', '=', $user->id_kurir)
            ->where('transaksi.status_konfirm', '1')
            ->where('transaksi.status_pesanan', '3')
            ->where('transaksi.status_pengiriman', 'proses')
            ->orderBy('transaksi.created_at', 'desc')
            ->get();
        
        // return $this->sendMassage($transaksi, 200, true);

        if (sizeof($transaksi) != 0) {

            $result = [];

            foreach ($transaksi as $key => $value) {
                $status_konfirm = $value['status_konfirm'];
                $status_pesanan = $value['status_pesanan'];
                $status_pengiriman = $value['status_pengiriman'];
                $value['total_bayar'] = $value['total_bayar'];
                $value['total_harga'] = $value['total_harga'];

                $status = null;

                if ($status_konfirm == '1' && $status_pesanan == '3' && $status_pengiriman == 'proses') {
                    $status = 'proses';
                }

                $temp = [
                    'status' => $status,
                    'transaksi' => $value,
                ];

                $result[] = $temp;

            }
            return $this->sendMassage($result, 200, true);
        } else {
            return $this->sendMassage([], 200, true);
        }
    }

    public function pesananKonfirmasi(Request $request)
    {
        $token = $request->bearerToken();
        $user = Kurir::where('token', $token)->first();

        if (!$user) {
            return $this->sendMassage('Token tidak valid', 401, false);
        }

        $transaksi = Transaksi::with([
            'detail_transaksi' => function ($query) {
                $query->where('cancelled', '0');
            },
            'detail_transaksi.Menu'
        ])
            ->leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
            ->where('transaksi.id_kurir', '=', $user->id_kurir)
            ->where(function ($query) {
                $query->where('transaksi.status_pengiriman', '=', 'kirim')
                    ->orWhere('transaksi.status_pengiriman', '=', 'terima');
            })
            ->where('transaksi.status_konfirm', '2')
            ->where('transaksi.status_pesanan', '3')
            // ->groupBy('transaksi.kode_tr')
            ->orderBy('transaksi.created_at', 'desc')
            ->get();

        // return $transaksi;

        if (sizeof($transaksi) != 0) {

            $result = [];

            foreach ($transaksi as $key => $value) {
                $status_konfirm = $value['status_konfirm'];
                $status_pesanan = $value['status_pesanan'];
                $status_pengiriman = $value['status_pengiriman'];
                $value['total_bayar'] = $value['total_bayar'];
                $value['total_harga'] = $value['total_harga'];

                $status = null;

                if ($status_konfirm == '2' && $status_pesanan == '3' && $status_pengiriman == 'kirim') {
                    $status = 'Menunggu';
                } else if ($status_konfirm == '2' && $status_pesanan == '3' && $status_pengiriman == 'terima') {
                    $status = 'Menunggu 2';
                }
                $temp = [
                    'status' => $status,
                    'transaksi' => $value
                ];
                $result[] = $temp;
            }

            return $this->sendMassage($result, 200, true);
        } else {
            return $this->sendMassage([], 200, true);
        }
    }

    public function riwayatPesananKurir(Request $request)
    {
        $token = $request->bearerToken();
        $user = Kurir::where('token', $token)->first();

        if (!$user) {
            return $this->sendMassage('Token tidak valid', 401, false);
        }

        $transaksi = Transaksi::with([
            'detail_transaksi' => function ($query) {
                $query->where('cancelled', '0');
            },
            'detail_transaksi.Menu'
        ])
            ->leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
            ->where('transaksi.id_kurir', '=', $user->id_kurir)
            ->where('transaksi.status_pengiriman', 'terima')
            ->where('transaksi.status_konfirm', '3')
            ->where('transaksi.status_pesanan', '3')
            // ->groupBy('transaksi.kode_tr')
            ->orderBy('transaksi.created_at', 'desc')
            ->get();

        // return $transaksi;

        if (sizeof($transaksi) != 0) {

            $result = [];

            foreach ($transaksi as $key => $value) {
                $status_konfirm = $value['status_konfirm'];
                $status_pesanan = $value['status_pesanan'];
                $status_pengiriman = $value['status_pengiriman'];

                $status = null;

                if ($status_konfirm == '3' && $status_pesanan == '3' && $status_pengiriman == 'terima') {
                    $status = 'Selesai';
                }

                $temp = [
                    'status' => $status,
                    'transaksi' => $value
                ];

                $result[] = $temp;

            }

            return $this->sendMassage($result, 200, true);
        } else {
            return $this->sendMassage([], 200, true);
        }
    }

    public function offStatusProfile(Request $request)
    {
        $token = $request->bearerToken();
        $user = Kurir::where('token', $token)->first();

        if (!$user) {
            return $this->sendMassage('Token tidak valid', 401, false);
        }

        $infoStatus = Kurir::select('status')->where('token', $token)->first();

        if ($infoStatus->status == "1") {
            Kurir::where('token', $token)->update([
                'status' => "0"
            ]);
            return $this->sendMassage(0, 200, true);
        }
        return $this->sendMassage($infoStatus->status, 200, true);
    }

    // Function Massage
    public function sendMassage($text, $kode, $status)
    {
        return response()->json([
            'data' => $text,
            'code' => $kode,
            'status' => $status
        ], $kode);
    }

    public function cancelledTransaksi(Request $request)
    {
        $valid = false;
        $kodeTransaksi = $request->kode_tr;
        $token = $request->bearerToken();
        $user = Customer::where('token', $token)->first();
        $transaksiCustomer = Transaksi::with('Customer')->where('kode_tr', $kodeTransaksi)->first();

        $checkData = DetailTransaksi::where('kode_tr', $request->kode_tr)
            ->where('kode_menu', $request->kode_menu)
            ->where('status_konfirm', 'menunggu')
            ->first();

        $transaksi = Transaksi::where("kode_tr", $request->kode_tr)->first();

        $totalHarga = (int) $transaksi->total_harga - $checkData->subtotal_bayar;
        $kembalian = (int) $transaksi->total_bayar - $totalHarga - $transaksi->total_biaya_kurir;

        if (!$token) {
            return $this->sendMassage('Tolong masukkan token', 401, false);
        }

        if ($checkData != null) {
            DetailTransaksi::where('kode_tr', $request->kode_tr)
                ->where('kode_menu', $request->kode_menu)
                ->where('status_konfirm', 'menunggu')
                ->update([
                    'cancelled' => "1",
                ]);

            Transaksi::where("kode_tr", $request->kode_tr)
                ->update([
                    'total_harga' => $totalHarga,
                    'kembalian' => $kembalian,
                ]);
            // Mengirim notifikasi ke pengguna
            $this->service->sendNotifToSpesidicToken(
                $user->token_fcm,
                Notification::create('Pembatalan Pesanan', 'Pesanan Anda telah dibatalkan')
                ,
                [
                    'kode_tr' => $request->kode_tr,
                    'kode_menu' => $request->kode_menu
                ]
            );

            // Mengirim notifikasi ke kantin
            $kantinMenu = Menu::find($request->kode_menu);
            $userKantin = User::with('Kantin')->where('id_kantin', $kantinMenu->id_kantin)->first();

            $this->service->sendNotifToSpesidicToken(
                $userKantin->token_fcm,
                Notification::create('Pembatalan Pesanan', 'Ada pesanan yang dibatalkan')
                ,
                [
                    'kode_tr' => $request->kode_tr,
                    'kode_menu' => $request->kode_menu
                ]
            );

            $validatePesanan = DetailTransaksi::select('detail_transaksi.status_konfirm', 'detail_transaksi.kode_menu')->where('detail_transaksi.kode_tr', $kodeTransaksi)->where('detail_transaksi.cancelled', '0')->get()->toArray();

            foreach ($validatePesanan as $key => $value) {
                if ($value['status_konfirm'] != null) {
                    if ($value['status_konfirm'] == 'selesai') {
                        $valid = true;
                    } else {
                        $valid = false;
                        break;
                    }
                } else {
                    $valid = false;
                    break;
                }
            }

            $temp = [
                'valid' => $valid
            ];

            array_push($validatePesanan, $temp);

            if ($valid == true) {
                Transaksi::where('kode_tr', $kodeTransaksi)->update([
                    'id_kurir' => '3219',
                    'status_pesanan' => '3',
                ]);
                $kurir = Kurir::find('3219');
                if (isset($transaksiCustomer->Customer->token_fcm)) {
                    $this->service->sendNotifToSpesidicToken($transaksi->Customer->token_fcm, Notification::create("Pesanan Sudah Dimasak", "Pesananmu Sedang Menunggu Kurir mohon bersabar"), [
                        'kode_tr' => $kodeTransaksi,
                    ]);
                } else {
                    // user belum memiliki token
                }

                if (isset($kurir->token_fcm)) {
                    $this->service->sendNotifToSpesidicToken($kurir->token_fcm, Notification::create("Ada Pesanan", "Segera ambil pesanan kamu dan antar ke customer yaa"), [
                        'kode_tr' => $kodeTransaksi,
                    ]);
                }

            }

            return response()->json([
                'status' => "Berhasil cancel barang",
                'kode' => 1,
            ], 200);
        } else {
            return response()->json([
                'status' => "gagal cancel barang data tidak sesuai",
                'kode' => 0,
            ], 200);
        }

    }
}
