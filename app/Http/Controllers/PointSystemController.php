<?php

namespace App\Http\Controllers;

use App\Models\tbl_pointSystem;

use Illuminate\Http\Request;

class PointSystemController extends Controller
{
    public function index()
    {
        $records = tbl_pointSystem::get();
        // return view('tab-point-system.merit-demerit');

        return view('tab-point-system.merit-demerit', compact('records'));
    }

    public function createMeritDemerit()
    {
        return view('tab-point-system.create-merit-demerit');
    }

    public function meritdemeritPrint()
    {
        $records = tbl_pointSystem::all();

        return view('tab-point-system.print-merit-demerit', compact('records'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required',
            'details' => 'required',
            'defense' => 'required',
            'status' => 'required',
        ]);

        tbl_pointSystem::create([
            'type' => $request->type ? 1 : 0,
            'details' => $request->details,
            'defense' => $request->defense,
            'status' => $request->status,
        ]);

        return redirect('tab-point-system.create-merit-demerit')->with('status', 'Category Created');
    }

    public function editMeritDemerit(int $id)
    {
        $record = tbl_pointSystem::findOrFail($id);
        return view('tab-point-system.edit-merit-demerit', compact('record'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'type' => 'required',
            'details' => 'required',
            'defense' => 'required',
            'status' => 'required',
        ]);

        tbl_pointSystem::findOrFail($id)->update([
            'type' => $request->type ? 1 : 0,
            'details' => $request->details,
            'defense' => $request->defense,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('status', 'Category Updated');
    }
}
