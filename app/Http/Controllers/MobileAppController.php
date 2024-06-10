<?php

namespace App\Http\Controllers;

use App\Http\Middleware\AdminDLLMiddleware;
use App\Models\VersionMobile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class MobileAppController extends Controller
{
    function __construct()
    {
        $this->middleware([AdminDLLMiddleware::class]);
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mobileVersion = VersionMobile::all();
        $title = "Versi";
        return view('dashboard.mobile_versi.index', compact('mobileVersion',"title"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'version_number' => 'required',
            'keterangan' => 'required',
        ]);
        if ($validator->fails()) {
            $messages = $validator->errors()->all();
            Alert::error($messages[0])->flash();
            return back()->withErrors($validator)->withInput();
        }

        try {
            $data = $request->all();
            VersionMobile::create($data);
            Alert::success('Success', 'Berhasil Tambah Versi');
            return back();
        } catch (\Throwable $th) {
            // Lakukan sesuatu dengan pengecualian yang tertangkap
            return back()->withErrors([$th->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(VersionMobile $version)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id) {

        return view('dashboard.mobile_versi.edit', ['version' => VersionMobile::find($id)]);
       }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $this->validate($request, [
            'version_number' => 'required',
            'keterangan' => 'required',
        ]);

        // Temukan objek Gedung berdasarkan ID
        $versionmobile = VersionMobile::find($request->input('id'));

        // Periksa apakah objek ditemukan
        if (!$versionmobile) {
            return abort(404); // Atau tindakan lain sesuai kebutuhan
        }

        // Update atribut objek
        $versionmobile->version_number = $request->input('version_number');
        $versionmobile->keterangan = $request->input('keterangan');

        // Simpan perubahan
        $versionmobile->save();

        Alert::success('Success', 'Berhasil Update Data');
        return redirect('/mobileapp');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        VersionMobile::find($id)->delete();
        return response()->json(['message' => 'Data berhasil dihapus'], 200);
    }
}
