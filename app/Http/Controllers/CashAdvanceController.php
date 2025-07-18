<?php

namespace App\Http\Controllers;

use App\Mail\CashAdvanceRequestApproved;
use App\Mail\CashAdvanceRequestCancelled;
use App\Mail\CashAdvanceRequestDisapproved;
use App\Mail\CashAdvanceRequestEmail;
use App\Mail\CashAdvanceRequestRejected;
use App\Mail\CashAdvanceRequestUpdatedEmail;
use App\Models\LDAPEngineer;
use App\Models\tbl_accomodation;
use App\Models\tbl_cash_advance_request;
use App\Models\tbl_cash_request_histories;
use App\Models\tbl_misc_fee;
use App\Models\tbl_per_diem;
use App\Models\tbl_project_list;
use App\Models\tbl_transportation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class CashAdvanceController extends Controller
{
    public function showRequestForm(Request $request)
    {
        $encoded = $request->query('projectID'); // or 'id'
        $projectID = base64_decode($encoded);

        $projectInfo = tbl_project_list::with('cashAdvance', 'financial_status', 'cashRequest_status')
            ->where('id', $projectID)
            ->first(); // since you're expecting only one project
        
         if (!$projectInfo) {
                abort(404, 'Project not found');
            }

        $latestCashStatus = $projectInfo->cashRequest_status
        ? $projectInfo->cashRequest_status->sortByDesc('group')->first()
        : null;

    if (optional($latestCashStatus)->status === 'For Approval') {
        return view('tab-isupport-service.cash-advance-request.already_requested', compact('projectInfo'));
    }

           
    $ldapUsername = Auth::user()->email;

    // Transform the email to match LDAP format (if needed)
    $ldapUsername = strtolower(substr($ldapUsername, 0, strpos($ldapUsername, '@')));

    $ldapEngineer = LDAPEngineer::fetchUserFromLDAP($ldapUsername);
  if (!$ldapEngineer) {
        Log::info('Setting default values for LDAP user.');
        $ldapEngineer = (object) ['email' => ''];
    }

    return view('tab-isupport-service.cash-advance-request.index' , compact('projectInfo','ldapEngineer')); // assumes you have resources/views/cashadvance/request.blade.php
}

public function approvalRequestView($hash)
{
    $record = tbl_cash_advance_request::with('project_code')
    ->where('hash', $hash)
    ->firstOrFail();

    $record->load([
        'per_diem' => function ($query) use ($hash) {
            $query->where('hash', $hash);
        },
        'transportation' => function ($query) use ($hash) {
            $query->where('hash', $hash);
        },
        'accommodation' => function ($query) use ($hash) {
            $query->where('hash', $hash);
        },
        'miscFee' => function ($query) use ($hash) {
            $query->where('hash', $hash);
        },
    ]);
    
    $allowedEmails = $this->getAllowedEmails(); 

    $approvalRequestViewUrl = route('cash-advance.request.view', ['hash' => $record->hash]);
    $approveUrl = route('cash-advance.request.approve', ['hash' => $record->hash]);
    $disapproveUrl = route('cash-advance.request.disapprove', ['hash' => $record->hash]);

    return view('tab-isupport-service.cash-advance-request.approvalRequest', compact(
        'record', 'approvalRequestViewUrl', 'approveUrl', 'disapproveUrl',  'allowedEmails'
    ));
}

public function approve(Request $request, $hash)
{
    $record = tbl_cash_advance_request::with('project_code')
        ->where('hash', $hash)
        ->firstOrFail();

    if ($record->status === 'Cancelled') {
        return redirect()->route('cash-advance.request.view', ['hash' => $hash])
            ->with('error', 'This request has already been cancelled and cannot be approved.');
    }

    if ($record->status === 'Approved') {
        return redirect()->route('cash-advance.request.view', ['hash' => $hash])
            ->with('info', 'This request has already been approved.');
    }

    // ✅ Only now we approve the request
    tbl_cash_advance_request::where('hash', $hash)->update([
        'status' => 'Approved',
        'approver_email' => Auth::user()->email ?? 'Unknown User',
        'approver_name' => Auth::user()->name ?? 'Unknown User',
    ]);
// Load the record again to ensure we have the latest data  //DONT CHANGE OR REMOVE THIS IN ALL APPROVE, DISAPPROVE, REJECT, CANCEL METHODS
    $record = tbl_cash_advance_request::with('project_code')->where('hash', $hash)->firstOrFail();

    tbl_cash_request_histories::create([
        'proj_ref_id' => $record->proj_ref_id, 
        'action' => 'Approved',
        'comments' => 'Cash request approved by ' . (Auth::user()->name ?? 'Unknown User'),
        'performed_by' => Auth::user()->name ?? 'Unknown User',
        'performed_at' => now(),
    ]);

    $record->load([
        'per_diem' => fn ($query) => $query->where('hash', $hash),
        'transportation' => fn ($query) => $query->where('hash', $hash),
        'accommodation' => fn ($query) => $query->where('hash', $hash),
        'miscFee' => fn ($query) => $query->where('hash', $hash),
    ]);

    $requestUrl = [
        'approvalRequestView'=> route('cash-advance.request.view', ['hash' => $record->hash]),
        'approve' => route('cash-advance.request.approve', ['hash' => $record->hash]),
        'disapprove' => route('cash-advance.request.disapprove', ['hash' => $record->hash]),
    ];

    $recipients = [
        'requester' => $record->requester_email,
        'approver' => $record->approver_email,
    ];

    $allowedEmails = $this->getAllowedEmails(); 

    foreach ($recipients as $role => $email) {
        if ($email) {
            $cacheKey = "last_email_sent_{$role}_" . $record->id;
            $lastEmailSent = Cache::get($cacheKey);

            if (!$lastEmailSent || now()->diffInSeconds($lastEmailSent) >= 3) {
                Log::info("Sending email to {$role} ({$email}) with status: " . $record->status);
                Mail::to($email)->send(new CashAdvanceRequestApproved($record, $requestUrl, $role));
                Cache::put($cacheKey, now(), now()->addSeconds(3));
            } else {
                Log::info("Email throttled — recently sent to {$role}.");
            }
        }
    }

    if ($request->ajax()) {
        return response()->json([
            'status' => 'Approved',
            'message' => 'Cash advance request approved successfully.',
        ]);
    }

    return view('tab-isupport-service.cash-advance-request.approvalRequest', [
        'record' => $record,
        'approvalRequestViewUrl' => $requestUrl['approvalRequestView'],
        'approveUrl' => $requestUrl['approve'],
        'disapproveUrl' => $requestUrl['disapprove'],
        'allowedEmails' => $allowedEmails
    ]);
}

public function disapprove(Request $request, $hash)
{
    $reason = $request->input('comment');

    $record = tbl_cash_advance_request::with('project_code')
        ->where('hash', $hash)
        ->firstOrFail();

    if (in_array($record->status, ['Cancelled', 'Disapproved'])) {
        return redirect()->route('cash-advance.request.view', ['hash' => $hash])
            ->with('error', 'This request has already been cancelled or disapproved.');
    }

    tbl_cash_advance_request::where('hash', $hash)->update([
        'status' => 'Disapproved',
        'approver_email' => Auth::user()->email ?? 'Unknown User',
        'approver_name' => Auth::user()->name ?? 'Unknown User',
    ]);

    $record = tbl_cash_advance_request::with('project_code')->where('hash', $hash)->firstOrFail();


    tbl_cash_request_histories::create([
        'proj_ref_id' => $record->proj_ref_id,
        'action' => 'Disapproved',
        'comments' => 'Cash request disapproved — Reason:' . ($reason ?? 'No reason provided'),
        'performed_by' => Auth::user()->name ?? 'Unknown User',
        'performed_at' => now(),
    ]);

    $record->load([
        'per_diem' => fn($query) => $query->where('hash', $hash),
        'transportation' => fn($query) => $query->where('hash', $hash),
        'accommodation' => fn($query) => $query->where('hash', $hash),
        'miscFee' => fn($query) => $query->where('hash', $hash),
    ]);

    $disapproveHistory = tbl_cash_request_histories::where('proj_ref_id', $record->proj_ref_id)
        ->where('action', 'Disapproved')
        ->latest('performed_at')
        ->first();

    $disapproveReason = null;
    if ($disapproveHistory && str_contains($disapproveHistory->comments, '— Reason:')) {
        $disapproveReason = trim(Str::after($disapproveHistory->comments, '— Reason:'));
    }

    $requestUrl = [
        'approvalRequestView' => route('cash-advance.request.view', ['hash' => $hash]),
        'approve' => route('cash-advance.request.approve', ['hash' => $hash]),
        'disapprove' => route('cash-advance.request.disapprove', ['hash' => $hash]),
        'reject' => route('cash-advance.request.reject', ['hash' => $hash]),
    ];

    $recipients = [
        'requester' => $record->requester_email,
        'approver' => $record->approver_email,
    ];

     $allowedEmails = $this->getAllowedEmails(); 

    foreach ($recipients as $role => $email) {
        if ($email) {
            $cacheKey = "last_email_sent_disapproved_{$role}_" . $record->id;
            $lastEmailSent = Cache::get($cacheKey);

            if (!$lastEmailSent || now()->diffInSeconds($lastEmailSent) >= 3) {
                Mail::to($email)->send(new CashAdvanceRequestDisapproved($record, $role, $disapproveReason, $requestUrl));
                Cache::put($cacheKey, now(), now()->addSeconds(3));
            } else {
                Log::info("Disapproval email throttled — recently sent to {$role}.");
            }
        }
    }

    if ($request->ajax()) {
       return response()->json([
        'status' => 'Disapproved',
        'message' => 'Request has been disapproved successfully.',
    ]);
    }

    return view('tab-isupport-service.cash-advance-request.approvalRequest', [
        'record' => $record,
        'approvalRequestViewUrl' => $requestUrl['approvalRequestView'],
        'approveUrl' => $requestUrl['approve'],
        'disapproveUrl' => $requestUrl['disapprove'],
        'rejectUrl' => $requestUrl['reject'],
        'allowedEmails' => $allowedEmails
    ]);
}

public function reject(Request $request, $hash)
{
    $reason = $request->input('comment');

    $record = tbl_cash_advance_request::with('project_code')
        ->where('hash', $hash)
        ->firstOrFail();

    if ($record->status === 'Cancelled') {
        return redirect()->route('cash-advance.request.view', ['hash' => $hash])
            ->with('error', 'This request has already been cancelled and cannot be rejected.');
    }

    tbl_cash_advance_request::where('hash', $hash)->update([
        'status' => 'Rejected',
        'approver_email' => Auth::user()->email ?? 'Unknown User',
        'approver_name' => Auth::user()->name ?? 'Unknown User',
    ]);

    $record = tbl_cash_advance_request::with('project_code')->where('hash', $hash)->firstOrFail();


    tbl_cash_request_histories::create([
        'proj_ref_id' => $record->proj_ref_id,
        'action' => 'Rejected',
        'comments' => 'Cash request rejected — Reason: ' . $reason,
        'performed_by' => Auth::user()->name ?? 'Unknown User',
        'performed_at' => now(),
    ]);

    $record->load([
        'per_diem' => fn($query) => $query->where('hash', $hash),
        'transportation' => fn($query) => $query->where('hash', $hash),
        'accommodation' => fn($query) => $query->where('hash', $hash),
        'miscFee' => fn($query) => $query->where('hash', $hash),
    ]);

    $rejectionHistory = tbl_cash_request_histories::where('proj_ref_id', $record->proj_ref_id)
        ->where('action', 'Rejected')
        ->latest('performed_at')
        ->first();

    $rejectionReason = null;
    if ($rejectionHistory && str_contains($rejectionHistory->comments, '— Reason:')) {
        $rejectionReason = trim(Str::after($rejectionHistory->comments, '— Reason:'));
    }

    $requestUrl = [
        'approvalRequestView' => route('cash-advance.request.view', ['hash' => $record->hash]),
        'approve' => route('cash-advance.request.approve', ['hash' => $record->hash]),
        'disapprove' => route('cash-advance.request.disapprove', ['hash' => $record->hash]),
        'reject' => route('cash-advance.request.reject', ['hash' => $record->hash]),
    ];

    $recipients = [
        'requester' => $record->requester_email,
        'approver' => $record->approver_email,
    ];

    foreach ($recipients as $role => $email) {
        if ($email) {
            $cacheKey = "last_email_sent_{$role}_" . $record->id;
            $lastEmailSent = Cache::get($cacheKey);

            if (!$lastEmailSent || now()->diffInSeconds($lastEmailSent) >= 3) {
                Mail::to($email)->send(new CashAdvanceRequestRejected($record, $requestUrl, $role, $rejectionReason));
                Cache::put($cacheKey, now(), now()->addSeconds(3));
            } else {
                Log::info("Email throttled — recently sent to {$role}.");
            }
        }
    }

    if ($request->ajax()) {
        return response()->json([
            'status' => 'Rejected',
            'message' => 'Cash advance request rejected successfully.',
        ]);
    }

    return view('tab-isupport-service.cash-advance-request.approvalRequest', [
        'record' => $record,
        'approvalRequestViewUrl' => $requestUrl['approvalRequestView'],
        'approveUrl' => $requestUrl['approve'],
        'disapproveUrl' => $requestUrl['disapprove'],
        'rejectUrl' => $requestUrl['reject'],
    ]);
}

public function cancel(Request $request, $hash)
{
    $reason = $request->input('comment');

    $record = tbl_cash_advance_request::with('project_code')
        ->where('hash', $hash)
        ->firstOrFail();

    if ($record->status === 'Cancelled') {
        return response()->json([
            'status' => 'error',
            'message' => 'This request has already been cancelled.',
        ]);
    }

    tbl_cash_advance_request::where('hash', $hash)->update([
        'status' => 'Cancelled',
        'approver_email' => Auth::user()->email ?? 'Unknown User',
        'approver_name' => Auth::user()->name ?? 'Unknown User',
    ]);

    $record = tbl_cash_advance_request::with('project_code')->where('hash', $hash)->firstOrFail();


    tbl_cash_request_histories::create([
        'proj_ref_id' => $record->proj_ref_id,
        'action' => 'Cancelled',
        'comments' => 'Cash request cancelled — Reason: ' . $reason,
        'performed_by' => Auth::user()->name ?? 'Unknown User',
        'performed_at' => now(),
    ]);

     $record->load([
        'per_diem' => fn($query) => $query->where('hash', $hash),
        'transportation' => fn($query) => $query->where('hash', $hash),
        'accommodation' => fn($query) => $query->where('hash', $hash),
        'miscFee' => fn($query) => $query->where('hash', $hash),
    ]);

    $cancelHistory = tbl_cash_request_histories::where('proj_ref_id', $record->proj_ref_id)
        ->where('action', 'Cancelled')
        ->latest('performed_at')
        ->first();

    $cancelReason = null;
    if ($cancelHistory && str_contains($cancelHistory->comments, '— Reason:')) {
        $cancelReason = trim(Str::after($cancelHistory->comments, '— Reason:'));
    }

    // Email logic
    $recipients = [
        'requester' => $record->requester_email,
        'approver' => $record->approver_email,
    ];

    $requestUrl = [
        'approvalRequestView' => route('cash-advance.request.view', ['hash' => $record->hash]),
        'approve' => route('cash-advance.request.approve', ['hash' => $record->hash]),
        'disapprove' => route('cash-advance.request.disapprove', ['hash' => $record->hash]),
        'reject' => route('cash-advance.request.reject', ['hash' => $record->hash]),
    ];

    foreach ($recipients as $role => $email) {
        if ($email) {
            $cacheKey = "last_email_sent_cancelled_{$role}_" . $record->id;
            $lastEmailSent = Cache::get($cacheKey);

            if (!$lastEmailSent || now()->diffInSeconds($lastEmailSent) >= 3) {
                Mail::to($email)->send(new CashAdvanceRequestCancelled($record, $requestUrl, $role, $cancelReason));
                Cache::put($cacheKey, now(), now()->addSeconds(3));
            } else {
                Log::info("Cancel email throttled — recently sent to {$role}.");
            }
        }
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Request cancelled successfully.',
    ]);
}



