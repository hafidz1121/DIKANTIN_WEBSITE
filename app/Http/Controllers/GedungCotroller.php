<?php

namespace App\Http\Controllers;

use App\Http\Middleware\AdminDLLMiddleware;
use App\Models\Gedung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class GedungCotroller extends Controller
{
    function __construct()
    {
        $this->middleware([AdminDLLMiddleware::class]);
    }
    public function index()
    {

        $gedung = Gedung::all();
        $title = "Gedung";
        return view('dashboard.gedung.index', compact('gedung', 'title'));
    }
    public function tambah_gedung(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_gedung' => 'required',
            'lattitude' => 'required',
            'longtitude' => 'required',
        ]);
    
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            Alert::error($messages[0])->flash();
            return back()->withErrors($validator)->withInput();
        }
    
        try {
            $data = $request->all();
            Gedung::create($data);
            Alert::success('Success', 'Berhasil Tambah Data');
            return back();
        } catch (\Throwable $th) {
            // Lakukan sesuatu dengan pengecualian yang tertangkap
            return back()->withErrors([$th->getMessage()])->withInput();
        }
    }
    public function hapusgedung($id) {
        Gedung::find($id)->delete();
        return response()->json(['message' => 'Data berhasil dihapus'], 200);
   }    
   public function edit($id) {
    
    return view('dashboard.gedung.edit', ['gedung' => Gedung::find($id)]);
   }
   public function update(Request $request)
   {
       $this->validate($request, [
           'lattitude' => 'required',
           'longtitude' => 'required',
       ]);
   
       // Temukan objek Gedung berdasarkan ID
       $gedung = Gedung::find($request->input('id_gedung'));
   
       // Periksa apakah objek ditemukan
       if (!$gedung) {
           return abort(404); // Atau tindakan lain sesuai kebutuhan
       }
   
       // Update atribut objek
       $gedung->nama_gedung = $request->input('nama_gedung');
       $gedung->lattitude = $request->input('lattitude');
       $gedung->longtitude = $request->input('longtitude');
   
       // Simpan perubahan
       $gedung->save();
   
       Alert::success('Success', 'Berhasil Update Data');
       return redirect('/gedungAll');
   }
   
}
