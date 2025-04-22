<?php

namespace App\Http\Controllers;

use App\Models\LDAPEngineer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CashAdvanceController extends Controller
{
    public function showRequestForm()
{
    $ldapUsername = Auth::user()->email;

    // Transform the email to match LDAP format (if needed)
    $ldapUsername = strtolower(substr($ldapUsername, 0, strpos($ldapUsername, '@')));

    $ldapEngineer = LDAPEngineer::fetchUserFromLDAP($ldapUsername);
  if (!$ldapEngineer) {
        Log::info('Setting default values for LDAP user.');
        $ldapEngineer = (object) ['email' => ''];
    }

    return view('tab-isupport-service.cash-advance-request.index' , compact('ldapEngineer')); // assumes you have resources/views/cashadvance/request.blade.php
}

}
