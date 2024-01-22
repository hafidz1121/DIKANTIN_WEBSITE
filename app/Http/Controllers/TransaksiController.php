<?php

namespace App\Http\Controllers;

use App\Models\DetailTransaksi;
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
    public function index()
    {
        $transaksi = Transaksi::select('kode_tr', 'created_at', 'no_meja', 'total_bayar', 'total_harga', 'kembalian')
            ->groupBy('kode_tr')
            ->orderBy('kode_tr', 'desc')
            ->get();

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

        $transaksi = Transaksi::with(['detail_transaksi', 'Customer', 'Kurir'])->whereIn('status_pengiriman', ['terima', 'kirim', 'proses'])
            ->where('no_meja', '=', 0)->orderBy('created_at', 'desc')->get();
        return view('dashboard.transaksi.pesanan_online', compact('transaksi'));

        // return $transaksi;
    }

    public function detail($id)
    {

        $penjualan = Transaksi::with(['detail_transaksi', 'detail_transaksi', 'Customer'])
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


    }

}
