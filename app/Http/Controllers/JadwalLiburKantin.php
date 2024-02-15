<?php

namespace App\Http\Controllers;

use App\Http\Middleware\AdminDLLMiddleware;
use App\Http\Middleware\DwpMiddleware;
use App\Models\JadwalLiburKantin as ModelsJadwalLiburKantin;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class JadwalLiburKantin extends Controller
{
    function __construct()
    {
        $this->middleware([AdminDLLMiddleware::class]);
    }
    public function index()
    {
        $jadwal = ModelsJadwalLiburKantin::all();

        return view('dashboard.jadwal.index', compact('jadwal'));
    }
    public function tambahdata(Request $request)
    {

        $validator = Validator::make($request->all(), [

            'keterangan' => 'required',
            'tgl_awal' => 'required|date',
            'tgl_akhir' => 'required|date',





        ]);

        if ($validator->fails()) {
            $messages = $validator->errors()->all();

            Alert::error($messages[0])->flash();
            return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {

            $tanggal_awal = Carbon::parse($request->tgl_awal)->format('Y-m-d');
            $tanggal_akhir = Carbon::parse($request->tgl_akhir)->format('Y-m-d');
            $data = [
                "keterangan" => $request->keterangan,
                "tanggal_awal" => $tanggal_awal,
                "tanggal_akhir" => $tanggal_akhir

            ];
            ModelsJadwalLiburKantin::create($data);
            DB::commit();
            Alert::success('Success', 'Berhasil Tambah Data');
            return back();
        } catch (\Throwable $th) {
            DB::rollback();
            //  "Transaksi gagal: " . $th->getMessage();
            Alert::error('Error',  $th->getMessage());
            return back();
        }
    }
//     public function tess() {
//         $tanggalSekarangg=Carbon::now();
//         $now = Carbon::now();
//         $threePM = $now->copy()->setHour(15)->setMinute(0)->setSecond(0);
//         // $formatTanggal = $tanggalSekarang->format('Y-m-d');
//         $tanggalSekarang = Carbon::now()->toDateString();

//         $dataJadwal = ModelsJadwalLiburKantin::where(function ($query) use ($tanggalSekarang) {
//             $query->whereDate('tanggal_awal', '>=', $tanggalSekarang)
//                 ->orWhereDate('tanggal_akhir', '<=', $tanggalSekarang);
//         })
//         ->first();
// // dd($dataJadwal);
//         if (($dataJadwal)||($dataJadwal!= null)) {
           


//             dump("maaf sekrang libur"." ".$dataJadwal["keterangan"].",");
            
//         }elseif ($tanggalSekarangg->isWeekend()) {
//             dd("sekarang hari libur");
//         }elseif ($now->isAfter($threePM)) {
//                 dd("ppp");
//                 // return response()->json([
//                 //     'data' => 'Batas Pelayanan Transaksi adalah Jam 7 pagi hingga Jam 3 sore',
//                 //     'message' => 'not success fetch data',
//                 //     'code' => 400
//                 // ], 400);
//             } else {
//                 // return response()->json([
//                 //     'data' => 'Di Jam Operasional',
//                 //     'message' => 'success fetch data',
//                 //     'code' => 200
//                 // ], 200);
//                 dd("dsdsds");
//             }
        


//     }


    // function ubahFormatTanggal($tanggal) {
    //     $carbonDate = Carbon::createFromFormat('l, d F Y', $tanggal);
    //     return $carbonDate->format('l, d F Y');
    // }

    // public function tess()
    // {
    //     $apiUrl = 'https://myopentrip.com/api/public-holiday';

    //     //     // Menggunakan HTTP Client Laravel untuk mengambil data
    //     $response = Http::get($apiUrl);

    //     //     // Menampilkan data
    //     $jadwal = $response->json();

    //     // Sekarang $tanggalCarbon adalah objek Carbon
   
    //     $aa = [];
    //     foreach ($jadwal as $key) {
    //         $aa[] = $this->ubahFormatTanggal($key['date']);
    //     }

    //     dump($aa);
    //     //         // Pengecekan apakah elemen "date" ada di dalam array $key
    //     //         if (isset($key["date"])) {
    //     //             $tanggal = $key["date"];

    //     //             // Pemisahan elemen-elemen tanggal
    //     //             $parts = explode(', ', $tanggal);
    //     //             $day = $parts[1];
    //     //             $monthName = $parts[2];
    //     //             $year = $parts[3];

    //     //             // Ubah nama bulan ke angka menggunakan array asosiatif
    //     //             $monthNumber = array_flip([
    //     //                 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    //     //                 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    //     //             ])[$monthName] + 1;

    //     //             // Buat objek Carbon
    //     //             $carbonDate = Carbon::create($year, $monthNumber, $day);

    //     //             // Tampilkan tanggal dalam format yang diinginkan
    //     //             echo $carbonDate->format('Y-m-d') . PHP_EOL;
    // }
   
    public function hapusjadwal($id)
    {

        $jadwal = ModelsJadwalLiburKantin::find($id);
        if (!$jadwal) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }
        $jadwal->delete();
        return response()->json(['message' => 'Data berhasil dihapus'], 200);
    }
    public function editdata(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'keterangan' => 'required',
            'tgl_awal' => 'required|date',
            'tgl_akhir' => 'required|date',





        ]);

        if ($validator->fails()) {
            $messages = $validator->errors()->all();

            Alert::error($messages[0])->flash();
            return back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {

            $tanggal_awal = Carbon::parse($request->tgl_awal)->format('Y-m-d');
            $tanggal_akhir = Carbon::parse($request->tgl_akhir)->format('Y-m-d');
            $data = [
                "keterangan" => $request->keterangan,
                "tanggal_awal" => $tanggal_awal,
                "tanggal_akhir" => $tanggal_akhir

            ];
            $id = $request->id_jadwal;
            ModelsJadwalLiburKantin::where('id_jadwal', $id)->update($data);;
            DB::commit();
            Alert::success('Success', 'Berhasil ubah Data');
            return back();
        } catch (\Throwable $th) {
            DB::rollback();
            //  "Transaksi gagal: " . $th->getMessage();
            Alert::error('Error',  $th->getMessage());
            return back();
        }
    }
}
