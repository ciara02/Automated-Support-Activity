<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmailSender;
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


    //////////////////// Dummy Test //////////////////////////////////

    public function storeData(Request $request)
    {
        $request->session()->put('reportData', $request->input('reportData'));
        return response()->json(['success' => true]);
    }

    public function template(Request $request)
    {
        $data = json_decode($request->session()->get('reportData'), true);
        return view('EmailTemplate.Act-Report-Email-Forward')->with('data', $data);
    }

    public function sendEmail(Request $request)
    {
      
        $data = json_decode($request->input('data'), true);
        $email = $request->input('email');

        // Logic to send email
        Mail::to($email)->send(new EmailSenderDummy($data));

        return redirect()->back()->with('success', 'Email sent successfully.');
    }

}
