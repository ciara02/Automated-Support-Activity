<?php

namespace App\Http\Controllers;

use App\Models\tbl_pointSystem;

use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;

use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Session;

use App\Models\tbl_engineers;

class PointSystemController extends Controller
{
    public function index()
    {
        $records = tbl_pointSystem::orderBy('created_at', 'desc')->get();
        session()->forget(['selectedType', 'selectedApproval']);

        return view('tab-point-system.merit-demerit', compact('records'));
    }

    public function searchSystem(Request $request)
    {
        // Retrieve the selected value for TYPE dropdown from the form submission
        $selectedType = $request->input('meritdemeritDropdown');

        // Store the selected value for TYPE in the session
        session(['selectedType' => $selectedType]);

        // Retrieve the selected value for Approval dropdown from the form submission
        $selectedApproval = $request->input('approvalDropdown');

        // Store the selected value for Approval in the session
        session(['selectedApproval' => $selectedApproval]);

        $data = tbl_pointSystem::select('*');

        // Filter based on meritdemeritDropdown
        if ($selectedType !== null) {
            $data->where('type', $selectedType);
        }

        // Filter based on approvalDropdown
        if ($selectedApproval !== null) {
            if ($selectedApproval == 'For Approval') {
                $data->where('status', 'For Approval');
            } elseif ($selectedApproval == 'Approved') {
                $data->where('status', 'Approved');
            } elseif ($selectedApproval == 'Disapproved') {
                $data->where('status', 'Disapproved');
            }
        }

        // Fetch the filtered data
        $records = $data->get();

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
                'defense' => 'nullable',
                'amount' => 'required',
                'points' => 'required',
                'author' => 'required',
                'createdDate' => 'required',
            ]);

            // Retrieve severity from the request

            // Create a new tbl_pointSystem instance
            $tbl_pointSystem = new tbl_pointSystem();
            $tbl_pointSystem->type = $validatedData['type'];
            $tbl_pointSystem->engineer = $validatedData['engineer'];
            $tbl_pointSystem->details = $validatedData['details'];
            $tbl_pointSystem->defense = $validatedData['defense'];
            $tbl_pointSystem->points = $validatedData['points']; // Use the retrieved severity value as an integer
            $tbl_pointSystem->amount = $validatedData['amount']; // Use the retrieved severity value as an integer
            $tbl_pointSystem->author = $validatedData['author'];
            $tbl_pointSystem->created_date = $validatedData['createdDate'];
            $tbl_pointSystem->status = 'For Approval';

            // Save the instance to the database
            $tbl_pointSystem->save();

            // Check if the save operation was successful
            if ($tbl_pointSystem) {
                return redirect()->route('tab-point-system.create-merit-demerit')->with('status', 'You have successfully created a merit and demerit request. Kindly wait for approval. Thank you');
            } else {
                return redirect()->route('tab-point-system.create-merit-demerit')->with('status', 'Failed to Create Record');
            }
        } catch (\Exception $e) {
            // Handle exceptions, you may want to log or display an error message
            dd($e->getMessage());
        }
    }


    public function edit(int $id)
    {
        $record = tbl_pointSystem::findOrFail($id);
        return view('tab-point-system.edit-merit-demerit', compact('record'));
    }

    public function update(Request $request, int $id)
    {
        try {
            $record = tbl_pointSystem::findOrFail($id);

            // Validate the request data
            $request->validate([
                'type' => 'required|in:0,1',
                'engineer' => 'required',
                'details' => 'required',
                'defense' => 'nullable',
                'amount' => 'required',
                'points' => 'required',
                'author' => 'required',
                'createdDate' => 'required',
            ]);

            // Save the original values
            $originalValues = $record->getAttributes();

            // Update an existing tbl_pointSystem instance
            $record->update($request->all());

            // Retrieve the updated values
            $updatedValues = $record->fresh()->getAttributes();

            // Check if any attribute has changed
            $changesMade = false;
            foreach ($originalValues as $key => $originalValue) {
                if ($originalValue != $updatedValues[$key]) {
                    $changesMade = true;
                    break;
                }
            }

            // If changes were made, show a Bootstrap alert
            if ($changesMade) {
                // If it's an Ajax request, return a JSON response
                if ($request->ajax()) {
                    return response()->json(['status' => 'success', 'message' => 'You have successfully updated a merit and demerit request. Kindly wait for approval. Thank you']);
                }
                // If it's a regular request, redirect back with a session message
                return redirect()->back()->with('status', 'You have successfully updated a merit and demerit request. Kindly wait for approval. Thank you');
            }

            // If it's an Ajax request and no changes were made, return a JSON response
            if ($request->ajax()) {
                return response()->json(['status' => 'info', 'message' => 'No changes were made. Request not saved.']);
            }

            // If it's a regular request and no changes were made, show a Bootstrap alert
            return redirect()->back()->with('status', 'No changes were made. Request not saved.');
        } catch (\Exception $e) {
            // Handle exceptions, you may want to log or display an error message
            // If it's an Ajax request, return a JSON response with an error message
            if ($request->ajax()) {
                return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
            }
            // If it's a regular request, you can handle the error as needed (e.g., redirect to an error page)
            dd($e->getMessage());
        }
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