public function saveData(Request $request)
{
    $projectID = $request->input('projectID');
    $sharedHash = Str::uuid(); 

    $validated = $request->validate([
        'projectName' => 'nullable|string',
        'status' => 'nullable|string|max:255',
        'requestedby_approval' => 'nullable|string|max:255',   
        'requestedby_email' => 'nullable|string|max:255',
        'fileddate_approval' => 'nullable|date|max:255',
        'PersonImplement_approval' => 'nullable|string|max:255',
        'Reseller_approval' => 'nullable|string|max:255',
        'Project_approval' => 'nullable|string|max:255',
        'Contact_approval' => 'nullable|string|max:255',
        'Location_approval' => 'nullable|string|max:255',
        'Emailaddress_approval' => 'nullable|string|max:255',
        'Datestart_approval' => 'nullable|date|max:255',
        'Enduser_approval' => 'nullable|string|max:255',
        'Dateend_approval' => 'nullable|date|max:255',
        'ContactPerson_approval' => 'nullable|string|max:255',
        'Mandays_approval' => 'nullable|string|max:255',
        'Emailaddress2_approval' => 'nullable|string|max:255',
        'Costmanday_approval' => 'nullable|string|max:255',
        'Address_approval' => 'nullable|string|max:255',
        'ProjectCost_approval' => 'nullable|string|max:255',
        'PONumber_approval' => 'nullable|string|max:255',
        'SONumber_approval' => 'nullable|string|max:255',
        'Expenses_approval' => 'nullable|numeric',
        'PaymentStatus_approval' => 'nullable|string|max:255',
        'Margin_approval' => 'nullable|numeric',
        'margin' => 'nullable|boolean',
        'parkedFunds' => 'nullable|boolean',
        'others' => 'nullable|boolean',
        'charged_others' => 'nullable|string|max:255',
        'division1' => 'nullable|string|max:255',
        'division2' => 'nullable|string|max:255',
        'prodLine_approval' => 'nullable|string|max:255',
        'DigiOne' => 'nullable|boolean',
        'MarketingEvent' => 'nullable|boolean',
        'Travel' => 'nullable|boolean',
        'Training' => 'nullable|boolean',
        'Promos' => 'nullable|boolean',
        'Advertising' => 'nullable|boolean',
        'Freight' => 'nullable|boolean',
        'Representation' => 'nullable|boolean',
        'expenses_Others' => 'nullable|boolean',
        'expenses_others_input' => 'nullable|string|max:255',
        'grandTotal' => 'nullable|numeric',
        'projRefID' => 'nullable|numeric',

        'perdiem' => 'nullable',
        'transpo' => 'nullable',
        'accommodation' => 'nullable',
        'miscFee' => 'nullable',
        
    ]);
    $projectRefID = $validated['projRefID'] ?? null;

    try {
        $maxCashAdvanceNumber = tbl_cash_advance_request::where('proj_id', $projectID)->max('group');
        $newCashAdvanceNumber = $maxCashAdvanceNumber ? $maxCashAdvanceNumber + 1 : 1;
        $data = new tbl_cash_advance_request();
        $data->proj_id = $projectID;
        $data->status = 'For Approval';
        $data->project_type = $validated['projectName'] ?? null;
        $data->requested_by = $validated['requestedby_approval'] ?? null;
        $data->requester_email = $validated['requestedby_email'] ?? null;
        $data->date_filed = $validated['fileddate_approval'] ?? null;
        $data->person_implementing = $validated['PersonImplement_approval'] ?? null;
        $data->reseller_name = $validated['Reseller_approval'] ?? null;
        $data->proj_name = $validated['Project_approval'] ?? null;
        $data->reseller_contact = $validated['Contact_approval'] ?? null;
        $data->reseller_location = $validated['Location_approval'] ?? null;
        $data->reseller_email = $validated['Emailaddress_approval'] ?? null;
        $data->date_start = $validated['Datestart_approval'] ?? null;
        $data->enduser_name = $validated['Enduser_approval'] ?? null;
        $data->date_end = $validated['Dateend_approval'] ?? null;
        $data->enduser_contact = $validated['ContactPerson_approval'] ?? null;
        $data->enduser_location = $validated['Address_approval'] ?? null;
        $data->mandays = $validated['Mandays_approval'] ?? null;
        $data->enduser_email = $validated['Emailaddress2_approval'] ?? null;
        $data->cost_manday = $validated['Costmanday_approval'] ?? null;
        $data->proj_cost = $validated['ProjectCost_approval'] ?? null;
        $data->po_number = $validated['PONumber_approval'] ?? null;
        $data->so_number = $validated['SONumber_approval'] ?? null;
        $data->expenses = $validated['Expenses_approval'] ?? null;
        $data->payment_status = $validated['PaymentStatus_approval'] ?? null;
        $data->margin = $validated['Margin_approval'] ?? null;
        $data->charged_to_margin = $validated['margin'] ?? null;
        $data->charged_to_parked_funds = $validated['parkedFunds'] ?? null;
        $data->charged_to_others = $validated['others'] ?? null;
        $data->charged_others_input = $validated['charged_others'] ?? null;
        $data->division = $validated['division1'] ?? null;
        $data->division2 = $validated['division2'] ?? null;
        $data->prod_line = $validated['prodLine_approval'] ?? null;
        $data->expense_DigiOne = $validated['DigiOne'] ?? null;
        $data->expense_marketingEvent = $validated['MarketingEvent'] ?? null;
        $data->expense_travel = $validated['Travel'] ?? null;
        $data->expense_training = $validated['Training'] ?? null;
        $data->expense_promos = $validated['Promos'] ?? null;
        $data->expense_advertising = $validated['Advertising'] ?? null;
        $data->expense_freight = $validated['Freight'] ?? null;
        $data->expense_representation = $validated['Representation'] ?? null;
        $data->expense_others = $validated['expenses_Others'] ?? null;
        $data->expense_others_input = $validated['expenses_others_input'] ?? null;
        $data->grand_total = $validated['grandTotal'] ?? null;
        $data->proj_ref_id = $validated['projRefID'] ?? null;
        $data->group = $newCashAdvanceNumber;
        
        $data->hash = $sharedHash;
        $data->save();


        if ($request->has('perdiem')) {
        
            foreach ($request->input('perdiem') as $item) {
                Log::info('Saving perdiem item', [
                    'item' => $item,
                    'projectID' => $projectID
                ]);
        
                $perdiem = new tbl_per_diem(); 
                $perdiem->perDiem_id = $projectID; 
                $perdiem->perDiem_currency = $item['currency'] ?? null;
                $perdiem->perDiem_rate = $item['rate'] ?? null;
                $perdiem->perDiem_days = $item['days'] ?? null;
                $perdiem->perDiem_pax = $item['pax'] ?? null;
                $perdiem->perDiem_total = $item['total'] ?? null;
                $perdiem->group = $newCashAdvanceNumber;
                $perdiem->proj_ref_id = $projectID;
                $perdiem->hash = $sharedHash;
                $perdiem->save();
            }
        }

            // For Transportation
            if ($request->has('transpo')) {
                // Get the latest number ONCE for the whole batch
            
                foreach ($request->input('transpo') as $item) {
                    $transpo = new tbl_transportation(); 
                    $transpo->transpo_id = $projectID; 
                    $transpo->transpo_date = $item['date'] ?? null;
                    $transpo->transpo_description = $item['itemDesc'] ?? null;
                    $transpo->transpo_from = $item['from'] ?? null;
                    $transpo->transpo_to = $item['to'] ?? null;
                    $transpo->transpo_amount = $item['amount'] ?? null;
                    $transpo->transpo_total = $item['total'] ?? null;
                    $transpo->proj_ref_id = $projectID;
                    $transpo->group = $newCashAdvanceNumber; // Same number for all in this batch
                    $transpo->hash = $sharedHash;
                    $transpo->save();
                }
            }
            

            // For Accommodation
            if ($request->has('accommodation')) {
            
                foreach ($request->input('accommodation') as $item) {
                    $acc = new tbl_accomodation();
                    $acc->accomodation_id = $projectID; 
                    $acc->accom_hotel = $item['hotel'] ?? null;
                    $acc->accom_rate = $item['rate'] ?? null;
                    $acc->accom_rooms = $item['rooms'] ?? null;
                    $acc->accom_nights = $item['nights'] ?? null;
                    $acc->accom_amount = $item['amount'] ?? null;
                    $acc->accom_total = $item['total'] ?? null;
                    $acc->proj_ref_id = $projectID;
                    $acc->group = $newCashAdvanceNumber;
                    $acc->hash = $sharedHash;
                    $acc->save();
                }
            }

            // For Misc Fee
            if ($request->has('miscFee')) {
            
                foreach ($request->input('miscFee') as $item) {
                    $misc = new tbl_misc_fee();
                    $misc->misc_id = $projectID; 
                    $misc->misc_particulars = $item['particular'] ?? null;
                    $misc->misc_pax = $item['pax'] ?? null;
                    $misc->misc_amount = $item['amount'] ?? null;
                    $misc->misc_total = $item['total'] ?? null;
                    $misc->proj_ref_id = $projectID;
                    $misc->group = $newCashAdvanceNumber;
                    $misc->hash = $sharedHash;
                    $misc->save();
                }
            }
            
          $record = tbl_cash_advance_request::where('hash', $sharedHash)
            ->with([
                'per_diem' => fn ($query) => $query->where('hash', $sharedHash)->orderBy('created_at'),
                'transportation' => fn ($query) => $query->where('hash', $sharedHash)->orderBy('created_at'),
                'accommodation' => fn ($query) => $query->where('hash', $sharedHash)->orderBy('created_at'),
                'miscFee' => fn ($query) => $query->where('hash', $sharedHash)->orderBy('created_at'),
            ])
            ->firstOrFail();

             tbl_cash_request_histories::create([
                'proj_ref_id' => $record->proj_ref_id, 
                'action' => 'For Approval',
                'comments' => 'Cash request created by ' . (Auth::user()->name ?? 'Unknown User'),
                'performed_by' => Auth::user()->name ?? 'Unknown User',
                'performed_at' => now(),
            ]);
        $requestUrl = [
            'approvalRequestView'=> route('cash-advance.request.view', ['hash' => $record->hash]),
            'approve' => route('cash-advance.request.approve', ['hash' => $record->hash]),
            'disapprove' => route('cash-advance.request.disapprove', ['hash' => $record->hash]),
        ];

        $lastEmailSent = Cache::get('last_email_sent_' . $record->id);
        
        if (!$lastEmailSent || now()->diffInSeconds($lastEmailSent) >= 3) {
            // Mail::to('ciara_dymosco@msi-ecs.com.ph')
              Mail::to([
                'keem_eslera@msi-ecs.com.ph',
                'ciara_dymosco@msi-ecs.com.ph',
                'gary_delcastillo@msi-ecs.com.ph',
                'sonnie_calimutan@msi-ecs.com.ph',
                'jennie_dionisio@msi-ecs.com.ph',
                'justin_rivera@msi-ecs.com.ph',
                'louie_ladio@msi-ecs.com.ph',
                'maybel_estipular@msi-ecs.com.ph',
                'melvin_manzanares@msi-ecs.com.ph',
                'chux_lunar@msi-ecs.com.ph',
                'rey_fuyonan@msi-ecs.com.ph',
                'ed_recinto@msi-ecs.com.ph',
                'reeree_delosreyes@msi-ecs.com.ph',
                'el_linugo@msi-ecs.com.ph',
                'jay_ballesteros@msi-ecs.com.ph'])
                ->send(new CashAdvanceRequestEmail($record, $requestUrl));
        
            Cache::put('last_email_sent_' . $record->id, now(), 3);
        } else {
            Log::info("Email throttled — recently sent.");
        }        
        
        // Respond with success message
        return response()->json(['message' => 'Saved successfully!'], 200);
    } catch (\Exception $e) {
        // Log the detailed error for debugging purposes
        Log::error('Error saving cash advance: ' . $e->getMessage(), [
            'exception' => $e,
            'trace' => $e->getTraceAsString()
        ]);
        
        // Send a failure response with the error message (you can include the message in development, but keep it generic in production)
        return response()->json([
            'message' => 'Failed to save data',
            'error' => env('APP_DEBUG') ? $e->getMessage() : 'Something went wrong, please try again later.'
        ], 500);
    }
    }

        public function getApprovedCashReq($projectId)
    {
        $approvedAmount = tbl_cash_advance_request::where('proj_id', $projectId)
            ->where('status', 'Approved')
            ->sum('expenses');

        return response()->json(['approved_total' => $approvedAmount]);
    }


        public function print($hash)
    {
         $record = tbl_cash_advance_request::with('project_code')
        ->where('hash', $hash)
        ->firstOrFail();

        $record->load([
            'per_diem' => fn($query) => $query->where('hash', $hash),
            'transportation' => fn($query) => $query->where('hash', $hash),
            'accommodation' => fn($query) => $query->where('hash', $hash),
            'miscFee' => fn($query) => $query->where('hash', $hash),
        ]);

        return view('tab-isupport-service.cash-advance-request.print', compact('record'));
    }  
      public function getCashRefNo(Request $request)
    {
        $projectId = $request->input('projectId');
        $projectIds = is_array($projectId) ? $projectId : [$projectId];

        $userEmail = Auth::user()->email;

        $allowedEmails = $this->getAllowedEmails();

        if (in_array($userEmail, $allowedEmails)) {
            $getCashRefNo = tbl_cash_advance_request::whereIn('proj_id', $projectIds)
                ->orderBy('group', 'desc')
                ->get(['proj_ref_id', 'hash']);
        } else {
            $getCashRefNo = tbl_cash_advance_request::whereIn('proj_id', $projectIds)
                ->where('requester_email', $userEmail)
                ->orderBy('group', 'desc')
                ->get(['proj_ref_id', 'hash']);
        }

        $data = $getCashRefNo->map(function ($record) {
            return [
                'proj_ref_id' => $record->proj_ref_id,
                'hash_link' => route('cash-advance.request.view', ['hash' => $record->hash]),
            ];
        });

        return response()->json($data);
    }

    private function getAllowedEmails()
    {
        return [
            'ciara_dymosco@msi-ecs.com.ph',
            'keem_eslera@msi-ecs.com.ph',
            'gary_delcastillo@msi-ecs.com.ph',
            'sonnie_calimutan@msi-ecs.com.ph',
            'jennie_dionisio@msi-ecs.com.ph',
            'justin_rivera@msi-ecs.com.ph',
            'louie_ladio@msi-ecs.com.ph',
            'maybel_estipular@msi-ecs.com.ph',
            'melvin_manzanares@msi-ecs.com.ph',
            'chux_lunar@msi-ecs.com.ph',
            'rey_fuyonan@msi-ecs.com.ph',
            'ed_recinto@msi-ecs.com.ph',
            'reeree_delosreyes@msi-ecs.com.ph',
            'el_linugo@msi-ecs.com.ph',
            'jay_ballesteros@msi-ecs.com.ph'
        ];
    }

        public function cashRequestLogsIndex()
    {
        $ldapUsername = Auth::user()->email;
        $user = Auth::user();

        // Transform the email for LDAP
        $ldapUsername = strtolower(substr($ldapUsername, 0, strpos($ldapUsername, '@')));
        Log::info('Transformed email for LDAP search: ' . $ldapUsername);

        // Fetch LDAP info
        $ldapEngineer = LDAPEngineer::fetchUserFromLDAP($ldapUsername);

        if (!$ldapEngineer) {
            Log::info('Setting default values for LDAP user.');
            $ldapEngineer = (object) ['email' => ''];
        }

        // Determine allowed emails logic
        $allowedEmails = $this->getAllowedEmails();
        $currentUserEmail = Auth::user()->email;

        $query = tbl_cash_advance_request::select(
            'proj_id',
            'hash',
            'project_type',
            'date_filed',
            'status',
            'proj_name',
            'requested_by',
            'approver_name',
            'created_at',
            'proj_ref_id'
        );

        // ✅ If NOT allowed, filter by requested_by == current user's name
        if (!in_array(strtolower($currentUserEmail), array_map('strtolower', $allowedEmails))) {
            $query->where('requested_by', Auth::user()->name);
        }

        $cashRequests = $query->orderByRaw("created_at DESC")->get();

        // Build hash links
        foreach ($cashRequests as $request) {
            $request->hash_link = route('cash-advance.request.view', ['hash' => $request->hash]);
        }

        return view('tab-isupport-service.cash-request-logs.index', compact('cashRequests', 'ldapEngineer'));
    }


            public function cashRequestLogsData($projRefId)
        {
            Log::info("Fetching histories for proj_ref_id: {$projRefId}");
            
            $cashRequests = tbl_cash_request_histories::select(
                'proj_ref_id',
                'action',
                'comments',
                'performed_by',
                'performed_at'
            )
            ->where('proj_ref_id', $projRefId)  
            ->orderByRaw("performed_at DESC")
            ->get()
            ->map(function ($history) {
                $history->performed_at_formatted = $history->performed_at 
                    ? Carbon::parse($history->performed_at)->format('M d, Y h:i A')
                    : null;
                return $history;
            });

            Log::info("Histories fetched:", $cashRequests->toArray());

            return response()->json($cashRequests);
        }

                public function getStatus($hash)
        {
            $record = tbl_cash_advance_request::where('hash', $hash)->firstOrFail();

            return response()->json([
                'status' => $record->status,
            ]);
        }

        public function edit(string $hash)
        {
            $projectInfo = tbl_cash_advance_request::with([
            'per_diem', 'transportation', 'accommodation', 'miscFee'
            ])
            ->where('hash', $hash)
            ->orderByDesc('group')
            ->firstOrFail();

            $latestCashStatus = $projectInfo->status;

            if ($latestCashStatus === 'For Approval') {
                return view('tab-isupport-service.cash-advance-request.already_requested', compact('projectInfo'));
            }

            if (in_array($latestCashStatus, ['Approved', 'Disapproved'])) {
                return redirect()->back()->with('error', 'Cannot edit approved or disapproved request.');
            }

            return view('tab-isupport-service.cash-advance-request.editRequest', compact('projectInfo'));
        }

                public function getCashAdvanceData($hash)
        {
            
            $record = tbl_cash_advance_request::with([
                'filtered_per_diem',
                'filtered_transportation',
                'filtered_accommodation',
                'filtered_misc_fee'
            ])->where('hash', $hash)->first();

            if (!$record) {
                return response()->json(['message' => 'Record not found'], 404);
            }
            Log::info('Loaded perdiem rows:', [$record->per_diem]);
            return response()->json([
                'projectInfo'     => $record,
                'perdiem'         => $record->filtered_per_diem ?? [],
                'transportation'  => $record->filtered_transportation ?? [],
                'accommodation'   => $record->filtered_accommodation ?? [],
                'miscFee'         => $record->filtered_misc_fee ?? [],
            ]);
        }

        public function updateCashRequest(Request $request, $hash)
    {
        $cashAdvance = tbl_cash_advance_request::where('hash', $hash)->firstOrFail();

        $proj_ref_id = $request->input('projRefID');
        if (!$proj_ref_id) {
            return response()->json(['message' => 'Project reference ID is required'], 400);
        }
        $hash = $request->input('hash');
        if (!$hash) {
            return response()->json(['message' => 'Hash is required'], 400);
        }
        tbl_cash_advance_request::where('hash', $hash)
        ->where('group', $cashAdvance->group)
        ->where('proj_ref_id', $proj_ref_id)
        ->increment('tries');

        logger("Updating tries for hash: " . $hash);
        logger("group value: " . $cashAdvance->group);
        logger("New tries value: " . $cashAdvance->tries);
    
       tbl_cash_advance_request::where('hash', $hash)->update([
            'status'                 => $request->input('status'),
            'proj_name'              => $request->input('projectName'),
            'grand_total'            => $request->input('grandTotal'),
            'requested_by'           => $request->input('requestedby_approval'),
            'date_filed'             => $request->input('fileddate_approval'),
            'person_implementing'    => $request->input('PersonImplement_approval'),
            'reseller_name'          => $request->input('Reseller_approval'),
            'reseller_contact'       => $request->input('Contact_approval'),
            'reseller_location'      => $request->input('Location_approval'),
            'reseller_email'         => $request->input('Emailaddress_approval'),
            'date_start'             => $request->input('Datestart_approval'),
            'enduser_name'           => $request->input('Enduser_approval'),
            'date_end'               => $request->input('Dateend_approval'),
            'enduser_contact'        => $request->input('ContactPerson_approval'),
            'mandays'                => $request->input('Mandays_approval'),
            'enduser_email'          => $request->input('Emailaddress2_approval'),
            'cost_manday'            => $request->input('Costmanday_approval'),
            'enduser_location'       => $request->input('Address_approval'),
            'proj_cost'              => $request->input('ProjectCost_approval'),
            'po_number'              => $request->input('PONumber_approval'),
            'so_number'              => $request->input('SONumber_approval'),
            'expenses'               => $request->input('Expenses_approval'),
            'payment_status'         => $request->input('PaymentStatus_approval'),
            'margin'                 => $request->input('Margin_approval'),
            'charged_to_margin'      => $request->input('margin') ?? 0,
            'charged_to_parked_funds'=> $request->input('parkedFunds') ?? 0,
            'charged_to_others'      => $request->input('others') ?? 0,
            'charged_others_input'   => $request->input('charged_others'),
            'division'               => $request->input('division1'),
            'division2'              => $request->input('division2'),
            'prod_line'              => $request->input('prodLine_approval'),
            'expense_DigiOne'        => $request->input('DigiOne') ?? 0,
            'expense_marketingEvent' => $request->input('MarketingEvent') ?? 0,
            'expense_travel'         => $request->input('Travel') ?? 0,
            'expense_training'       => $request->input('Training') ?? 0,
            'expense_promos'         => $request->input('Promos') ?? 0,
            'expense_advertising'    => $request->input('Advertising') ?? 0,
            'expense_freight'        => $request->input('Freight') ?? 0,
            'expense_representation' => $request->input('Representation') ?? 0,
            'expense_others'         => $request->input('expenses_Others') ?? 0,
            'expense_others_input'   => $request->input('expenses_others_input'),
        ]);

        $cashAdvance->per_diem()
        ->where('hash', $request->input('hash'))
        ->where('group', $cashAdvance->group)
        ->delete();

        foreach ($request->input('perdiem', []) as $item) {
            $cashAdvance->per_diem()->create([
                'perDiem_currency' => $item['currency'],
                'perDiem_rate'     => $item['rate'],
                'perDiem_days'     => $item['days'],
                'perDiem_pax'      => $item['pax'],
                'perDiem_total'    => $item['total'],
                'proj_ref_id'      => $cashAdvance->proj_ref_id, // or $request->projRefID
                'hash'             => $request->input('hash'),
                'group'            => $cashAdvance->group, 
            ]);
        }

        $cashAdvance->transportation()
        ->where('hash', $request->input('hash'))
        ->where('group', $cashAdvance->group)
        ->delete();

        foreach ($request->input('transpo', []) as $item) {
            $cashAdvance->transportation()->create([
                'transpo_date'     => $item['date'] ?? '',
                'transpo_description' => $item['itemDesc'] ?? '',
                'transpo_from'     => $item['from'] ?? '',
                'transpo_to'       => $item['to'] ?? '',
                'transpo_amount'   => $item['amount'] ?? null,
                'transpo_total'    => $item['total'] ?? null,
                'proj_ref_id'      => $cashAdvance->proj_ref_id, // or $request->projRefID
                'hash'             => $request->input('hash'),
                'group'            => $cashAdvance->group, 
            ]);
        }

        $cashAdvance->accommodation()
        ->where('hash', $request->input('hash'))
        ->where('group', $cashAdvance->group)
        ->delete();

        foreach ($request->input('accommodation', []) as $item) {
            $cashAdvance->accommodation()->create([
                'accom_hotel'  => $item['hotel'] ?? '',
                'accom_rate'   => $item['rate'] ?? null,
                'accom_rooms'  => $item['rooms'] ?? null,
                'accom_nights' => $item['nights'] ?? null,
                'accom_amount' => $item['amount'] ?? null,
                'accom_total'  => $item['total'] ?? null,
                'proj_ref_id'      => $cashAdvance->proj_ref_id, // or $request->projRefID
                'hash'             => $request->input('hash'),
                'group'            => $cashAdvance->group, 
            ]);
        }

        $cashAdvance->miscFee()
        ->where('hash', $request->input('hash'))
        ->where('group', $cashAdvance->group)
        ->delete();

        foreach ($request->input('miscFee', []) as $item) {
            $cashAdvance->miscFee()->create([
                'misc_particulars' => $item['particular'] ?? '',
                'misc_pax'        => $item['pax'] ?? null,
                'misc_amount'     => $item['amount'] ?? null,
                'misc_total'      => $item['total'] ?? null,
                'proj_ref_id'      => $cashAdvance->proj_ref_id, // or $request->projRefID
                'hash'             => $request->input('hash'),
                'group'            => $cashAdvance->group, 
            ]);
        }

          tbl_cash_request_histories::create([
                'proj_ref_id' => $cashAdvance->proj_ref_id, 
                'action' => 'For Approval',
                'comments' => 'Cash request updated by ' . (Auth::user()->name ?? 'Unknown User'),
                'performed_by' => Auth::user()->name ?? 'Unknown User',
                'performed_at' => now(),
            ]);

              $cashAdvance = tbl_cash_advance_request::where('hash', $hash)
                ->with([
                'per_diem' => fn ($query) => $query->where('hash', $hash)->orderBy('created_at'),
                'transportation' => fn ($query) => $query->where('hash', $hash)->orderBy('created_at'),
                'accommodation' => fn ($query) => $query->where('hash', $hash)->orderBy('created_at'),
                'miscFee' => fn ($query) => $query->where('hash', $hash)->orderBy('created_at'),
                ])
             ->firstOrFail();

         $requestUrl = [
            'approvalRequestView'=> route('cash-advance.request.view', ['hash' => $cashAdvance->hash]),
            'approve' => route('cash-advance.request.approve', ['hash' => $cashAdvance->hash]),
            'disapprove' => route('cash-advance.request.disapprove', ['hash' => $cashAdvance->hash]),
        ];

        $lastEmailSent = Cache::get('last_email_sent_' . $cashAdvance->id);

        if (!$lastEmailSent || now()->diffInSeconds($lastEmailSent) >= 3) {
            // Mail::to('ciara_dymosco@msi-ecs.com.ph')
              Mail::to([
                'keem_eslera@msi-ecs.com.ph',
                'ciara_dymosco@msi-ecs.com.ph',
                'gary_delcastillo@msi-ecs.com.ph',
                'sonnie_calimutan@msi-ecs.com.ph',
                'jennie_dionisio@msi-ecs.com.ph',
                'justin_rivera@msi-ecs.com.ph',
                'louie_ladio@msi-ecs.com.ph',
                'maybel_estipular@msi-ecs.com.ph',
                'melvin_manzanares@msi-ecs.com.ph',
                'chux_lunar@msi-ecs.com.ph',
                'rey_fuyonan@msi-ecs.com.ph',
                'ed_recinto@msi-ecs.com.ph',
                'reeree_delosreyes@msi-ecs.com.ph',
                'el_linugo@msi-ecs.com.ph',
                'jay_ballesteros@msi-ecs.com.ph'])
                ->send(new CashAdvanceRequestUpdatedEmail($cashAdvance, $requestUrl));

            Cache::put('last_email_sent_' . $cashAdvance->id, now(), 3);
        } else {
            Log::info("Email throttled — recently sent.");
        }        


        return response()->json(['message' => 'Cash advance request updated successfully.']);
    }
}

