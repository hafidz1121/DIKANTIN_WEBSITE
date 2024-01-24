<?php

namespace App\Http\Controllers;

use App\Models\Kurir;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class KurirController extends Controller
{
    public function index() {
        $Kurir=Kurir::all();
        return view('dashboard.kurir.index', [
          
            'title' => 'Kurir',
            'kurir' => $Kurir
        ]);
        
    }
    public function ubahSemuaOngkir(Request $request) {
        $ongkir=str_replace('.', '', $request->total_biaya_kurir);

        Kurir::query()->update(['total_biaya_kurir' =>$ongkir]);

        Alert::success('Success', 'Berhasil Ubah Semua Data Biaya Ongkir Kurir');
        return back();
    }
    public function destroy($id)
    {
        $kurir = Kurir::findOrFail($id);
  
        $kurir->delete();

        Alert::success('Success', 'Berhasil Hapus Data');
        return redirect()->back();
    }
}
