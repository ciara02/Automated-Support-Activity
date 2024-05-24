<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmailSendingController extends Controller
{
    public function storeData(Request $request)
    {
        $request->session()->put('reportData', $request->input('reportData'));
        return response()->json(['success' => true]);
    }

    public function template(Request $request)
    {
        $data = json_decode($request->session()->get('reportData'), true);
        // return view('EmailTemplate.Act-Report-Email-Forward', compact('data'));
        return view('EmailTemplate.Act-Report-Email-Forward')->with('data', $data);
    }
}
