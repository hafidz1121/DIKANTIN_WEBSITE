<?php

namespace App\Http\Controllers\API;

use Carbon\Carbon;
use App\Models\SearchFrequency;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function updateSearchFrequency(Request $request)
    {
        $searchTerm = $request->input('search_term');

        if (strlen($searchTerm) > 3) {
            $searchFrequency = SearchFrequency::where('search_term', $searchTerm)->first();

            if (isset($searchFrequency)) {
                // Dokumen ada, update frekuensi
                $searchFrequency->increment('frequency');
                $searchFrequency->update(['last_searched' => Carbon::now()]);
            } else {
                // Dokumen tidak ada, buat baru
                SearchFrequency::create([
                    'search_term' => $searchTerm,
                    'frequency' => 1,
                    'last_searched' => Carbon::now(),
                ]);
            }
        } elseif (strlen($searchTerm) <= 3) {
            return $this->sendMassage("Not Inputed", 400, false);
        }

        return $this->sendMassage("Success", 200, true);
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
