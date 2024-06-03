<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmailSender;
use App\Mail\SendtoClient;
use App\Mail\EmailSenderDummy;

class EmailSendingController extends Controller
{

    public function ForwardtoEmail (Request $request){

        $data = json_decode($request->input('reportData'), true);


        $emailsTo = array_filter($data['sendTo'], function($email) {
            return filter_var($email, FILTER_VALIDATE_EMAIL);
        });
    
        $cc = array_filter($data['sendCC'], function($email) {
            return filter_var($email, FILTER_VALIDATE_EMAIL);
        });
    
        $bcc = array_filter($data['sendBCC'], function($email) {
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
        $emailsTo = array_filter($Act_CompletionData['ApproverEmail'], function($email) {
            return filter_var($email, FILTER_VALIDATE_EMAIL);
        });

        // Ensure there are valid emails
        if (empty($emailsTo)) {
            throw new \Exception('No valid email addresses found.');
        }

        // Create a new email instance
        $email = new SendtoClient($Act_CompletionData);

        // Send the email to multiple recipients
        Mail::to($emailsTo)->send($email);

        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'error' => $e->getMessage()]);
    }
}


}
