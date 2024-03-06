<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Middleware\ApiKeyMiddleware;
use App\Models\DetailTransaksi;
use App\Models\Kantin;
use App\Models\Menu;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ApiMenuController extends Controller
{
    public function __construct()
    {
        $this->middleware(ApiKeyMiddleware::class);
    }

    // Controller Product

    public function productBestToday(Request $request)
    {
        // Mendapatkan tanggal hari ini
        $today = Carbon::now()->format('Y-m-d');

        if ($request->segment(4)) {
            $topSellingMenus = DB::table('menu')
                ->select('menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'menu.diskon', DB::raw('SUM(detail_transaksi.QTY) as penjualan_hari_ini'))
                ->join('detail_transaksi', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                ->join('transaksi', 'detail_transaksi.kode_tr', '=', 'transaksi.kode_tr')
                ->whereDate('transaksi.created_at', $today)
                ->where('menu.nama', 'LIKE', $request->segment(4) . '%')
                ->where('menu.status_stok', "ada")
                // ->where('menu.kategori', 'makanan')
                ->groupBy('menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'menu.diskon')
                ->orderBy('penjualan_hari_ini', 'desc')
                ->limit(10)
                ->get();

            return $this->sendMassage($topSellingMenus, 200, true);
        } else {
            $topSellingMenus = DB::table('menu')
                ->select('menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'menu.diskon', DB::raw('SUM(detail_transaksi.QTY) as penjualan_hari_ini'))
                ->join('detail_transaksi', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                ->join('transaksi', 'detail_transaksi.kode_tr', '=', 'transaksi.kode_tr')
                ->whereDate('transaksi.created_at', $today)
                // ->where('menu.kategori', 'makanan')
                ->groupBy('menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'menu.diskon')
                ->orderBy('penjualan_hari_ini', 'desc')
                ->limit(10)
                ->get();

            return $this->sendMassage($topSellingMenus, 200, true);
        }
    }

    public function productWithDiscount(Request $request)
    {
        // Mendapatkan tanggal hari ini
        $today = Carbon::now()->format('Y-m-d');

        if ($request->segment(4)) {
            $productDiscount = DB::table('menu')
                ->select('menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'menu.diskon', DB::raw('SUM(detail_transaksi.QTY) as penjualan_hari_ini'))
                ->join('detail_transaksi', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                // ->join('transaksi', 'detail_transaksi.kode_tr', '=', 'transaksi.kode_tr')
                // ->whereDate('transaksi.created_at', $today)
                ->where('menu.nama', 'LIKE', $request->segment(4) . '%')
                ->whereNotNull('menu.diskon') // Filter menu dengan diskon tidak null
                ->groupBy('menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'menu.diskon')
                // ->orderBy('penjualan_hari_ini', 'desc')
                ->limit(10)
                ->get()->toArray();

            shuffle($productDiscount);

            return $this->sendMassage($productDiscount, 200, true);
        } else {
            $productDiscount = DB::table('menu')
                ->select('menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'menu.diskon')
                // ->join('detail_transaksi', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
                // ->join('transaksi', 'detail_transaksi.kode_tr', '=', 'transaksi.kode_tr')
                // ->whereDate('transaksi.created_at', $today)
                ->whereNotNull('menu.diskon') // Filter menu dengan diskon tidak null
                ->groupBy('menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'menu.diskon')
                // ->orderBy('penjualan_hari_ini', 'desc')
                ->limit(10)
                ->get()->toArray();

            shuffle($productDiscount);

            return $this->sendMassage($productDiscount, 200, true);
        }
    }
    public function datakantin(Request $request)
    {

        $product = Kantin::where('status', 1)->select('id_kantin', 'nama')->get();
        if ($product) {
            return $this->sendMassage($product, 200, true);
        } else {
            return response()->json([
                'data' => 'Kantin sedang nutup',
                'message' => 'not success fetch data',
                'code' => 400
            ], 400);
        }
    }
    public function MenuSnack(Request $request)
    {

        $menusnack = Menu::whereHas('Kantin', function ($query) {
            $query->where('status', 1);
        })->where("kategori", "snack")->where("status_stok", "ada")->get()->toArray();

        shuffle($menusnack);
        return $this->sendMassage($menusnack, 200, true);
    }
    public function product(Request $request)
    {
        if ($request->segment(4)) {
            $product = Menu::leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
                ->select('menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'kantin.nama as nama_kantin', 'menu.diskon', 'menu.created_at', 'menu.updated_at')
                ->where('menu.nama', 'LIKE', $request->segment(4) . '%')
                ->where('menu.status_stok', 'ada')
                ->where('menu.diskon', null)
                ->get()->toArray();

            shuffle($product);
            return $this->sendMassage($product, 200, true);
        } else {
            $product = Menu::leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
                ->select('menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'kantin.nama as nama_kantin', 'menu.diskon', 'menu.created_at', 'menu.updated_at')
                ->where('menu.status_stok', 'ada')
                ->where('menu.diskon', null)
                ->get()
                ->toArray();

            shuffle($product);
            return $this->sendMassage($product, 200, true);
        }
    }

    public function product_food(Request $request)
    {
        // dd($request->segment(3));
        if ($request->segment(4)) {
            $menu_food = Menu::leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
                ->select('menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'kantin.nama as nama_kantin', 'menu.diskon', 'menu.created_at', 'menu.updated_at')
                ->where('menu.nama', 'LIKE', '%' . $request->segment(4) . '%')
                ->where('menu.kategori', 'makanan')
                ->where('menu.status_stok', 'ada')
                ->where('menu.diskon', null)
                ->get()->toArray();

            shuffle($menu_food);
            return $this->sendMassage($menu_food, 200, true);
        } else {
            $menu_food = Menu::leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
                ->select('menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'kantin.nama as nama_kantin', 'menu.diskon', 'menu.created_at', 'menu.updated_at')
                ->where('status_stok', 'ada')->where('kategori', 'makanan')->where('diskon', null)->get()->toArray();

            shuffle($menu_food);
            return $this->sendMassage($menu_food, 200, true);
        }
    }
    public function getRecommendationProduct(){
       
            $startDate = Carbon::now()->startOfMonth()->toDateString();
    
    // Dapatkan tanggal akhir bulan sebelumnya
    $endDate = Carbon::now()->subMonth()->endOfMonth()->toDateString();
    
    $menus = DB::table('menu')
        ->leftJoin('detail_transaksi', 'menu.id_menu', '=', 'detail_transaksi.kode_menu')
        ->leftJoin('kantin', 'menu.id_kantin', '=', 'kantin.id_kantin')
        ->select(
            'menu.id_menu',
            DB::raw('MIN(menu.nama) as nama_menu'),
            DB::raw('MIN(menu.harga) as harga_menu'),
            DB::raw('COALESCE(SUM(detail_transaksi.QTY), 0) as total_qty_pesanan'),
            'kantin.nama as nama_kantin',  // Menambahkan kolom nama_kantin dari tabel kantin
        
            
            'menu.kategori as kategori_menu',            // Menambahkan kolom nama dari tabel menu
            'menu.foto as foto'             // Menambahkan kolom foto dari tabel menu
        )
        ->where('kantin.status', 1)
        ->where('menu.status_stok', "ada")
        ->whereBetween('detail_transaksi.created_at', [$endDate, $startDate]) // Batasi tanggal transaksi
        ->groupBy('menu.id_menu', 'kantin.nama', 'menu.nama' , 'menu.foto','menu.harga','menu.kategori')
        ->orderBy('total_qty_pesanan', 'asc')->limit(10)
        ->get();
            return $this->sendMassage($menus, 200, true);
        }
    
    public function filterMenuPerkantin($idperkantin)
    {
        $menusnack = Menu::where("id_kantin", $idperkantin)
        ->whereHas('Kantin', function ($query) {
            $query->where('status', 1);
        })->where("status_stok", "ada")->get();
        return $this->sendMassage($menusnack, 200, true);
    }
    public function product_drink(Request $request)
    {
        // dd($request->segment(4));
        if ($request->segment(4)) {
            $menu_drink = Menu::leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
                ->select('menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'kantin.nama as nama_kantin', 'menu.diskon', 'menu.created_at', 'menu.updated_at')
                ->where('menu.nama', 'LIKE', $request->segment(4) . '%')
                ->where('menu.kategori', 'minuman')
                ->where('menu.status_stok', 'ada')
                ->where('menu.diskon', null)
                ->get()->toArray();

            shuffle($menu_drink);
            return $this->sendMassage($menu_drink, 200, true);
        } else {
            $menu_drink = Menu::leftJoin('kantin', 'kantin.id_kantin', '=', 'menu.id_kantin')
                ->select('menu.id_menu', 'menu.nama', 'menu.harga', 'menu.foto', 'menu.status_stok', 'menu.kategori', 'menu.id_kantin', 'kantin.nama as nama_kantin', 'menu.diskon', 'menu.created_at', 'menu.updated_at')
                ->where('status_stok', 'ada')->where('kategori', 'minuman')->where('diskon', null)->get()->toArray();

            shuffle($menu_drink);
            return $this->sendMassage($menu_drink, 200, true);
        }
    }

    public function apimenu(Request $request)
    {
        // Validasi input dari pengguna
        $validatedData = $request->validate([
            'id_kantin' => 'required|integer'
        ]);

        // Ambil data menu dari database berdasarkan id_kantin yang diterima dari pengguna
        $menu = Menu::where('id_kantin', $validatedData['id_kantin'])->get();

        // Kirimkan data menu dalam format JSON sebagai respons
        return $this->sendMassage($menu, 200, true);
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
}
