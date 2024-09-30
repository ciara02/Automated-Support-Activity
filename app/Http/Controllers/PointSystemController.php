<?php

namespace App\Http\Controllers;

use App\Models\tbl_pointSystem;
use Illuminate\Http\Request;
use App\Models\tbl_engineers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\MeritUpdateNotification; // Import your mail class
use App\Mail\MeritCreatedNotification; // Import your mail class
use App\Mail\MeritApprovedNotif; // Import your mail class
use App\Mail\MeritDisapprovedNotif;
use App\Mail\UpdateSeverityLevel;
use Illuminate\Support\Facades\Log;


class PointSystemController extends Controller
{
    public function index()
    {
        $records = tbl_pointSystem::with('pointSystemEngr')
            ->orderBy('created_date', 'desc')->get();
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

        $records = $query->orderBy('created_date', 'desc')->get();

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


                $editUrl = url('/tab-point-system/edit-merit-demerit-approval/edit/' . $tbl_pointSystem->id);

                // Mail::to(['ciara_dymosco@msi-ecs.com.ph', 'mak-mak_canta@msi-ecs.com.ph', 'keem_eslera@msi-ecs.com.ph'])->send(new MeritCreatedNotification($tbl_pointSystem, $editUrl)); //testing
                Mail::to([
                'gary_delcastillo@msi-ecs.com.ph',
                'sonnie_calimutan@msi-ecs.com.ph',
                'jennie_dionisio@msi-ecs.com.ph',
                'justin_rivera@msi-ecs.com.ph',
                'louie_ladio@msi-ecs.com.ph',
                'maybel_estipular@msi-ecs.com.ph',
                'melvin_manzanares@msi-ecs.com.ph'
                ])->send(new MeritCreatedNotification($tbl_pointSystem, $editUrl)); //Prod- Managers & Assistant Managers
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
            $user = Auth::user();
            $allowedEmails = [
                'ciara_dymosco@msi-ecs.com.ph',
                'keem_eslera@msi-ecs.com.ph',
                'mak-mak_canta@msi-ecs.com.ph',
                'gary_delcastillo@msi-ecs.com.ph',
                'sonnie_calimutan@msi-ecs.com.ph',
                'jennie_dionisio@msi-ecs.com.ph',
                'justin_rivera@msi-ecs.com.ph',
                'louie_ladio@msi-ecs.com.ph',
                'maybel_estipular@msi-ecs.com.ph',
                'melvin_manzanares@msi-ecs.com.ph'

            ]; //assistant manager
            $isAllowedToEdit = in_array($user->email, $allowedEmails);

            $record = tbl_pointSystem::findOrFail($id);
            $action = route('tab-point-system.update', ['id' => $record->id]);

            return view('tab-point-system.edit-merit-demerit', compact('record', 'isAllowedToEdit', 'action'));
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while approving the record. Please try again.');
        }
    }

    public function editForApproval(int $id)
    {
        try {
            $user = Auth::user();
            $allowedEmails = [
                'ciara_dymosco@msi-ecs.com.ph',
                'keem_eslera@msi-ecs.com.ph',
                'mak-mak_canta@msi-ecs.com.ph',
                'gary_delcastillo@msi-ecs.com.ph',
                'sonnie_calimutan@msi-ecs.com.ph',
                'jennie_dionisio@msi-ecs.com.ph',
                'justin_rivera@msi-ecs.com.ph',
                'louie_ladio@msi-ecs.com.ph',
                'maybel_estipular@msi-ecs.com.ph',
                'melvin_manzanares@msi-ecs.com.ph'
            ];
            $isAllowedToEdit = in_array($user->email, $allowedEmails);

            $record = tbl_pointSystem::findOrFail($id);
            $action = route('tab-point-system.update-approval', ['id' => $record->id]);

            return view('tab-point-system.edit-merit-demerit', compact('record', 'isAllowedToEdit', 'action'));
        } catch (\Exception $e) {
            dd($e->getMessage());
            return redirect()->back()->with('error', 'An error occurred while approving the record. Please try again.');
        }
    }

    public function update(Request $request, int $id)
    {
        return $this->processUpdate($request, $id, false);
    }

    public function updateForApproval(Request $request, int $id)
    {
        return $this->processUpdate($request, $id, true);
    }

    public function approve(Request $request, int $id)
    {
        try {
            $record = tbl_pointSystem::findOrFail($id);

            // Update status to 'Approved'
            $record->update(['status' => 'Approved']);

            $editUrl = url('/tab-point-system/edit-merit-demerit-approval/edit/' . $record->id);

            Mail::to([
                'ciara_dymosco@msi-ecs.com.ph',
                'mak-mak_canta@msi-ecs.com.ph',
                'keem_eslera@msi-ecs.com.ph',
                'gary_delcastillo@msi-ecs.com.ph',
                'sonnie_calimutan@msi-ecs.com.ph',
                'jennie_dionisio@msi-ecs.com.ph',
                'justin_rivera@msi-ecs.com.ph',
                'louie_ladio@msi-ecs.com.ph',
                'maybel_estipular@msi-ecs.com.ph',
                'melvin_manzanares@msi-ecs.com.ph'
            ])->send(new MeritApprovedNotif($record, $editUrl));

            // Perform other necessary actions...

            return redirect()->route('tab-point-system.edit-approval', ['id' => $id])->with('status', 'The record has been approved.');
        } catch (\Exception $e) {
            // Log the error
            Log::error('Error approving record: ' . $e->getMessage());

            // Handle exceptions
            return redirect()->back()->with('error', 'An error occurred while approving the record. Please try again.');
        }
    }

    public function disapprove(Request $request, int $id)
    {
        try {
            $record = tbl_pointSystem::findOrFail($id);

            // Update status to 'Disapproved'
            $record->update(['status' => 'Disapproved']);

            $editUrl = url('/tab-point-system/edit-merit-demerit-approval/edit/' . $record->id);

            Mail::to([
                'ciara_dymosco@msi-ecs.com.ph',
                'mak-mak_canta@msi-ecs.com.ph',
                'keem_eslera@msi-ecs.com.ph',
                'gary_delcastillo@msi-ecs.com.ph',
                'sonnie_calimutan@msi-ecs.com.ph',
                'jennie_dionisio@msi-ecs.com.ph',
                'justin_rivera@msi-ecs.com.ph',
                'louie_ladio@msi-ecs.com.ph',
                'maybel_estipular@msi-ecs.com.ph',
                'melvin_manzanares@msi-ecs.com.ph'
            ])->send(new MeritDisapprovedNotif($record, $editUrl));

            // Perform other necessary actions...

            return redirect()->route('tab-point-system.edit-approval', ['id' => $id])->with('status', 'The record has been disapproved.');
        } catch (\Exception $e) {
            // Log the error
            Log::error('Error disapproving record: ' . $e->getMessage());

            // Handle exceptions
            return redirect()->back()->with('error', 'An error occurred while disapproving the record. Please try again.');
        }
    }
    private function processUpdate(Request $request, int $id, bool $isApproval)
    {
        try {
            $record = tbl_pointSystem::findOrFail($id);

            $request->validate([
                'type' => 'required|in:0,1',
                'details' => 'required',
                'defense' => 'nullable',
                'amount' => 'required',
                'points' => 'required',
                'author' => 'required',
                'createdDate' => 'required'
            ]);

            $record->update($request->only([
                'type',
                'details',
                'defense',
                'amount',
                'points',
                'author',
                'createdDate'
            ]));

            $changesMade = $record->wasChanged();

            if ($changesMade) {
                $record = tbl_pointSystem::findOrFail($id);
                $editUrl = url('/tab-point-system/edit-merit-demerit-approval/edit/' . $record->id);

                Mail::to([
                    'ciara_dymosco@msi-ecs.com.ph',
                    'mak-mak_canta@msi-ecs.com.ph',
                    'keem_eslera@msi-ecs.com.ph',
                    'gary_delcastillo@msi-ecs.com.ph',
                    'sonnie_calimutan@msi-ecs.com.ph',
                    'jennie_dionisio@msi-ecs.com.ph',
                    'justin_rivera@msi-ecs.com.ph',
                    'louie_ladio@msi-ecs.com.ph',
                    'maybel_estipular@msi-ecs.com.ph',
                    'melvin_manzanares@msi-ecs.com.ph'
                ])->send(new MeritUpdateNotification($record, $editUrl));

                if ($request->ajax()) {
                    return response()->json(['status' => 'success', 'redirect' => route('tab-point-system.index'), 'message' => 'You have successfully updated a merit and demerit request. Kindly wait for approval. Thank you']);
                }

                return redirect()->route('tab-point-system.index')->with('status', 'You have successfully updated a merit and demerit request. Kindly wait for approval. Thank you');
            }

            if ($request->ajax()) {
                return response()->json(['status' => 'info', 'message' => 'No changes were made. Request not saved.']);
            }

            return redirect()->route('tab-point-system.index')->with('status', 'No changes were made. Request not saved.');
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
            }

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

    public function severityUpdate(Request $request, $id)
    {
        try {
            $record = tbl_pointSystem::findOrFail($id);

            $request->validate([
                'points' => 'required',
            ]);

            // Update only the points field
            $record->update([
                'points' => $request->input('points'),
            ]);

            $editUrl = url('/tab-point-system/edit-merit-demerit-approval/edit/' . $record->id);

            Mail::to([
                'ciara_dymosco@msi-ecs.com.ph',
                'mak-mak_canta@msi-ecs.com.ph',
                'keem_eslera@msi-ecs.com.ph',
                'gary_delcastillo@msi-ecs.com.ph',
                'sonnie_calimutan@msi-ecs.com.ph',
                'jennie_dionisio@msi-ecs.com.ph',
                'justin_rivera@msi-ecs.com.ph',
                'louie_ladio@msi-ecs.com.ph',
                'maybel_estipular@msi-ecs.com.ph',
                'melvin_manzanares@msi-ecs.com.ph'
            ])->send(new UpdateSeverityLevel($record, $editUrl));

            return redirect()->route('tab-point-system.index', ['id' => $id])->with('status', 'Points updated successfully.');
        } catch (\Exception $e) {
            return redirect()->route('tab-point-system.index', ['id' => $id])->with('error', 'Error updating points: ' . $e->getMessage());
        }
    }
}
