<?php

namespace App\Http\Controllers;

use App\Models\tbl_pointSystem;

use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;

class PointSystemController extends Controller
{
    public function index()
    {
        $records = tbl_pointSystem::orderBy('created_at', 'desc')->get();

        return view('tab-point-system.merit-demerit', compact('records'));
    }

    public function create()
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
        try {
            // Validate the request data
            $validatedData = $request->validate([
                'type' => 'required|in:0,1',
                'engineer' => 'required',
                'details' => 'required',
                'defense' => 'required',
                'severity' => 'required',
                'author' => 'required',
                'createdDate' => 'required',
            ]);

            // Retrieve severity from the request
            $severity = $request->input('severity');

            // Create a new tbl_pointSystem instance
            $tbl_pointSystem = new tbl_pointSystem();
            $tbl_pointSystem->type = $validatedData['type'];
            $tbl_pointSystem->engineer = $validatedData['engineer'];
            $tbl_pointSystem->details = $validatedData['details'];
            $tbl_pointSystem->defense = $validatedData['defense'];
            $tbl_pointSystem->points = $severity; // Use the retrieved severity value as an integer
            $tbl_pointSystem->author = $validatedData['author'];
            $tbl_pointSystem->created_date = $validatedData['createdDate'];
            $tbl_pointSystem->status = 'For Approval';

            // Save the instance to the database
            $tbl_pointSystem->save();

            // Check if the save operation was successful
            if ($tbl_pointSystem) {
                return redirect()->route('tab-point-system.create-merit-demerit')->with('status', 'You have Successfully created the merit and demrit request.Kindly wait for approval. Thank you');
            } else {
                return redirect()->route('tab-point-system.create-merit-demerit')->with('status', 'Failed to Create Record');
            }
        } catch (\Exception $e) {
            // Handle exceptions, you may want to log or display an error message
            dd($e->getMessage());
        }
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
