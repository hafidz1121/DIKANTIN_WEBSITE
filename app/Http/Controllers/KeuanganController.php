<?php

namespace App\Http\Controllers;

use App\Exports\HistoryKantinExport;
use App\Exports\HistoryKurirExport;
use App\Models\History;
use App\Models\Kantin;
use App\Models\Kurir;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use RealRashid\SweetAlert\Facades\Alert;
use Svg\Tag\Rect;

class KeuanganController extends Controller
{
    //
    public function index()
    {

        $kantin = Kantin::with('history')->get();
        $kantinIDs = $kantin->pluck('id_kantin')->toArray();

        $sumHarga = Transaksi::leftJoin('customer', 'customer.id_customer', '=', 'transaksi.id_customer')
            ->leftJoin('user', 'user.id_user', '=', 'transaksi.id_kasir')
            ->leftJoin('detail_transaksi', 'transaksi.kode_tr', '=', 'detail_transaksi.kode_tr')
            ->leftJoin('menu', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
            ->leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
            ->whereIn('kantin.id_kantin', $kantinIDs)
            ->where('status_pengiriman', 'terima')
            ->where('detail_transaksi.cancelled', '0')
            ->whereDate('transaksi.created_at', Carbon::now()->format('Y-m-d'))
            ->groupBy('kantin.id_kantin') // Grupkan berdasarkan kantin
            ->select(
                'kantin.id_kantin',
                DB::raw('SUM(detail_transaksi.subtotal_hargapokok) as total_hargapokok'),
                DB::raw('ANY_VALUE(transaksi.created_at) as created_at')
            )
            ->orderBy('created_at', 'desc') // Menggunakan created_at yang sudah diatur dengan ANY_VALUE()
            ->get();

        // Menampilkan hasil sum
        // foreach ($kantin as $kantinData) {
        //     $kantinID = $kantinData->id_kantin;

        //     // Mencari hasil sum untuk kantin tertentu

        //     $result = $sumHarga->firstWhere('id_kantin', $kantinID);

        //     // Menampilkan hasil
        //     if ($result) {
        //         echo "Kantin ID: " . $kantinID . ", Total Hargapokok: " . $result->total_hargapokok . "<br>";
        //     } else {
        //         echo "Kantin ID: " . $kantinID . ", Total Hargapokok: 0 (tidak ada data sum)<br>";
        //     }
        // }


        $kurir = Kurir::all();
        return view('keuangan.index', ['kantin' => $kantin, 'kurir' => $kurir, 'sumHarga' => $sumHarga]);
    }

    public function historyKantin($id)
    {
        $data = History::with('kantin')->where('id_kantin', $id)->get();
        return view("keuangan.history-kantin", ['data' => $data, 'id' => $id]);
    }
    public function historyKurir($id)
    {
        $data = History::with('kurir')->where('id_kurir', $id)->get();

        return view("keuangan.history-kurir", ['data' => $data, 'id' => $id]);
    }
    public function UbahSaldoKantin(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'total_saldo' => 'required|numeric',






        ]);

        if ($validator->fails()) {
            $messages = $validator->errors()->all();

            Alert::error($messages[0])->flash();
            return back()->withErrors($validator)->withInput();
        }
        $saldo = ["total_saldo" => $request->total_saldo];
        Kantin::where('id_kantin', $request->id_kantin)->update($saldo);
        Alert::success('Success', 'Berhasil Ubah Saldo');
        return back();
    }
    public function procesHistoryKantin($id, $start, $end)
    {
        $idKantin = $id;
        $start = $start . ' 23:59:00';
        $end = $end . ' 00:00:00';

        $data = History::with('kantin')->where('id_kantin', $idKantin)->whereBetween(DB::raw('DATE(created_at)'), array($start, $end))->get();
        return view('keuangan.history-kantin-process', compact('data', 'id'));
    }

    public function procesHistoryKurir($id, $start, $end)
    {
        $idKantin = $id;
        $start = $start . ' 23:59:00';
        $end = $end . ' 00:00:00';

        $data = History::where('id_kurir', $idKantin)->with('kurir')->whereBetween(DB::raw('DATE(created_at)'), array($start, $end))->get();

        return view('keuangan.history-kurir-process', compact('data', 'id'));
    }


    public function exportHistoryKantin(Request $request)
    {
        $data = json_decode($request->input('data'));
        return Excel::download(new HistoryKantinExport($data), 'kantin.xlsx');
    }


    public function exportHistoryKurir(Request $request)
    {

        return Excel::download(new HistoryKurirExport($request->input('data')), 'kurir.' . $request->input('type'));
    }

    public function berikanDanaKantin(Request $request)
    {

        if ($request->input('total_saldo') == 0) {
            Alert::error('Peringatan', 'Saldo Tidak Mencukupi');
            return back();
        }
        try {
            //code...
            DB::beginTransaction();
            $kantin = Kantin::find($request->input('id_kantin'));
            if (isset($kantin)) {
                $dateCreated = History::create([
                    'id_kantin' => $request->input('id_kantin'),
                    'total_penarikan' => $request->input('total_saldo'),
                    'kode_penarikan' => 'TRK' . rand(10000, 99999)
                ]);
                $kantin->total_saldo = 0;
                $kantin->save();
                DB::commit();
                return view('exports.penarikan-saldo', ['kode_penarikan' => $dateCreated->kode_penarikan, 'total' => $dateCreated->total_penarikan, 'nama' => $kantin->nama]);
            }
            return back()->withErrors('Kantin tidak ditemukan');
        } catch (\Throwable $th) {
            //throw $th;
            DB::rollBack();
            return back()->withErrors($th->getMessage());
        }
    }

    public function berikanDanaKurir(Request $request)
    {
        if ($request->input('total_saldo') == 0) {
            Alert::error('Peringatan', 'Saldo Tidak Mencukupi');
            return back();
        }
        try {
            //code...
            DB::beginTransaction();
            $kantin = Kurir::find($request->input('id_kurir'));

            if (isset($kantin)) {
                $dateCreated = History::create([
                    'id_kurir' => $request->input('id_kurir'),
                    'total_penarikan' => $request->input('total_saldo'),
                    'kode_penarikan' => 'TRK' . rand(10000, 99999)
                ]);
                $kantin->total_saldo = 0; // set saldo to 0 again
                $kantin->save();
                DB::commit();
                return view('exports.penarikan-saldo', ['kode_penarikan' => $dateCreated->kode_penarikan, 'total' => $dateCreated->total_penarikan, 'nama' => $kantin->nama]);
            }
            return back()->withErrors('Kurir tidak ditemukan');
        } catch (\Throwable $th) {
            //throw $th;
            DB::rollBack();
            return back()->withErrors($th->getMessage());
        }
    }
}
