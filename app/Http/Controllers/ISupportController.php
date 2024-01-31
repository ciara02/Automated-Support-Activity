<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tbl_engineers;

class ISupportController extends Controller
{
    public function implementationIndex() {
        return view('tab-isupport-service.implementation.index');
    }

    public function implementationCreate() {
        return view('tab-isupport-service.implementation.create');
    }

    public function getEngineers(Request $request)
    {
        $term = $request->input('term'); // Get the search term from the request

        $engineers = tbl_engineers::where('engr_name', 'like', "%$term%")
            ->distinct()
            ->orderBy('engr_name')
            ->pluck('engr_name');

        return response()->json(['data' => $engineers]);
    }
}
