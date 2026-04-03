<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Icd10Code;

class Icd10Controller extends Controller
{
    public function index(){
        return view('icd10_generate');
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if ($q === '') {
            return response()->json([]);
        }

        // Fast prefix match for code + contains match for description
        $results = Icd10Code::query()
            ->where(function ($w) use ($q) {
                $w->where('code', 'like', $q.'%')
                  ->orWhere('long_description_valid_icd_10_fy2025', 'like', '%'.$q.'%');
            })
            ->orderByRaw("CASE WHEN code LIKE ? THEN 0 ELSE 1 END", [$q.'%']) // prioritize code prefix
            ->orderBy('code')
            ->limit(20)
            ->get(['code', 'long_description_valid_icd_10_fy2025']);

        return response()->json($results);
    }
}