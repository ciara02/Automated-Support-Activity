<?php

namespace App\Http\Controllers;

use App\Models\tbl_pointSystem;

use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;

use Illuminate\Support\Facades\Log;

use Illuminate\Support\Facades\Session;

use App\Models\tbl_engineers;

use Illuminate\Support\Facades\Auth;

use App\Models\User;


class PointSystemController extends Controller
{
    public function index()
    {
        $records = tbl_pointSystem::with('pointSystemEngr')
        ->orderBy('created_at', 'desc')->get();
        session()->forget(['selectedType', 'selectedApproval']);

        return view('tab-point-system.merit-demerit', compact('records'));
    }

    public function meritdemeritPrint(Request $request)
    {
        $type = $request->input('type', null);
        $approval = $request->input('approval', null);

        $query = tbl_pointSystem::query();

        if ($type !== "null" && $type !== null) {
            $query->where('type', $type);
        }

        if ($approval !== "null" && $approval !== null) {
            $query->where('status', $approval);
        }

        $records = $query->orderBy('created_at', 'desc')->get();

        return view('tab-point-system.print-merit-demerit', compact('records'));
    }

    public function create()
    {
        return view('tab-point-system.create-merit-demerit');
    }

    public function store(Request $request)
    {
        try {
            // Validate the request data
            $validatedData = $request->validate([
                'type' => 'required|in:0,1',
                'engineer' => 'required|array', // Ensure 'engineer' is an array
                'details' => 'required',
                'defense' => 'nullable',
                'amount' => 'required',
                'points' => 'required',
                'author' => 'required',
                'createdDate' => 'required',
            ]);

            // Create a new tbl_pointSystem instance for each engineer
            foreach ($validatedData['engineer'] as $engineerName) {
                // Create a new tbl_pointSystem instance
                $tbl_pointSystem = new tbl_pointSystem();
                $tbl_pointSystem->type = $validatedData['type'];
                $tbl_pointSystem->engineer = $engineerName;
                $tbl_pointSystem->details = $validatedData['details'];
                $tbl_pointSystem->defense = $validatedData['defense'];
                $tbl_pointSystem->points = $validatedData['points'];
                $tbl_pointSystem->amount = $validatedData['amount'];
                $tbl_pointSystem->author = $validatedData['author'];
                $tbl_pointSystem->created_date = $validatedData['createdDate'];
                $tbl_pointSystem->status = 'For Approval';

                // Save the instance to the database
                $tbl_pointSystem->save();

                // Create a new engineer entry
                $engineer = new tbl_engineers();
                $engineer->engr_ar_id = $tbl_pointSystem->id; // Associate with tbl_pointSystem ID
                $engineer->engr_name = $engineerName;
                $engineer->save();
            }
            // dd($request->all());

            // Check if the save operation was successful
            if ($tbl_pointSystem) {
                return redirect()->route('tab-point-system.index')->with('status', 'You have successfully created a merit and demerit request. Kindly wait for approval. Thank you');
            } else {
                return redirect()->route('tab-point-system.index')->with('status', 'Failed to Create Record');
            }
        } catch (\Exception $e) {
            // Handle exceptions, you may want to log or display an error message
            dd($e->getMessage());
        }
    }




    public function edit(int $id)
    {
        try {
            // Get the authenticated user
            $user = Auth::user();
    
            // Define the allowed email addresses
            $allowedEmails = ['ciara_dymosco@msi-ecs.com.ph', 'another@example.com']; ///add for more
    
            // Check if the user's email is allowed to edit
            $isAllowedToEdit = in_array($user->email, $allowedEmails);
    
            $record = tbl_pointSystem::findOrFail($id);
    
            return view('tab-point-system.edit-merit-demerit', compact('record', 'isAllowedToEdit'));
        } catch (\Exception $e) {
            // Handle exceptions, you may want to log or display an error message
            dd($e->getMessage());
        }
    }
    

    public function update(Request $request, int $id)
    {
        try {
            $record = tbl_pointSystem::findOrFail($id);

            // Validate the request data
            $request->validate([
                'type' => 'required|in:0,1',
                'details' => 'required',
                'defense' => 'nullable',
                'amount' => 'required',
                'points' => 'required',
                'author' => 'required',
                'createdDate' => 'required',
            ]);

            // Update the specific attributes
            $record->update($request->only([
                'type', 'details', 'defense', 'amount', 'points', 'author', 'createdDate'
            ]));

            // Check if changes were made
            $changesMade = $record->wasChanged();

            // If changes were made, show a Bootstrap alert
            if ($changesMade) {
                // If it's an Ajax request, return a JSON response
                if ($request->ajax()) {
                    return response()->json(['status' => 'success', 'redirect' => route('tab-point-system.index'), 'message' => 'You have successfully updated a merit and demerit request. Kindly wait for approval. Thank you']);
                }
                // If it's a regular request, redirect back with a session message
                return redirect()->route('tab-point-system.index')->with('status', 'You have successfully updated a merit and demerit request. Kindly wait for approval. Thank you');
            }

            // If it's an Ajax request and no changes were made, return a JSON response
            if ($request->ajax()) {
                return response()->json(['status' => 'info', 'message' => 'No changes were made. Request not saved.']);
            }

            // If it's a regular request and no changes were made, show a Bootstrap alert
            return redirect()->route('tab-point-system.index')->with('status', 'No changes were made. Request not saved.');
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
