<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmailSender;
use App\Mail\SendtoClient;
use App\Models\tbl_activityAcceptanceApproval;
use App\Models\tbl_activityAcceptance;
use Illuminate\Support\Str;
use App\Models\tbl_activityReport;
use Illuminate\Support\Facades\Log;
use App\Mail\EmailSenderDummy;

class EmailSendingController extends Controller
{

    public function ForwardtoEmail(Request $request)
    {

        $data = json_decode($request->input('reportData'), true);


        $emailsTo = array_filter($data['sendTo'], function ($email) {
            return filter_var($email, FILTER_VALIDATE_EMAIL);
        });

        $cc = array_filter($data['sendCC'], function ($email) {
            return filter_var($email, FILTER_VALIDATE_EMAIL);
        });

        $bcc = array_filter($data['sendBCC'], function ($email) {
            return filter_var($email, FILTER_VALIDATE_EMAIL);
        });


        $subject = $data['sendSubject'];
        $message = $data['sendMessage'];

        try {

            // Create a new email instance
            $email = new EmailSender($data, $subject, $message);

            // Send the email to multiple recipients
            $mail = Mail::to($emailsTo);
            if (!empty($cc)) {
                $mail->cc($cc);
            }
            if (!empty($bcc)) {
                $mail->bcc($bcc);
            }
            $mail->send($email);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function SendtoClient(Request $request)
{
    try {
        // Decode the JSON data
        $Act_CompletionData = json_decode($request->input('CompletionData'), true);

        // Ensure the data is not null and contains the expected keys
        if (is_null($Act_CompletionData) || !isset($Act_CompletionData['ApproverEmail'])) {
            throw new \Exception('Invalid completion data.');
        }

        // Validate the email addresses
        $emailsTo = array_filter((array)$Act_CompletionData['ApproverEmail'], function ($email) {
            return filter_var($email, FILTER_VALIDATE_EMAIL);
        });

        // Ensure there are valid emails
        if (empty($emailsTo)) {
            throw new \Exception('No valid email addresses found.');
        }


        $ApprovalReferenceNumber = $Act_CompletionData['approval_refno'];

        $getApprovalId = tbl_activityReport::leftJoin('tbl_activityAcceptance', 'tbl_activityReport.ar_id', '=', 'tbl_activityAcceptance.aa_activity_report')
            ->leftJoin('tbl_activityAcceptanceApproval', 'tbl_activityAcceptance.aa_id', '=', 'tbl_activityAcceptanceApproval.aaa_activityAcceptance')
            ->select('tbl_activityAcceptanceApproval.aaa_activityAcceptance')
            ->where('tbl_activityReport.ar_refNo', '=', $ApprovalReferenceNumber)
            ->first();


        if ($getApprovalId) {
            $aaa_activityAcceptance = $getApprovalId->aaa_activityAcceptance;
        } else {
            abort(500, 'Failed to retrieve the aa_activity_report .');
        }

        $randomHash = (string) Str::random(64); // Cast as string


foreach ($emailsTo as $index => $email) {

     // Retrieve or create a new instance for each approver
     $activityAcceptanceApproval = tbl_activityAcceptanceApproval::firstOrNew(
        ['aaa_activityAcceptance' => $aaa_activityAcceptance, 'aaa_email' => $email]
    );
    $activityAcceptanceApproval->aaa_status = "FOR APPROVAL";
    $activityAcceptanceApproval->aaa_link_hash = $randomHash;
    $activityAcceptanceApproval->save();


    $individualData = $Act_CompletionData;
    $individualData['ApproverName'] = $Act_CompletionData['ApproverName'][$index];
    $individualData['ApproverEmail'] = $email;
    $individualData['CompanyName'] = $Act_CompletionData['CompanyName'][$index];
    $individualData['Position'] = $Act_CompletionData['Position'][$index];

    // Create a new email instance
    $emailInstance = new SendtoClient($individualData, $randomHash);

    // Send the email to the current approver
    Mail::to($email)->send($emailInstance);
}
        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()]);
    }
}



    public function SendforPendingActivityAcceptance(Request $request)
    {
        try {
            $StoreData = $request->input('StoreData');

            ////////////////// Store Data to tbl_activityAcceptance///////////////////////
            $AcceptanceCreatedBy = $StoreData['CreatedBy'];
            $AcceptanceCreatedDate = $StoreData['CreatedDateTime'];
            $AcceptanceReportId = $StoreData['Ar_id'];


            $activityAcceptance = new tbl_activityAcceptance();
            $activityAcceptance->aa_activity_report = $AcceptanceReportId;
            $activityAcceptance->aa_created_by = $AcceptanceCreatedBy;
            $activityAcceptance->aa_date_created = $AcceptanceCreatedDate;
            $activityAcceptance->aa_status = 1;
            $activityAcceptance->save();

            $aa_id = $activityAcceptance->aa_id;

            // Check if aa_id has a value
            if (!$aa_id) {
                abort(500, 'Failed to retrieve the generated ID for activity acceptance.');
            }

            ////////////////// Store Data to tbl_activityAcceptanceApproval ///////////////////////
            $Emails = $StoreData['Email'];
            $Names = $StoreData['Name'];
            $ApproverCompanyNames = $StoreData['ApproverCompanyName'];
            $ApproverPositions = $StoreData['ApproverPosition'];

            // $activityAcceptanceApproval = new tbl_activityAcceptanceApproval();

            // $activityAcceptanceApproval->aaa_activityAcceptance = $aa_id;
            // $activityAcceptanceApproval->aaa_email = $Email;
            // $activityAcceptanceApproval->aaa_name = $Name;
            // $activityAcceptanceApproval->aaa_company = $ApproverCompanyName;
            // $activityAcceptanceApproval->aaa_position = $ApproverPosition;
            // $activityAcceptanceApproval->aaa_status = "PENDING";

            // $activityAcceptanceApproval->save();

               // Loop through each approver and save their data
        foreach ($Emails as $index => $Email) {
            $activityAcceptanceApproval = new tbl_activityAcceptanceApproval();
            $activityAcceptanceApproval->aaa_activityAcceptance = $aa_id;
            $activityAcceptanceApproval->aaa_email = $Email;
            $activityAcceptanceApproval->aaa_name = $Names[$index];
            $activityAcceptanceApproval->aaa_company = $ApproverCompanyNames[$index];
            $activityAcceptanceApproval->aaa_position = $ApproverPositions[$index];
            $activityAcceptanceApproval->aaa_status = "PENDING";
            $activityAcceptanceApproval->save();
        }

            return response()->json([
                'success' => true,
                'message' => 'Successfully inside the Acceptance method!',
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()]);
        }
    }

    public function approve(Request $request, $hash)
    {
        // Find the approval record based on aaa_link_hash
        $approvalRecord = tbl_activityAcceptanceApproval::where('aaa_link_hash', $hash)->first();

        // Check if a record was found
        if (!$approvalRecord) {

            return response()->json(['message' => 'Approval not found'], 404);
        }

        // Update the aaa_status to "APPROVED"
        $approvalRecord->aaa_status = "APPROVED";
        $approvalRecord->save();

        return response()->json(['message' => 'Activity approved successfully']);
    }
}
