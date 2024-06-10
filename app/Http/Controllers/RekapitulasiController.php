<?php

namespace App\Http\Controllers;

use App\Exports\RekapitulasiExport;
use App\Http\Middleware\AdminDLLMiddleware;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\DwpMiddleware;
use App\Http\Middleware\KasirMiddleware;
use App\Models\DetailTransaksi;
use App\Models\Kantin;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Excel;
use Maatwebsite\Excel\Facades\Excel as FacadesExcel;

class RekapitulasiController extends Controller
{

    function __construct()
    {
        $this->middleware([AdminDLLMiddleware::class]);
    }

    public function index()
    {
        $pendapatan_perkantin = [];
        $kantin = Kantin::all();

        foreach ($kantin as $key) {
            $data = DB::table('detail_transaksi')
                ->selectRaw('
        SUM(IF(
            menu.diskon IS NULL OR menu.diskon = 0,
            detail_transaksi.subtotal_hargapokok,
            detail_transaksi.subtotal_hargapokok - (menu.diskon / 100 * detail_transaksi.subtotal_hargapokok)
        )) AS harga_pokok,
        SUM(IF(
            menu.diskon IS NULL OR menu.diskon = 0,
            detail_transaksi.subtotal_bayar,
            detail_transaksi.subtotal_bayar - (menu.diskon / 100 * detail_transaksi.subtotal_bayar)
        )) AS harga_jual,
        menu.id_kantin,kantin.nama as nama_kantin
    ')
                ->join('transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
                ->join('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                ->join('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
                ->where('transaksi.status_pengiriman', '=', 'terima')
                ->where('cancelled', '0')
                ->whereDate('transaksi.tanggal', '=', now()->toDateString())
                ->groupBy('menu.id_kantin')->orderBy('kantin.id_kantin', 'asc')
                ->get();
        }
        // $dataQuery = DetailTransaksi::with([
        //     'Menu.Kantin:id,nama_kantin',
        // ])
        //     ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
        //     ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
        //     ->leftJoin('transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
        //     ->where('transaksi.status_pengiriman', 'terima');



        // $data = $dataQuery->selectRaw(
        //     "transaksi.kode_tr as kode, kantin.id_kantin as id_kantin,
        //     kantin.nama as nama_kantin,

        //     SUM(menu.harga) as harga_satuan,
        //     SUM(detail_transaksi.QTY) as jumlah,
        //     SUM(menu.diskon) as diskon,
        //     SUM(if(
        //         menu.diskon IS NULL OR menu.diskon = 0,
        //         menu.harga * detail_transaksi.QTY,
        //         (menu.harga * detail_transaksi.QTY) - (menu.diskon/100 * (menu.harga * detail_transaksi.QTY))
        //     )) as total, transaksi.model_pembayaran as metode,
        //     SUM(if(
        //         menu.diskon IS NULL OR menu.diskon = 0,
        //         menu.harga_pokok * detail_transaksi.QTY,
        //         (menu.harga_pokok * detail_transaksi.QTY) - (menu.diskon/100 * (menu.harga_pokok * detail_transaksi.QTY))
        //     )) as total_hargapokok, transaksi.model_pembayaran as metode"

        // )
        //     ->groupBy('kantin.id_kantin', 'kantin.nama', 'transaksi.model_pembayaran', 'transaksi.kode_tr')
        //     ->orderBy('kantin.id_kantin', 'asc')->whereDate('transaksi.created_at', now()->toDateString())
        //     ->get()->toArray();

        $jumlahQuery = Transaksi::leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
            ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
            ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')->whereDate('transaksi.created_at', now()->toDateString())
            ->where('transaksi.status_pengiriman', 'terima')->where('detail_transaksi.cancelled', '0');


        $jumlah = $jumlahQuery
            ->selectRaw('SUM(detail_transaksi.QTY) as jumlah')
            ->orderBy('transaksi.kode_tr', 'asc')
            ->value('jumlah');

        $sumTotalQuery = DetailTransaksi::leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', "=", 'detail_transaksi.kode_tr')->whereDate('transaksi.created_at', now()->toDateString())
            ->where('transaksi.status_pengiriman', 'terima')
            ->where('cancelled', '0');
        $sumTotalPokokQuery = DetailTransaksi::leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', "=", 'detail_transaksi.kode_tr')->whereDate('transaksi.created_at', now()->toDateString())
            ->where('transaksi.status_pengiriman', 'terima')
            ->where('cancelled', '0');

        $sumTotal = $sumTotalQuery
            ->selectRaw('SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga*QTY,
                (menu.harga*QTY) - (menu.diskon/100*(menu.harga*QTY))
            )) as total')
            ->value('total');
        $sumTotalPokok = $sumTotalPokokQuery
            ->selectRaw('SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga_pokok*QTY,
                (menu.harga_pokok*QTY) - (menu.diskon/100*(menu.harga_pokok*QTY))
            )) as total_pokok')
            ->value('total_pokok');
        $pendapatan = $sumTotal - $sumTotalPokok;
        $komisi_jti = $pendapatan * (45 / 100);
        $komisi_dwp = $pendapatan * (55 / 100);
        return view('dashboard.rekapitulasi.index', compact(['data', 'jumlah', 'sumTotal', 'sumTotalPokok', 'pendapatan', 'komisi_jti', 'komisi_dwp']));
    }

    public function cekRekapitulasi($tglMulai, $tglSelesai)
    {
        $tglSelesai = $tglSelesai . ' 23:59:00';
        $tglMulai = $tglMulai . ' 00:00:00';
        $pendapatan_perkantin = [];
        $kantin = Kantin::all();

        foreach ($kantin as $key) {
            $data = DB::table('detail_transaksi')
                ->selectRaw('
        SUM(IF(
            menu.diskon IS NULL OR menu.diskon = 0,
            detail_transaksi.subtotal_hargapokok,
            detail_transaksi.subtotal_hargapokok - (menu.diskon / 100 * detail_transaksi.subtotal_hargapokok)
        )) AS harga_pokok,
        SUM(IF(
            menu.diskon IS NULL OR menu.diskon = 0,
            detail_transaksi.subtotal_bayar,
            detail_transaksi.subtotal_bayar - (menu.diskon / 100 * detail_transaksi.subtotal_bayar)
        )) AS harga_jual,
        menu.id_kantin,kantin.nama as nama_kantin,kantin.id_kantin
    ')
                ->join('transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
                ->join('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                ->join('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
                ->where('transaksi.status_pengiriman', '=', 'terima')
                ->where('cancelled', '0')
                ->whereBetween('transaksi.tanggal', [$tglMulai, $tglSelesai])
                ->groupBy('menu.id_kantin')->orderBy('kantin.id_kantin', 'asc')
                ->get();
        }
    //     $data_palingbanyak_terjual = DB::table('detail_transaksi')
    // ->selectRaw('
    //     kantin.id_kantin,
    //     kantin.nama AS nama_kantin,
    //     menu.id_menu,
    //     menu.nama AS nama_menu,
    //     SUM(detail_transaksi.qty) AS total_qty_terjual
    // ')
    // ->join('menu', 'detail_transaksi.id_menu', '=', 'menu.id_menu')
    // ->join('kantin', 'menu.id_kantin', '=', 'kantin.id_kantin')
    // ->whereBetween('detail_transaksi.created_at', [$tglMulai, $tglSelesai])
    // ->groupBy('kantin.id_kantin', 'menu.id_menu')
    // ->orderBy('kantin.id_kantin')
    // ->orderByDesc('total_qty_terjual')
    // ->groupBy('kantin.id_kantin')
    // ->get();
    // dd($data_palingbanyak_terjual);

        // $tglSelesai = $tglSelesai . ' 23:59:00';
        // $tglMulai = $tglMulai . ' 00:00:00';
        // $dataQuery = DetailTransaksi::with([
        //     'Menu.Kantin:id,nama_kantin',
        // ])
        //     ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
        //     ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
        //     ->leftJoin('transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
        //     ->where('transaksi.status_pengiriman', 'terima');

        // if ($tglMulai === $tglSelesai) {
        //     $dataQuery->whereDate('detail_transaksi.created_at', $tglMulai);
        // } else {
        //     $dataQuery->whereBetween('detail_transaksi.created_at', [$tglMulai, $tglSelesai]);
        // }

        // $data = $dataQuery->selectRaw(
        //     "transaksi.kode_tr as kode, kantin.id_kantin as id_kantin,
        //     kantin.nama as nama_kantin,
        //     SUM(menu.harga) as harga_satuan,
        //     SUM(detail_transaksi.QTY) as jumlah,
        //     SUM(menu.diskon) as diskon,
        //     SUM(if(
        //         menu.diskon IS NULL OR menu.diskon = 0,
        //         menu.harga * detail_transaksi.QTY,
        //         (menu.harga * detail_transaksi.QTY) - (menu.diskon/100 * (menu.harga * detail_transaksi.QTY))
        //     )) as total, transaksi.model_pembayaran as metode,
        //     SUM(if(
        //         menu.diskon IS NULL OR menu.diskon = 0,
        //         menu.harga_pokok * detail_transaksi.QTY,
        //         (menu.harga_pokok* detail_transaksi.QTY) - (menu.diskon/100 * (menu.harga_pokok* detail_transaksi.QTY))
        //     )) as total_hargapokok, transaksi.model_pembayaran as metode"
        // )
        //     ->groupBy('kantin.id_kantin', 'kantin.nama', 'transaksi.model_pembayaran', 'transaksi.kode_tr')
        //     ->orderBy('kantin.id_kantin', 'asc')
        //     ->get()->toArray();


        $jumlahQuery = Transaksi::leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
            ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
            ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->where('transaksi.status_pengiriman', 'terima')->where('detail_transaksi.cancelled', '0');

        if ($tglMulai === $tglSelesai) {
            $jumlahQuery->whereDate('detail_transaksi.created_at', $tglMulai);
        } else {
            $jumlahQuery->whereBetween('detail_transaksi.created_at', [$tglMulai, $tglSelesai]);
        }
        $jumlah = $jumlahQuery
            ->selectRaw('SUM(detail_transaksi.QTY) as jumlah')
            ->orderBy('transaksi.kode_tr', 'asc')
            ->value('jumlah');

        $sumTotalQuery = DetailTransaksi::leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', "=", 'detail_transaksi.kode_tr')
            ->where('transaksi.status_pengiriman', 'terima')->where('cancelled', '0');
        if ($tglMulai === $tglSelesai) {
            $sumTotalQuery->whereDate('detail_transaksi.created_at', $tglMulai);
        } else {
            $sumTotalQuery->whereBetween('detail_transaksi.created_at', [$tglMulai, $tglSelesai]);
        }
        $sumTotal = $sumTotalQuery
            ->selectRaw('SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga*QTY,
                (menu.harga*QTY) - (menu.diskon/100*(menu.harga*QTY))
            )) as total')
            ->value('total');
        $sumTotalPokokQuery = DetailTransaksi::leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', "=", 'detail_transaksi.kode_tr')
            ->where('transaksi.status_pengiriman', 'terima')->where('cancelled', '0');
        if ($tglMulai === $tglSelesai) {
            $sumTotalPokokQuery->whereDate('detail_transaksi.created_at', $tglMulai);
        } else {
            $sumTotalPokokQuery->whereBetween('detail_transaksi.created_at', [$tglMulai, $tglSelesai]);
        }
        $sumTotalPokok = $sumTotalPokokQuery
            ->selectRaw('SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga_pokok*QTY,
                (menu.harga_pokok*QTY) - (menu.diskon/100*(menu.harga_pokok*QTY))
            )) as total_pokok')
            ->value('total_pokok');

        // return $data;
        $pendapatan = $sumTotal - $sumTotalPokok;
        $komisi_jti = $pendapatan * (45 / 100);
        $komisi_dwp = $pendapatan * (55 / 100);
        $tglSelesai = Carbon::parse($tglSelesai)->format('Y-m-d');
        $tglMulai = Carbon::parse($tglMulai)->format('Y-m-d');
        return view(
            'dashboard.rekapitulasi.cekRekapitulasi',
            [
                'data' => $data,
                'sumTotal' => $sumTotal,
                'sumTotalPokok' => $sumTotalPokok,
                'jumlah' => $jumlah,
                'pendapatan' => $pendapatan,
                'komisi_jti' => $komisi_jti,
                'komisi_dwp' => $komisi_dwp,
                'tglMulai' => $tglMulai,
                'tglSelesai' => $tglSelesai,
            ]
        );
    }
    public function cekdetail_rekap($id_kantin, $tglMulai, $tglSelesai)
    {
       $tglSelesai = $tglSelesai . ' 23:59:00';
        $tglMulai = $tglMulai . ' 00:00:00';
        $dataQuery = DetailTransaksi::with([
            'Menu.Kantin:id,nama_kantin',
        ])
            ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
            ->where('transaksi.status_pengiriman', 'terima')->where('detail_transaksi.cancelled', '0')->where('kantin.id_kantin',$id_kantin);

        if ($tglMulai === $tglSelesai) {
            $dataQuery->whereDate('detail_transaksi.created_at', $tglMulai);
        } else {
            $dataQuery->whereBetween('detail_transaksi.created_at', [$tglMulai, $tglSelesai]);
        }

        $data = $dataQuery->selectRaw(
            "transaksi.kode_tr as kode, kantin.id_kantin as id_kantin,
            kantin.nama as nama_kantin,
            SUM(menu.harga) as harga_satuan,
            SUM(detail_transaksi.QTY) as jumlah,
            SUM(menu.diskon) as diskon,
            SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga * detail_transaksi.QTY,
                (menu.harga * detail_transaksi.QTY) - (menu.diskon/100 * (menu.harga * detail_transaksi.QTY))
            )) as total, transaksi.model_pembayaran as metode,
            SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga_pokok * detail_transaksi.QTY,
                (menu.harga_pokok* detail_transaksi.QTY) - (menu.diskon/100 * (menu.harga_pokok* detail_transaksi.QTY))
            )) as total_hargapokok, transaksi.model_pembayaran as metode"
        )
            ->groupBy('kantin.id_kantin', 'kantin.nama', 'transaksi.model_pembayaran', 'transaksi.kode_tr')
            ->orderBy('kantin.id_kantin', 'asc')
            ->get()->toArray();  
            $jumlahQuery = Transaksi::leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
            ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
            ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->where('transaksi.status_pengiriman', 'terima')->where('detail_transaksi.cancelled', '0')->where('kantin.id_kantin',$id_kantin);

        if ($tglMulai === $tglSelesai) {
            $jumlahQuery->whereDate('detail_transaksi.created_at', $tglMulai);
        } else {
            $jumlahQuery->whereBetween('detail_transaksi.created_at', [$tglMulai, $tglSelesai]);
        }
        $jumlah = $jumlahQuery
            ->selectRaw('SUM(detail_transaksi.QTY) as jumlah')
            ->orderBy('transaksi.kode_tr', 'asc')
            ->value('jumlah');

        $sumTotalQuery = DetailTransaksi::leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', "=", 'detail_transaksi.kode_tr')
            ->where('transaksi.status_pengiriman', 'terima')->where('cancelled', '0')->where('kantin.id_kantin',$id_kantin);
        if ($tglMulai === $tglSelesai) {
            $sumTotalQuery->whereDate('detail_transaksi.created_at', $tglMulai);
        } else {
            $sumTotalQuery->whereBetween('detail_transaksi.created_at', [$tglMulai, $tglSelesai]);
        }
        $sumTotal = $sumTotalQuery
            ->selectRaw('SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga*QTY,
                (menu.harga*QTY) - (menu.diskon/100*(menu.harga*QTY))
            )) as total')
            ->value('total');
        $sumTotalPokokQuery = DetailTransaksi::leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', "=", 'detail_transaksi.kode_tr')
            ->where('transaksi.status_pengiriman', 'terima')->where('cancelled', '0')->where('kantin.id_kantin',$id_kantin);
        if ($tglMulai === $tglSelesai) {
            $sumTotalPokokQuery->whereDate('detail_transaksi.created_at', $tglMulai);
        } else {
            $sumTotalPokokQuery->whereBetween('detail_transaksi.created_at', [$tglMulai, $tglSelesai]);
        }
        $sumTotalPokok = $sumTotalPokokQuery
            ->selectRaw('SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga_pokok*QTY,
                (menu.harga_pokok*QTY) - (menu.diskon/100*(menu.harga_pokok*QTY))
            )) as total_pokok')
            ->value('total_pokok');

        // return $data;
        $pendapatan = $sumTotal - $sumTotalPokok;
        $komisi_jti = $pendapatan * (45 / 100);
        $komisi_dwp = $pendapatan * (55 / 100);
        $tglSelesai = Carbon::parse($tglSelesai)->format('Y-m-d');
        $tglMulai = Carbon::parse($tglMulai)->format('Y-m-d');
        return view(
            'dashboard.rekapitulasi.cekdetail_rekap',
            [
                'data' => $data,
                'sumTotal' => $sumTotal,
                'sumTotalPokok' => $sumTotalPokok,
                'jumlah' => $jumlah,
                'pendapatan' => $pendapatan,
                'komisi_jti' => $komisi_jti,
                'komisi_dwp' => $komisi_dwp,
                'tglMulai' => $tglMulai,
                'tglSelesai' => $tglSelesai,
            ]
        );
    }
    public function detail_rekap($id_kantin)
    {
    
        $dataQuery = DetailTransaksi::with([
            'Menu.Kantin:id,nama_kantin',
        ])
            ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
            ->where('transaksi.status_pengiriman', 'terima')->where('kantin.id_kantin',$id_kantin)->where('cancelled', '0');



        $data = $dataQuery->selectRaw(
            "transaksi.kode_tr as kode, kantin.id_kantin as id_kantin,
            kantin.nama as nama_kantin,

            SUM(menu.harga) as harga_satuan,
            SUM(detail_transaksi.QTY) as jumlah,
            SUM(menu.diskon) as diskon,
            SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga * detail_transaksi.QTY,
                (menu.harga * detail_transaksi.QTY) - (menu.diskon/100 * (menu.harga * detail_transaksi.QTY))
            )) as total, transaksi.model_pembayaran as metode,
            SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga_pokok * detail_transaksi.QTY,
                (menu.harga_pokok * detail_transaksi.QTY) - (menu.diskon/100 * (menu.harga_pokok * detail_transaksi.QTY))
            )) as total_hargapokok, transaksi.model_pembayaran as metode"

        )
            ->groupBy('kantin.id_kantin', 'kantin.nama', 'transaksi.model_pembayaran', 'transaksi.kode_tr')
            ->orderBy('kantin.id_kantin', 'asc')->whereDate('transaksi.created_at', now()->toDateString())
            ->get()->toArray();

        $jumlahQuery = Transaksi::leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
            ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
            ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')->whereDate('transaksi.created_at', now()->toDateString())
            ->where('transaksi.status_pengiriman', 'terima')->where("kantin.id_kantin",$id_kantin)->where('detail_transaksi.cancelled', '0');


        $jumlah = $jumlahQuery
            ->selectRaw('SUM(detail_transaksi.QTY) as jumlah')
            ->orderBy('transaksi.kode_tr', 'asc')
            ->value('jumlah');

        $sumTotalQuery = DetailTransaksi::leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', "=", 'detail_transaksi.kode_tr')->whereDate('transaksi.created_at', now()->toDateString())
            ->where('transaksi.status_pengiriman', 'terima')->where('kantin.id_kantin',$id_kantin)->where('cancelled', '0');
        $sumTotalPokokQuery = DetailTransaksi::leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', "=", 'detail_transaksi.kode_tr')->whereDate('transaksi.created_at', now()->toDateString())
            ->where('transaksi.status_pengiriman', 'terima')->where('kantin.id_kantin',$id_kantin)->where('cancelled', '0');;

        $sumTotal = $sumTotalQuery
            ->selectRaw('SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga*QTY,
                (menu.harga*QTY) - (menu.diskon/100*(menu.harga*QTY))
            )) as total')
            ->value('total');
        $sumTotalPokok = $sumTotalPokokQuery
            ->selectRaw('SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga_pokok*QTY,
                (menu.harga_pokok*QTY) - (menu.diskon/100*(menu.harga_pokok*QTY))
            )) as total_pokok')
            ->value('total_pokok');
        $pendapatan = $sumTotal - $sumTotalPokok;
        $komisi_jti = $pendapatan * (45 / 100);
        $komisi_dwp = $pendapatan * (55 / 100);
        return view( 'dashboard.rekapitulasi.detail_rekap',
        [
            'data' => $data,
            'sumTotal' => $sumTotal,
            'sumTotalPokok' => $sumTotalPokok,
            'jumlah' => $jumlah,
            'pendapatan' => $pendapatan,
            'komisi_jti' => $komisi_jti,
            'komisi_dwp' => $komisi_dwp,
          
        ]);
    }
    
    public function cetak($tglMulai, $tglSelesai)
    {
        $tglSelesai = $tglSelesai . ' 23:59:00';
        $tglMulai = $tglMulai . ' 00:00:00';
        $pendapatan_perkantin = [];
        $kantin = Kantin::all();

        foreach ($kantin as $key) {
            $data = DB::table('detail_transaksi')
                ->selectRaw('
        SUM(IF(
            menu.diskon IS NULL OR menu.diskon = 0,
            detail_transaksi.subtotal_hargapokok,
            detail_transaksi.subtotal_hargapokok - (menu.diskon / 100 * detail_transaksi.subtotal_hargapokok)
        )) AS harga_pokok,
        SUM(IF(
            menu.diskon IS NULL OR menu.diskon = 0,
            detail_transaksi.subtotal_bayar,
            detail_transaksi.subtotal_bayar - (menu.diskon / 100 * detail_transaksi.subtotal_bayar)
        )) AS harga_jual,
        menu.id_kantin,kantin.nama as nama_kantin,kantin.id_kantin
    ')
                ->join('transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
                ->join('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                ->join('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
                ->where('transaksi.status_pengiriman', '=', 'terima')
                ->where('cancelled', '0')
                ->whereBetween('transaksi.tanggal', [$tglMulai, $tglSelesai])
                ->groupBy('menu.id_kantin')->orderBy('kantin.id_kantin', 'asc')
                ->get();
        }


        $jumlahQuery = Transaksi::leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
            ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
            ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->where('transaksi.status_pengiriman', 'terima')->where('detail_transaksi.cancelled', '0');

        if ($tglMulai === $tglSelesai) {
            $jumlahQuery->whereDate('detail_transaksi.created_at', $tglMulai);
        } else {
            $jumlahQuery->whereBetween('detail_transaksi.created_at', [$tglMulai, $tglSelesai]);
        }
        $jumlah = $jumlahQuery
            ->selectRaw('SUM(detail_transaksi.QTY) as jumlah')
            ->orderBy('transaksi.kode_tr', 'asc')
            ->value('jumlah');

        $sumTotalQuery = DetailTransaksi::leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', "=", 'detail_transaksi.kode_tr')
            ->where('transaksi.status_pengiriman', 'terima')->where('cancelled', '0');
        if ($tglMulai === $tglSelesai) {
            $sumTotalQuery->whereDate('detail_transaksi.created_at', $tglMulai);
        } else {
            $sumTotalQuery->whereBetween('detail_transaksi.created_at', [$tglMulai, $tglSelesai]);
        }
        $sumTotal = $sumTotalQuery
            ->selectRaw('SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga*QTY,
                (menu.harga*QTY) - (menu.diskon/100*(menu.harga*QTY))
            )) as total')
            ->value('total');
        $sumTotalPokokQuery = DetailTransaksi::leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', "=", 'detail_transaksi.kode_tr')
            ->where('transaksi.status_pengiriman', 'terima')->where('cancelled', '0');
        if ($tglMulai === $tglSelesai) {
            $sumTotalPokokQuery->whereDate('detail_transaksi.created_at', $tglMulai);
        } else {
            $sumTotalPokokQuery->whereBetween('detail_transaksi.created_at', [$tglMulai, $tglSelesai]);
        }
        $sumTotalPokok = $sumTotalPokokQuery
            ->selectRaw('SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga_pokok*QTY,
                (menu.harga_pokok*QTY) - (menu.diskon/100*(menu.harga_pokok*QTY))
            )) as total_pokok')
            ->value('total_pokok');

        // return $data;
        $pendapatan = $sumTotal - $sumTotalPokok;
        $komisi_jti = $pendapatan * (45 / 100);
        $komisi_dwp = $pendapatan * (55 / 100);
        $tglSelesai = Carbon::parse($tglSelesai)->format('Y-m-d');
        $tglMulai = Carbon::parse($tglMulai)->format('Y-m-d');
        return view(
            'dashboard.rekapitulasi.cetakk',
            [
                'data' => $data,
                'sumTotal' => $sumTotal,
                'sumTotalPokok' => $sumTotalPokok,
                'jumlah' => $jumlah,
                'pendapatan' => $pendapatan,
                'komisi_jti' => $komisi_jti,
                'komisi_dwp' => $komisi_dwp,
                'tglMulai' => $tglMulai,
                'tglSelesai' => $tglSelesai,
            ]
        );
    }
    public function cetakSemua()
    {
        $pendapatan_perkantin = [];
        $kantin = Kantin::all();

        foreach ($kantin as $key) {
            $data = DB::table('detail_transaksi')
                ->selectRaw('
        SUM(IF(
            menu.diskon IS NULL OR menu.diskon = 0,
            detail_transaksi.subtotal_hargapokok,
            detail_transaksi.subtotal_hargapokok - (menu.diskon / 100 * detail_transaksi.subtotal_hargapokok)
        )) AS harga_pokok,
        SUM(IF(
            menu.diskon IS NULL OR menu.diskon = 0,
            detail_transaksi.subtotal_bayar,
            detail_transaksi.subtotal_bayar - (menu.diskon / 100 * detail_transaksi.subtotal_bayar)
        )) AS harga_jual,
        menu.id_kantin,kantin.nama as nama_kantin
    ')
                ->join('transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
                ->join('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                ->join('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
                ->where('transaksi.status_pengiriman', '=', 'terima')
                ->where('cancelled', '0')
                ->whereDate('transaksi.tanggal', '=', now()->toDateString())
                ->groupBy('menu.id_kantin')->orderBy('kantin.id_kantin', 'asc')
                ->get();
        }
        // $dataQuery = DetailTransaksi::with([
        //     'Menu.Kantin:id,nama_kantin',
        // ])
        //     ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
        //     ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
        //     ->leftJoin('transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
        //     ->where('transaksi.status_pengiriman', 'terima');



        // $data = $dataQuery->selectRaw(
        //     "transaksi.kode_tr as kode, kantin.id_kantin as id_kantin,
        //     kantin.nama as nama_kantin,

        //     SUM(menu.harga) as harga_satuan,
        //     SUM(detail_transaksi.QTY) as jumlah,
        //     SUM(menu.diskon) as diskon,
        //     SUM(if(
        //         menu.diskon IS NULL OR menu.diskon = 0,
        //         menu.harga * detail_transaksi.QTY,
        //         (menu.harga * detail_transaksi.QTY) - (menu.diskon/100 * (menu.harga * detail_transaksi.QTY))
        //     )) as total, transaksi.model_pembayaran as metode,
        //     SUM(if(
        //         menu.diskon IS NULL OR menu.diskon = 0,
        //         menu.harga_pokok * detail_transaksi.QTY,
        //         (menu.harga_pokok * detail_transaksi.QTY) - (menu.diskon/100 * (menu.harga_pokok * detail_transaksi.QTY))
        //     )) as total_hargapokok, transaksi.model_pembayaran as metode"

        // )
        //     ->groupBy('kantin.id_kantin', 'kantin.nama', 'transaksi.model_pembayaran', 'transaksi.kode_tr')
        //     ->orderBy('kantin.id_kantin', 'asc')->whereDate('transaksi.created_at', now()->toDateString())
        //     ->get();

        $jumlahQuery = Transaksi::leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
            ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
            ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')->whereDate('transaksi.created_at', now()->toDateString())
            ->where('transaksi.status_pengiriman', 'terima')->where('detail_transaksi.cancelled', '0');


        $jumlah = $jumlahQuery
            ->selectRaw('SUM(detail_transaksi.QTY) as jumlah')
            ->orderBy('transaksi.kode_tr', 'asc')
            ->value('jumlah');

        $sumTotalQuery = DetailTransaksi::leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', "=", 'detail_transaksi.kode_tr')->whereDate('transaksi.created_at', now()->toDateString())
            ->where('transaksi.status_pengiriman', 'terima')->where('cancelled', '0');
        $sumTotalPokokQuery = DetailTransaksi::leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', "=", 'detail_transaksi.kode_tr')->whereDate('transaksi.created_at', now()->toDateString())
            ->where('transaksi.status_pengiriman', 'terima')->where('cancelled', '0');

        $sumTotal = $sumTotalQuery
            ->selectRaw('SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga*QTY,
                (menu.harga*QTY) - (menu.diskon/100*(menu.harga*QTY))
            )) as total')
            ->value('total');
        $sumTotalPokok = $sumTotalPokokQuery
            ->selectRaw('SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga_pokok*QTY,
                (menu.harga_pokok*QTY) - (menu.diskon/100*(menu.harga_pokok*QTY))
            )) as total_pokok')
            ->value('total_pokok');
        $pendapatan = $sumTotal - $sumTotalPokok;
        $komisi_jti = $pendapatan * (45 / 100);
        $komisi_dwp = $pendapatan * (55 / 100);

        return view(
            'dashboard.rekapitulasi.cetaksemua',
            [
                'data' => $data,
                'sumTotal' => $sumTotal,
                'jumlah' => $jumlah,
                'pendapatan' => $pendapatan,
                'komisi_dwp' => $komisi_dwp,
                'komisi_jti' => $komisi_jti,
                'sumTotalPokok' => $sumTotalPokok,

            ]
        );
    }

    public function cetakcekdetail_rekap($id_kantin, $tglMulai, $tglSelesai)
    {
       $tglSelesai = $tglSelesai . ' 23:59:00';
        $tglMulai = $tglMulai . ' 00:00:00';
        $dataQuery = DetailTransaksi::with([
            'Menu.Kantin:id,nama_kantin',
        ])
            ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
            ->where('transaksi.status_pengiriman', 'terima')->where('cancelled', '0')->where('kantin.id_kantin',$id_kantin);

        if ($tglMulai === $tglSelesai) {
            $dataQuery->whereDate('detail_transaksi.created_at', $tglMulai);
        } else {
            $dataQuery->whereBetween('detail_transaksi.created_at', [$tglMulai, $tglSelesai]);
        }

        $data = $dataQuery->selectRaw(
            "transaksi.kode_tr as kode, kantin.id_kantin as id_kantin,
            kantin.nama as nama_kantin,
            SUM(menu.harga) as harga_satuan,
            SUM(detail_transaksi.QTY) as jumlah,
            SUM(menu.diskon) as diskon,
            SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga * detail_transaksi.QTY,
                (menu.harga * detail_transaksi.QTY) - (menu.diskon/100 * (menu.harga * detail_transaksi.QTY))
            )) as total, transaksi.model_pembayaran as metode,
            SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga_pokok * detail_transaksi.QTY,
                (menu.harga_pokok* detail_transaksi.QTY) - (menu.diskon/100 * (menu.harga_pokok* detail_transaksi.QTY))
            )) as total_hargapokok, transaksi.model_pembayaran as metode"
        )
            ->groupBy('kantin.id_kantin', 'kantin.nama', 'transaksi.model_pembayaran', 'transaksi.kode_tr')
            ->orderBy('kantin.id_kantin', 'asc')
            ->get()->toArray();  
            $jumlahQuery = Transaksi::leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
            ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
            ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->where('transaksi.status_pengiriman', 'terima')->where('detail_transaksi.cancelled', '0')->where('kantin.id_kantin',$id_kantin);

        if ($tglMulai === $tglSelesai) {
            $jumlahQuery->whereDate('detail_transaksi.created_at', $tglMulai);
        } else {
            $jumlahQuery->whereBetween('detail_transaksi.created_at', [$tglMulai, $tglSelesai]);
        }
        $jumlah = $jumlahQuery
            ->selectRaw('SUM(detail_transaksi.QTY) as jumlah')
            ->orderBy('transaksi.kode_tr', 'asc')
            ->value('jumlah');

        $sumTotalQuery = DetailTransaksi::leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', "=", 'detail_transaksi.kode_tr')
            ->where('transaksi.status_pengiriman', 'terima')->where('cancelled', '0')->where('kantin.id_kantin',$id_kantin);
        if ($tglMulai === $tglSelesai) {
            $sumTotalQuery->whereDate('detail_transaksi.created_at', $tglMulai);
        } else {
            $sumTotalQuery->whereBetween('detail_transaksi.created_at', [$tglMulai, $tglSelesai]);
        }
        $sumTotal = $sumTotalQuery
            ->selectRaw('SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga*QTY,
                (menu.harga*QTY) - (menu.diskon/100*(menu.harga*QTY))
            )) as total')
            ->value('total');
        $sumTotalPokokQuery = DetailTransaksi::leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', "=", 'detail_transaksi.kode_tr')
            ->where('transaksi.status_pengiriman', 'terima')->where('cancelled', '0')->where('kantin.id_kantin',$id_kantin);
        if ($tglMulai === $tglSelesai) {
            $sumTotalPokokQuery->whereDate('detail_transaksi.created_at', $tglMulai);
        } else {
            $sumTotalPokokQuery->whereBetween('detail_transaksi.created_at', [$tglMulai, $tglSelesai]);
        }
        $sumTotalPokok = $sumTotalPokokQuery
            ->selectRaw('SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga_pokok*QTY,
                (menu.harga_pokok*QTY) - (menu.diskon/100*(menu.harga_pokok*QTY))
            )) as total_pokok')
            ->value('total_pokok');

        // return $data;
        $pendapatan = $sumTotal - $sumTotalPokok;
        $komisi_jti = $pendapatan * (45 / 100);
        $komisi_dwp = $pendapatan * (55 / 100);
        $tglSelesai = Carbon::parse($tglSelesai)->format('Y-m-d');
        $tglMulai = Carbon::parse($tglMulai)->format('Y-m-d');
        return view(
            'dashboard.rekapitulasi.cetak',
            [
                'data' => $data,
                'sumTotal' => $sumTotal,
                'sumTotalPokok' => $sumTotalPokok,
                'jumlah' => $jumlah,
                'pendapatan' => $pendapatan,
                'komisi_jti' => $komisi_jti,
                'komisi_dwp' => $komisi_dwp,
                'tglMulai' => $tglMulai,
                'tglSelesai' => $tglSelesai,
            ]
        );
    }
    public function cetakdetail_rekap($id_kantin) {
         $dataQuery = DetailTransaksi::with([
            'Menu.Kantin:id,nama_kantin',
        ])
            ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
            ->where('transaksi.status_pengiriman', 'terima')->where('cancelled', '0')->where('kantin.id_kantin',$id_kantin);



        $data = $dataQuery->selectRaw(
            "transaksi.kode_tr as kode, kantin.id_kantin as id_kantin,
            kantin.nama as nama_kantin,

            SUM(menu.harga) as harga_satuan,
            SUM(detail_transaksi.QTY) as jumlah,
            SUM(menu.diskon) as diskon,
            SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga * detail_transaksi.QTY,
                (menu.harga * detail_transaksi.QTY) - (menu.diskon/100 * (menu.harga * detail_transaksi.QTY))
            )) as total, transaksi.model_pembayaran as metode,
            SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga_pokok * detail_transaksi.QTY,
                (menu.harga_pokok * detail_transaksi.QTY) - (menu.diskon/100 * (menu.harga_pokok * detail_transaksi.QTY))
            )) as total_hargapokok, transaksi.model_pembayaran as metode"

        )
            ->groupBy('kantin.id_kantin', 'kantin.nama', 'transaksi.model_pembayaran', 'transaksi.kode_tr')
            ->orderBy('kantin.id_kantin', 'asc')->whereDate('transaksi.created_at', now()->toDateString())
            ->get()->toArray();

        $jumlahQuery = Transaksi::leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
            ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
            ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')->whereDate('transaksi.created_at', now()->toDateString())
            ->where('transaksi.status_pengiriman', 'terima')->where('detail_transaksi.cancelled', '0')->where('kantin.id_kantin',$id_kantin);


        $jumlah = $jumlahQuery
            ->selectRaw('SUM(detail_transaksi.QTY) as jumlah')
            ->orderBy('transaksi.kode_tr', 'asc')
            ->value('jumlah');

        $sumTotalQuery = DetailTransaksi::leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', "=", 'detail_transaksi.kode_tr')->whereDate('transaksi.created_at', now()->toDateString())
            ->where('transaksi.status_pengiriman', 'terima')->where('cancelled', '0')->where('kantin.id_kantin',$id_kantin);
        $sumTotalPokokQuery = DetailTransaksi::leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->leftJoin('transaksi', 'transaksi.kode_tr', "=", 'detail_transaksi.kode_tr')->whereDate('transaksi.created_at', now()->toDateString())
            ->where('transaksi.status_pengiriman', 'terima')->where('cancelled', '0')->where('kantin.id_kantin',$id_kantin);

        $sumTotal = $sumTotalQuery
            ->selectRaw('SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga*QTY,
                (menu.harga*QTY) - (menu.diskon/100*(menu.harga*QTY))
            )) as total')
            ->value('total');
        $sumTotalPokok = $sumTotalPokokQuery
            ->selectRaw('SUM(if(
                menu.diskon IS NULL OR menu.diskon = 0,
                menu.harga_pokok*QTY,
                (menu.harga_pokok*QTY) - (menu.diskon/100*(menu.harga_pokok*QTY))
            )) as total_pokok')
            ->value('total_pokok');
        $pendapatan = $sumTotal - $sumTotalPokok;
        $komisi_jti = $pendapatan * (45 / 100);
        $komisi_dwp = $pendapatan * (55 / 100);
        return view('dashboard.rekapitulasi.cetak_rekapperkantin', compact(['data', 'jumlah', 'sumTotal', 'sumTotalPokok', 'pendapatan', 'komisi_jti', 'komisi_dwp']));
    }
    public function excel(Request $request)
    {
        $data = $request->input('data');
        $dataAsArray = json_decode($data);
        return FacadesExcel::download(new RekapitulasiExport($dataAsArray, $request->input('sum_total_pokok'), $request->input('pendapatan')), "rekapitulasi." . $request->input('type'));
    }
}
