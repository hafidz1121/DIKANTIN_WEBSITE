<?php

namespace App\Http\Controllers;

use App\Events\OrderNotification;
use App\Models\DetailTransaksi;
use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\User;
use App\Service\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Kreait\Firebase\Messaging\Notification;

class PenjualanController extends Controller
{

    private NotificationService $service;

    public function __construct()
    {
        $this->service = new NotificationService();
    }

    public function allData(Request $req)
    {

        $data = Transaksi::all();

        foreach ($data as $key => $item) {
            $builder = new DetailTransaksi();

            $builder = $builder->where('id_penjualan', $item->id);

            if ($req->id_kantin) {
                $builder = $builder->where('id_kantin', $req->id_kantin);
            }

            if ($req->status) {
                $builder = $builder->where('status', $req->status);
            }

            $details = $builder->get();

            $data[$key]->details = $details;
        }

        return response()->json($data);

    }

    public function index()
    {
        // $penjualan = Transaksi::all();
        return view('dashboard.penjualan.index', [
            'title' => 'penjualan',
            'penjualan' => $penjualan
        ]);
    }

    public function tambahJumlah(Request $request)
    {
        $detail = DetailTransaksi::find($request->id);

        $jumlah = $detail->jumlah + 1;

        $harga = $detail->menus->harga * $jumlah;

        $data['jumlah'] = $jumlah;
        $data['harga'] = $harga;

        $detail->update($data);

        return response(true);
    }

    public function kurangJumlah(Request $request)
    {
        $detail = DetailTransaksi::find($request->id);

        $jumlah = $detail->jumlah - 1;

        $harga = $detail->menus->harga * $jumlah;

        $data['jumlah'] = $jumlah;
        $data['harga'] = $harga;

        $detail->update($data);

        return response(true);
    }

    public function hapusItem(Request $request)
    {
        $detail = DetailTransaksi::find($request->id)->delete();
        return response(true);
    }

    public function store(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'id_customer' => 'required',
            'no_meja' => 'required',
            'bayar' => 'required'
        ], [
            'id_customer.required' => 'Customer tidak boleh kosong',
            'no_meja.required' => 'No Meja tidak boleh kosoong'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => $validator->errors()->first(),
                'code' => 400,
                'status' => false
            ], 400);
        }

        $totalBiayaKurir = $request->input('total_biaya_kurir');
        $dataDetailOrderan = $request->details;
        $idCust = $request->id_customer;
        $total_bayar = $request->bayar;
        $total_harga = $request->total;
        $kembalian = $request->kembalian;
        $model_pembayaran = $request->model_pembayaran;
        $noMeja = $request->no_meja;
        $diskon = $request->diskon;
        $checkNoMeja = Transaksi::where('no_meja', $noMeja)->get();
        foreach ($checkNoMeja as $key => $value) {
            # code...
            if ($value->status_konfirm != 3 && $value->status_pesanan != 3) {
                return response()->json([
                    'status' => false,
                    'message' => "Transaksi Meja Pada meja belum selesai gunakan meja yang lain!",
                    'data' => null,
                ], 400)
                    ->header('Content-Type', 'application/json');
            }
        }
        $today = Carbon::now();
        $randomNumber = Carbon::now()->getTimestamp() * rand(1 , 9);
        $kodeTr = "TRDKN" . $randomNumber;
        $Transaksi = new Transaksi();
        $Transaksi->kode_tr = $kodeTr;
        $Transaksi->status_konfirm = "1";
        $Transaksi->status_pesanan = "1";
        $Transaksi->tanggal = $today;
        $Transaksi->id_customer = $idCust;
        $Transaksi->total_bayar = $total_bayar;
        $Transaksi->total_harga = $total_harga;
        $Transaksi->kembalian = $kembalian;
        $Transaksi->status_pengiriman = "proses";
        $Transaksi->model_pembayaran = $model_pembayaran;
        $Transaksi->no_meja = $noMeja;
        $Transaksi->expired_at = now()->addMinutes(1);
        $Transaksi->total_biaya_kurir = $totalBiayaKurir;
        $Transaksi->diskon = $diskon;

        $Transaksi->save();
        foreach ($dataDetailOrderan as $key => $value) {
            $kantinMenu = Menu::find($value['id_menu']);
            $userKantin = User::with('Kantin')->where('id_kantin', $kantinMenu->id_kantin)->first();

            $jumlah = $value['jumlah'];
            $hargaBarang = $value['harga'];
            $harga_pokok = $kantinMenu->harga_pokok;
            $subTotal = $jumlah * $hargaBarang;
            $subTotalPokok = $jumlah * $harga_pokok;
            $detail = new DetailTransaksi();
            $detail->kode_tr = $kodeTr;
            $detail->catatan = $value['catatan'];
            $detail->kode_menu = $value['id_menu'];
            $detail->QTY = $value['jumlah'];
            $detail->status_konfirm = 'menunggu';
            $detail->subtotal_bayar = $subTotal;
            $detail->subtotal_hargapokok = $subTotalPokok;

            $detail->save();
            $this->service->sendNotifToSpesidicToken(
                $userKantin->token_fcm ?? null,
                Notification::create('Pesanan Baru', 'Ada Pesanan Baru nih')
                ,
                [
                    'detail' => $detail
                ]
            );
        }

        return response()->json([
            'status' => true,
            'message' => "Berhasil",
            'data' => [
                'id' => $kodeTr,

            ]
        ], 200)
            ->header('Content-Type', 'application/json');

    }
}
