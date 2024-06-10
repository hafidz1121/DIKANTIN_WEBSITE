<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\DetailTransaksi;
use App\Models\Kantin;
use App\Models\Menu;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ApiDikantinOld extends Controller
{
    public function api_riwayat(Request $request)
    {
        if ($request->has('id_kantin')) {
            $id_kantin = $request->input('id_kantin');

            $data = Transaksi::leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
                ->leftJoin('user', 'user.id_user', '=', 'transaksi.id_kasir')
                ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
                ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
                ->where('kantin.id_kantin', '=', $id_kantin)
                ->where('status_pengiriman', 'terima')
                ->where('detail_transaksi.cancelled', '0')
                ->orderBy('transaksi.created_at', 'desc')
                ->select(
                    'menu.foto as foto',
                    'detail_transaksi.kode_tr AS id_detail,',
                    'detail_transaksi.cancelled',
                    'transaksi.created_at as tanggal',
                    'transaksi.kode_tr',
                    'customer.nama as pembeli',
                    'customer.no_telepon as no_telepon_pembeli',
                    'user.username AS kasir',
                    'model_pembayaran',
                    'no_meja',
                    'kantin.nama as kantin',
                    'menu.nama as pesanan',
                    'menu.harga as harga_satuan',
                    'detail_transaksi.QTY as jumlah',
                    'menu.diskon as diskon',
                    'status_pesanan as status'
                )
                ->get();

            return response()->json($data);
        } else {
            return response()->json(['error' => 'Parameter ID kantin tidak diberikan']);
        }
    }

    public function apiByStatusAndDate(Request $request, $status)
    {
        // Cek apakah parameter ID kantin telah diberikan
        if ($request->has('id_kantin')) {
            $id_kantin = $request->input('id_kantin');

            $data = Transaksi::leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
                ->leftJoin('user', 'user.id_user', '=', 'transaksi.id_kasir')
                ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
                ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
                ->where('kantin.id_kantin', $id_kantin)
                ->where('status_pengiriman', $status)
                ->where('detail_transaksi.cancelled', '0')
                ->whereDate('transaksi.created_at', Carbon::now()->format('d'))
                ->orderBy('transaksi.created_at', 'desc')
                ->select(
                    'menu.foto as foto',
                    'detail_transaksi.kode_tr AS id_detail,',
                    'transaksi.created_at as tanggal',
                    'transaksi.kode_tr',
                    'customer.nama as pembeli',
                    'customer.no_telepon as no_telepon_pembeli',
                    'user.username AS kasir',
                    'model_pembayaran',
                    'no_meja',
                    'kantin.nama as kantin',
                    'menu.nama as pesanan',
                    'menu.harga as harga_satuan',
                    'detail_transaksi.QTY as jumlah',
                    'menu.diskon as diskon',
                    'status_pesanan as status'
                )
                ->get();

            return response()->json($data);
        } else {
            return response()->json(['error' => 'Parameter ID kantin tidak diberikan']);
        }
    }

    // Contoh penggunaan
    public function apisucces_date(Request $request)
    {
        if ($request->has('id_kantin')) {
            $id_kantin = $request->input('id_kantin');

            $data = Transaksi::leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
                ->leftJoin('user', 'user.id_user', '=', 'transaksi.id_kasir')
                ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
                ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
                ->where('kantin.id_kantin', $id_kantin)
                ->where('status_pengiriman', 'terima')
                ->where('detail_transaksi.cancelled', '0')
                ->whereDate('transaksi.created_at', Carbon::now()->format('Y-m-d'))
                ->orderBy('transaksi.created_at', 'desc')
                ->count();

            return $this->sendMassage((string) $data, 200, true);
        } else {
            return response()->json(['error' => 'Parameter ID kantin tidak diberikan']);
        }
    }

    public function apiproses_date(Request $request)
    {
        if ($request->has('id_kantin')) {
            $id_kantin = $request->input('id_kantin');

            $data = Transaksi::leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
                ->leftJoin('user', 'user.id_user', '=', 'transaksi.id_kasir')
                ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
                ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
                ->where('kantin.id_kantin', $id_kantin)
                ->where('status_pengiriman', 'proses')
                ->whereDate('transaksi.created_at', Carbon::now()->format('Y-m-d'))
                ->orderBy('transaksi.created_at', 'desc')
                ->count();

            return $this->sendMassage((string) $data, 200, true);
        } else {
            return response()->json(['error' => 'Parameter ID kantin tidak diberikan']);
        }
    }

    public function menuTerlaris(Request $request)
    {
        if ($request->has('id_kantin')) {
            $id_kantin = $request->input('id_kantin');

            $month = Carbon::now()->format('m');
            $year = Carbon::now()->format('Y');

            $data = DetailTransaksi::leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
                ->where('menu.id_kantin', '=', $id_kantin)
                ->whereMonth('detail_transaksi.created_at', $month)
                ->whereYear('detail_transaksi.created_at', $year)
                ->select('menu.nama as pesanan')
                ->orderByRaw('SUM(detail_transaksi.QTY) DESC')
                ->groupBy('menu.id_menu')
                ->take(5)
                ->get();

            return response()->json($data);
        } else {
            return response()->json(['error' => 'Parameter ID kantin tidak diberikan']);
        }
    }

    public function Statistik(Request $request)
    {
        if ($request->has('id_kantin')) {
            $id_kantin = $request->input('id_kantin');

            $data = DetailTransaksi::leftJoin('transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
                ->leftJoin('menu', 'detail_transaksi.kode_menu', '=', 'menu.id_menu')
                ->leftJoin('kantin', 'menu.id_kantin', '=', 'kantin.id_kantin')
                ->where('kantin.id_kantin', $id_kantin)
                ->where('transaksi.status_pengiriman', 'terima')
                ->where('cancelled', '0')
                ->whereMonth('transaksi.created_at', Carbon::now()->format('m'))
                ->whereYear('transaksi.created_at', Carbon::now()->format('Y'))
                ->selectRaw('SUM(detail_transaksi.QTY) as jumlah, DAY(transaksi.created_at) as tanggal')
                ->groupByRaw('DAY(transaksi.created_at)')
                ->get();

            return response()->json($data);
        } else {
            return response()->json(['error' => 'Parameter ID kantin tidak diberikan']);
        }
    }

    public function rentangPendapatan(Request $request)
    {
        $tglMulai = $request->input('tanggalMulai');
        $tglSelesai = $request->input('tanggalSelesai');
        $idKantin = $request->input('id_kantin');

        $data = Transaksi::leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
            ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
            ->leftJoin('menu', 'detail_transaksi.kode_menu', '=', 'menu.id_menu')
            ->leftJoin('kantin', 'menu.id_kantin', '=', 'kantin.id_kantin')
            ->leftJoin('user', 'user.id_user', '=', 'transaksi.id_kasir')
            ->whereBetween('transaksi.created_at', [$tglMulai, $tglSelesai])
            ->where('kantin.id_kantin', $idKantin)
            ->where('transaksi.status_pengiriman', 'terima')
            ->where('detail_transaksi.cancelled', '0')
            ->select(
                'transaksi.created_at as tanggal',
                'transaksi.kode_tr as nomer_penjualan',
                'customer.nama as pembeli',
                'user.username as kasir',
                'kantin.nama as kantin',
                'menu.nama as pesanan',
                'menu.harga as harga_satuan',
                'detail_transaksi.QTY as jumlah',
                'detail_transaksi.cancelled',
                'menu.diskon as diskon',
                'transaksi.status_pengiriman as status'
            )
            ->orderBy('transaksi.created_at', 'desc')
            ->get();

        // dd($data);

        $sumTotal = DetailTransaksi::leftJoin('transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
            ->leftJoin('menu', 'detail_transaksi.kode_menu', '=', 'menu.id_menu')
            ->where('menu.id_kantin', $idKantin)
            ->where('cancelled', '0')
            ->whereBetween('transaksi.created_at', [$tglMulai, $tglSelesai])
            ->selectRaw('SUM(IF(
            menu.diskon IS NULL OR menu.diskon = 0,
            menu.harga * detail_transaksi.QTY,
            (menu.harga * detail_transaksi.QTY) - (menu.diskon / 100 * (menu.harga * detail_transaksi.QTY))
        )) as total')
            ->value('total');

        $totalPenjualan = 0;
        foreach ($data as $item) {
            $totalPenjualan += ($item->harga_satuan * $item->jumlah) - $item->diskon;
        }

        return response()->json([
            'data' => $data,
            'sumTotal' => $sumTotal,
            'totalPenjualan' => $totalPenjualan,
        ]);
    }

    public function updateStatusPenjualan(Request $request)
    {
        if ($request->has('id_detail')) {
            $id_detail = $request->input('id_detail');

            DetailTransaksi::where('id', '=', $id_detail)
                ->update(['status_konfirm' => 'selesai']);

            return response()->json(['success' => 'Status penjualan berhasil diubah']);
        } else {
            return response()->json(['error' => 'Parameter ID detail penjualan tidak diberikan']);
        }
    }


    public function barangAda()
    {
        $barangAda = DetailTransaksi::where('status_konfirm', 'proses')->get();
        $dataBarang = $barangAda->count();

        return response()->json($dataBarang);
    }

    public function barangHabis()
    {
        $barangHabis = Menu::where('status_stok', 'tidak ada')->get();

        return response()->json($barangHabis);
    }

    public function updateTutup(Request $request)
    {
        if ($request->has('id_kantin')) {
            $id = $request->input('id_kantin');

            Menu::where('id_kantin', '=', $id)
                ->update(['status_stok' => 'tidak ada']);

            return response()->json(['success' => 'Status menu berhasil diubah']);
        } else {
            return response()->json(['error' => 'Parameter ID menu tidak diberikan']);
        }
    }

    public function updateBuka(Request $request)
    {
        if ($request->has('id_kantin')) {
            $id = $request->input('id_kantin');

            Menu::where('id_kantin', '=', $id)
                ->update(['status_stok' => 'ada']);

            return response()->json(['success' => 'Status menu berhasil diubah']);
        } else {
            return response()->json(['error' => 'Parameter ID menu tidak diberikan']);
        }
    }

    public function updateHabis(Request $request)
    {
        if ($request->has('id_menu')) {
            $id = $request->input('id_menu');

            Menu::where('id_menu', '=', $id)
                ->update(['status_stok' => 'tidak ada']);

            return response()->json(['success' => 'Status menu berhasil diubah']);
        } else {
            return response()->json(['error' => 'Parameter ID menu tidak diberikan']);
        }
    }

    public function updateAda(Request $request)
    {
        if ($request->has('id_menu')) {
            $id = $request->input('id_menu');

            Menu::where('id_menu', '=', $id)
                ->update(['status_stok' => 'ada']);

            return response()->json(['success' => 'Status menu berhasil diubah']);
        } else {
            return response()->json(['error' => 'Parameter ID menu tidak diberikan']);
        }
    }

    public function ubahHarga()
    {
        $barangSelesai = DetailTransaksi::where('status_konfirm', 'selesai')->get();
        $dataBarang = $barangSelesai->count();

        return response()->json($dataBarang);
    }

    public function orderSelesai()
    {
        $orderSelesai = DetailTransaksi::where('status_konfirm', 'selesai')->get();
        $orderCount = $orderSelesai->count();

        return response()->json($orderCount);
    }

    public function menuAda()
    {
        $menuAda = Menu::where('status_stok', 'ada')->get();
        $dataBarang = $menuAda->count();

        return response()->json($dataBarang);
    }

    public function showByIdCustomer(Request $req)
    {

        $id_customer = $req->id_customer;

        if ($id_customer) {
            $customer = Customer::where('id_customer', $id_customer)->first();
            return [
                'success' => true,
                'data' => $customer
            ];
        } else {
            return ['success' => false];
        }
    }

    public function dashboardPenjualan(Request $request)
    {
        $token = $request->bearerToken();
        $kantin = User::where('token', $token)->first();

        $dataRiwayat = Transaksi::select(
            'transaksi.kode_tr',
            DB::raw('DATE(detail_transaksi.created_at) as tanggal_transaksi'),
            'menu.nama',
            'menu.harga_pokok as harga',
            'detail_transaksi.QTY',
            'detail_transaksi.subtotal_hargapokok',
            'detail_transaksi.cancelled',
            'transaksi.status_pengiriman',
            'customer.nama AS customer_name',
            'customer.no_telepon',
            'user.username',
            'transaksi.model_pembayaran'
        )->leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
            ->leftJoin('user', 'user.id_user', '=', 'transaksi.id_kasir')
            ->leftJoin('detail_transaksi', 'transaksi.Kode_tr', '=', 'detail_transaksi.kode_tr')
            ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->where('kantin.id_kantin', $kantin->id_kantin)
            ->where('transaksi.status_pengiriman', 'terima')
            ->where('detail_transaksi.cancelled', '0')
            ->whereMonth('transaksi.created_at', Carbon::now()->format('m'))
            ->orderBy('transaksi.created_at', 'desc')->get();

        $kantinData = Kantin::find($kantin->id_kantin);
        $totalBulan = 0;

        foreach ($dataRiwayat as $key => $value) {
            # code...

            $totalBulan += $value->subtotal_hargapokok;
        }

        return $this->sendMassage([
            "penjualanBulanIni" => (int) $totalBulan,
            'penjualanHariIni' => (int) $kantinData->total_saldo
        ], 200, true);
    }

    public function countTransaction(Request $request)
    {
        $token = $request->bearerToken();
        $kantin = User::where('token', $token)->first();

        $proces = Transaksi::leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
            ->leftJoin('user', 'user.id_user', '=', 'transaksi.id_kasir')
            ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
            ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->where('kantin.id_kantin', $kantin->id_kantin)
            ->where('status_pengiriman', 'proses')
            ->whereDate('transaksi.created_at', Carbon::now()->format('Y-m-d'))
            ->orderBy('transaksi.created_at', 'desc')
            ->count();

        $terima = Transaksi::leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
            ->leftJoin('user', 'user.id_user', '=', 'transaksi.id_kasir')
            ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
            ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->where('kantin.id_kantin', $kantin->id_kantin)
            ->where('status_pengiriman', 'terima')
            ->where('detail_transaksi.cancelled', '0')
            ->whereDate('transaksi.created_at', Carbon::now()->format('Y-m-d'))
            ->orderBy('transaksi.created_at', 'desc')
            ->count();

        $statusKantin = Kantin::select('id_kantin', 'status')->where('kantin.id_kantin', $kantin->id_kantin)->first();

        return $this->sendMassage([
            "selesai" => $terima,
            'dilayani' => $proces,
            "statusKantin" => $statusKantin->status
        ], 200, true);
    }

    public function riwayatKantin(Request $request)
    {
        $token = $request->bearerToken();
        if (!isset($token)) {
            return $this->sendMassage("Unauthenticated", 401, false);
        }

        $user = User::where('token', $token)->first();
        if (isset($user)) {
            $idkatin = $user->id_kantin;
            $searchFrom = $request->get('searchFrom');
            $searchTo = $request->get('searchTo');

            $dataRiwayat = Transaksi::select(
                'transaksi.kode_tr',
                DB::raw('DATE_FORMAT(detail_transaksi.created_at, "%Y-%m-%d %H:%i:%s") as tanggal_transaksi'),
                'menu.nama',
                'menu.harga_pokok as harga',
                'detail_transaksi.QTY',
                'detail_transaksi.subtotal_hargapokok',
                'detail_transaksi.cancelled',
                'transaksi.status_pengiriman',
                'customer.nama AS customer_name',
                'customer.no_telepon',
                'user.username',
                'transaksi.model_pembayaran'
            )->leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
                ->leftJoin('user', 'user.id_user', '=', 'transaksi.id_kasir')
                ->leftJoin('detail_transaksi', 'transaksi.Kode_tr', '=', 'detail_transaksi.kode_tr')
                ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
                ->where('kantin.id_kantin', $idkatin)
                ->where('transaksi.status_pengiriman', 'terima')
                ->where('detail_transaksi.cancelled', '0')
                ->orderBy('transaksi.created_at', 'desc');

            if ($searchFrom && $searchTo) {
                if ($searchFrom == $searchTo) {
                    $dataRiwayat->whereDate('transaksi.created_at', $searchFrom);
                } else {
                    $dataRiwayat->whereBetween('transaksi.created_at', [$searchFrom, $searchTo]);
                }
            }

            $dataRiwayat = $dataRiwayat->get();

            $dataTotal = 0;

            foreach ($dataRiwayat as $riwayat) {
                $dataTotal += $riwayat->subtotal_hargapokok;
            }

            return $this->sendMassage(["dataRiwayat" => $dataRiwayat, "dataTotal" => $dataTotal], 200, true);
        }

        return $this->sendMassage("Tidak menemukan User", 400, false);
    }

    public function rekapPendapatanHarian(Request $request)
    {
        $token = $request->bearerToken();
        if (!isset($token)) {
            return $this->sendMassage("Unauthenticated", 401, false);
        }

        $user = User::where('token', $token)->first();
        if (isset($user)) {
            $idkatin = $user->id_kantin;
            $searchFrom = $request->get('searchFrom');
            $searchTo = $request->get('searchTo');

            $dataRPH = Transaksi::select(
                DB::raw('DATE(detail_transaksi.created_at) as tanggal_transaksi'),
                DB::raw('COUNT(detail_transaksi.created_at) as jumlah_transaksi'),
                DB::raw('SUM(CASE WHEN transaksi.model_pembayaran = "cash" THEN 1 ELSE 0 END) as cash'),
                DB::raw('SUM(CASE WHEN transaksi.model_pembayaran = "qris" THEN 1 ELSE 0 END) as qris'),
                DB::raw('SUM(CASE WHEN transaksi.model_pembayaran = "gopay" THEN 1 ELSE 0 END) as gopay'),
                DB::raw('SUM(CASE WHEN transaksi.model_pembayaran = "polijepay" THEN 1 ELSE 0 END) as polijepay'),
                DB::raw('SUM(CASE WHEN transaksi.model_pembayaran = "tranfer bank" THEN 1 ELSE 0 END) as transferbank'),
                DB::raw('CONVERT(SUM(detail_transaksi.subtotal_hargapokok), UNSIGNED) as total_pendapatan')
            )->leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
                ->leftJoin('user', 'user.id_user', '=', 'transaksi.id_kasir')
                ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
                ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
                ->where('kantin.id_kantin', $idkatin)
                ->where('transaksi.status_pengiriman', 'terima')
                ->where('detail_transaksi.cancelled', '0')
                ->groupBy(DB::raw('DATE(detail_transaksi.created_at)')) // Menggunakan fungsi DATE() untuk dikelompokkan per hari
                ->orderBy(DB::raw('DATE(detail_transaksi.created_at)'), 'desc');

            if ($searchFrom && $searchTo) {
                if ($searchFrom == $searchTo) {
                    $dataRPH->whereDate('detail_transaksi.created_at', $searchFrom);
                } else {
                    $dataRPH->whereBetween('detail_transaksi.created_at', [$searchFrom, $searchTo]);
                }
            }

            $dataRPH = $dataRPH->get();

            $dataTotal = 0;

            foreach ($dataRPH as $key => $RPH) {
                $dataTotal += $RPH->total_pendapatan;

                $dataRPH[$key]['total_pendapatan'] = intval($dataTotal);
            }

            return response()->json([
                'data' => $dataRPH,
                'data2' => $dataTotal,
                'code' => 200,
                'status' => true
            ], 200);
        }
        return $this->sendMassage("Tidak menemukan User", 400, false);
    }

    public function rekapHarianPerbarang(Request $request)
    {
        $token = $request->bearerToken();
        if (!isset($token)) {
            return $this->sendMassage("Unauthenticated", 401, false);
        }

        $user = User::where('token', $token)->first();
        if (isset($user)) {
            $idkatin = $user->id_kantin;
            $searchFrom = $request->get('searchFrom');
            $searchTo = $request->get('searchTo');

            $dataRHP = Transaksi::leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
                ->leftJoin('user', 'user.id_user', '=', 'transaksi.id_kasir')
                ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
                ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
                ->select(
                    'menu.id_menu',
                    'menu.nama',
                    'menu.harga_pokok as harga',
                    DB::raw('SUM(detail_transaksi.QTY) as total_qty'),
                    DB::raw('SUM(detail_transaksi.subtotal_hargapokok) as total_pendapatan')
                )
                ->where('kantin.id_kantin', $idkatin)
                ->where('transaksi.status_pengiriman', 'terima')
                ->where('detail_transaksi.cancelled', '0')
                ->groupBy('menu.id_menu', 'menu.nama', 'menu.harga')
                ->orderBy('menu.id_menu', 'DESC');

            if ($searchFrom && $searchTo) {
                if ($searchFrom == $searchTo) {
                    $dataRHP->whereDate('detail_transaksi.created_at', $searchFrom);
                } else {
                    $dataRHP->whereBetween('detail_transaksi.created_at', [$searchFrom, $searchTo]);
                }
            }

            $dataRHP = $dataRHP->get();

            $dataTotal = 0;

            foreach ($dataRHP as $key => $RHP) {

                $dataTotal += $RHP->total_pendapatan;

                $dataRHP[$key]['total_pendapatan'] = intval($dataTotal);
            }

            return response()->json([
                'data' => $dataRHP,
                'data2' => $dataTotal,
                'code' => 200,
                'status' => true
            ], 200);
        }
        return $this->sendMassage("Tidak menemukan User", 400, false);
    }

    public function sendMassage($text, $kode, $status)
    {
        return response()->json([
            'data' => $text,
            'code' => $kode,
            'status' => $status
        ], $kode);
    }
}
