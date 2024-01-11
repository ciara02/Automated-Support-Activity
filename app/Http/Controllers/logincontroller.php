<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ASA;

class logincontroller extends Controller
{

    // //Login Controller for Login Display
    // public function index(){
    //     return view ('login');
    // }

    // //Login Form Validation And redirection to Activity Report upon completion
    // public function login(Request $request){
    //     $validateData = $request->validate([
    //         'username' => ['required', 'string', 'regex:/^(?!.*@msi\-ecs\.com\.ph).*$/']
    //     ], [
    //         'username.regex' => 'The username must not contain "@msi-ecs.com.ph".',
    //     ]);
    //     return redirect('Activity_Report');
    // }

    //Login Controller for  Activity Report Display

    // public function Activity_Report(Request $request){

    //     return view ('Activity_Report');

    // }

    //Template Controller
    public function template(){
        return view ('layouts.base');
    }

  
}
