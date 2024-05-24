<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\EmailSender;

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
        return view('EmailTemplate.Act-Report-Email-Forward')->with('data', $data);
    }

    // public function sendEmail(Request $request)
    // {
    //     // Validate the email input
    //     $request->validate([
    //         'email' => 'required|email'
    //     ]);

    //     // Retrieve the data you need to send
    //     $data = $request->input('data');

    //     // Send the email
    //     Mail::to($request->email)->send(new EmailSender($data));

    //     return back()->with('success', 'Email sent successfully!');
    // }

    public function sendEmail(Request $request)
    {
        // $data = $request->input('data');
        $data = json_decode($request->input('data'), true);
        $email = $request->input('email');

        // Logic to send email
        Mail::to($email)->send(new EmailSender($data));

        return redirect()->back()->with('success', 'Email sent successfully.');
    }
}
