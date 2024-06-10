<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
use App\Models\Kantin;
use App\Models\Kurir;
use App\Models\Menu;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class TransaksiController extends Controller
{
    function __construct()
    {
        // $this->middleware('permission:Transaksi-list|Transaksi-detail|Transaksi-hapus', ['only' => ['index', 'detail', 'destroy']]);
        // $this->middleware('permission:Transaksi-list', ['only' => ['index']]);
        // $this->middleware('permission:Transaksi-detail', ['only' => ['detail']]);
        // $this->middleware('permission:Transaksi-hapus', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $keyword = $request->search;
        $limit = $request->limit ?? 30;


        $transaksi = Transaksi::select('kode_tr', 'created_at', 'no_meja', 'total_bayar', 'total_harga', 'kembalian')
            ->groupBy('kode_tr')
            ->orderBy('tanggal', 'desc')
            ->where("tanggal", 'LIKE', '%' . "$keyword" . '%')
            ->orWhere("kode_tr", 'LIKE', '%' . "$keyword" . '%')
             ->orWhere("total_bayar", 'LIKE', '%' . "$keyword" . '%')
            ->paginate($limit);

        // return $transaksi;

        return view('dashboard.transaksi.index', [
            'data' => $transaksi
        ]);
    }
    public function konfirmasi_pesanankurir(Request $request)
    {
        // dd($request->all());
        $data = [
            'status_konfirm' => $request->input('status_konfirm')
        ];
        $id = $request->input('kode_tr');
        $pesanan = Transaksi::where('kode_tr', $id)->first();

        $pesanan->update($data);
        $pesanann = Transaksi::with(['detail_transaksi.menu.Kantin', 'kurir'])
            ->where('kode_tr', $id)
            ->first();




        // Periksa apakah $pesanann tidak null dan detailTransaksi sudah dimuat
        if ($pesanann && $pesanann->detail_transaksi) {
            // Menghitung subtotal_harga untuk setiap menu yang dikelompokkan berdasarkan kantin
            $subtotalPerKantin = $pesanann->detail_transaksi->where('cancelled', '0')->groupBy('menu.id_kantin')
                ->map(function ($detailTransaksiGroup) {
                    return $detailTransaksiGroup->sum('subtotal_hargapokok');
                });

            // Menambahkan hasil penjumlahan subtotal_harga ke saldo yang sudah ada pada setiap kantin
            foreach ($subtotalPerKantin as $id_kantin => $subtotal) {
                $kantin = Kantin::find($id_kantin);
                if ($kantin) {
                    $kantin->total_saldo += $subtotal;
                    $kantin->save();
                }
            }


            $kurir = Kurir::find($pesanan->id_kurir);

            $kurir->total_saldo = $kurir->total_saldo + $kurir->total_biaya_kurir;
            $kurir->save();
        } else {
            // Tangani kasus di mana $pesanann atau $pesanann->detailTransaksi adalah null
            // Anda dapat mencatat kesalahan, mengembalikan respons, atau menanganinya berdasarkan logika aplikasi Anda.
            // Contoh:
            return response()->json(['error' => 'Transaksi atau detail tidak ditemukan.'], 404);
        }

        // $subtotalPerKantin berisi penjumlahan subtotal_harga untuk setiap kantin
        // Saldo pada setiap kantin sudah diperbarui dengan penjumlahan subtotal_harga
        Alert::success('Success', 'Berhasil Konfirmasi Pesanan');
        return back();
    }
    public function riwayat_trs()
    {
        $transaksi = Transaksi::with(['detail_transaksi'])->where('status_konfirm', "<>", 3)->where("status_pesanan", '<>', 3)
            ->groupBy('kode_tr')
            ->orderBy('created_at', 'desc')
            ->get();
        $transaksi_online = Transaksi::with(['detail_transaksi'])->where('id_kurir', null)->where("total_bayar", "=", "")
            ->groupBy('kode_tr')
            ->orderBy('created_at', 'desc')
            ->get();

        // return $transaksi;

        return view('dashboard.transaksi.riwayat_trns', [
            'data' => $transaksi,
            'dataaa' => $transaksi_online,
        ]);
    }
    public function online_tanpakurir()
    {

        $transaksi_online = Transaksi::with(['detail_transaksi', 'Customer'])->where('id_kurir', null)->where("no_meja", "=", null)->where("status_konfirm", null)->where("status_pesanan", null)
            ->groupBy('kode_tr')
            ->orderBy('created_at', 'desc')
            ->get();

        // return $transaksi;

        return view('dashboard.transaksi.online_tanpakurir', [

            'dataaa' => $transaksi_online,
        ]);
    }
    public function order_online()
    {
        $transaksi = Transaksi::with(['detail_transaksi' => function($query){
            $query->where('cancelled', '0');
        }, 'Customer', 'Kurir'])
            ->where('no_meja', 0)
            ->orderBy('created_at', 'desc')
            ->get();
            // return $transaksi;
        return view('dashboard.transaksi.pesanan_online', compact('transaksi'));

        // return $transaksi;
    }

    public function detail($id)
    {

        $penjualan = Transaksi::with(['detail_transaksi' => function($query){
            $query->where('cancelled', '0');
        }, 'detail_transaksi', 'Customer'])
            ->where('kode_tr', $id)
            ->first();
        // return $penjualan;
        return view('dashboard.transaksi.cetak', [
            'penjualan' => $penjualan
        ]);
    }
    public function cetak($id)
    {
        $penjualan = Transaksi::with(['detail_transaksi', 'detail_transaksi', 'Customer'])
            ->where('kode_tr', $id)
            ->first();
        // return $penjualan;
        return view('dashboard.transaksi.cetak_riwayat', [
            'penjualan' => $penjualan
        ]);
    }
    public function detail_tr($id)
    {
        $penjualan = DetailTransaksi::with(['Menu'])
            ->where('kode_tr', $id)->get();

        // return $penjualan;
        return view('dashboard.transaksi.detail_tranakasi', [
            'penjualan' => $penjualan
        ]);
    }
    public function detail_trr($id)
    {
        $penjualan = DetailTransaksi::with(['Menu'])
            ->where('kode_tr', $id)->get();

        // return $penjualan;
        return view('dashboard.transaksi.detail_tranakasii', [
            'penjualan' => $penjualan
        ]);
    }


    public function destroy($id)
    {
        $data = Transaksi::findOrFail($id);
        $data->delete();
        return redirect()->back();
    }


    public function bayarOnlineTanpaKurir(Request $request)
    {

        $this->validate($request, [
            'total_harga' => 'required',
            'total_bayar' => 'required',
            'kembalian' => 'required',
            'no_meja' => 'required',
        ]);
        $data = $request->all();
        $checkNoMeja = Transaksi::where('no_meja', $data['no_meja'])->get();
        foreach ($checkNoMeja as $key => $value) {
            # code...
            if ($value->status_konfirm != 3 && $value->status_pesanan != 3) {
                Alert::error('Nomor meja sedang digunakan');
            }
        }
        unset($data['_token']);
        $transaksi = Transaksi::where('kode_tr', $data['kode_tr'])->first();

        if (isset($transaksi)) {
            $transaksi->total_bayar = str_replace('.', '', $data['total_bayar']);
            $transaksi->total_harga = str_replace('.', '', $data['total_harga']);
            $transaksi->diskon = str_replace('.', '', $data['diskon']);
            $transaksi->kembalian = str_replace('.', '', $data['kembalian']);
            $transaksi->status_konfirm = 1;
            $transaksi->status_pesanan = 1;
            $transaksi->status_pengiriman = 'proses';
            $transaksi->no_meja = $data['no_meja'];
            $transaksi->save();
            Alert::success('Berhasil Membayar silahkan cetak struk di transaksi terbaru');
            return redirect('riwayat_trs');
        }
        return back()->withErrors('Kode transaksi tidak ditemukan');
    }
}
