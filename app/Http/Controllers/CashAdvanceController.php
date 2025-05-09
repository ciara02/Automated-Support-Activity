<?php

namespace App\Http\Controllers;

use App\Models\LDAPEngineer;
use App\Models\tbl_project_list;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CashAdvanceController extends Controller
{
    public function showRequestForm(Request $request)
    {
        $projectID = $request->query('projectID');

        $projectInfo = tbl_project_list::with('cashAdvance', 'financial_status')
            ->where('id', $projectID)
            ->first(); // since you're expecting only one project
        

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

}
