<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

use App\Http\Controllers\crud_controller;

class AzureController extends Controller
{
    public function handleRedirect()
    {

        return Socialite::driver('azure')->redirect();
    }

    public function handleCallBack()
    {
        // Check if the user is already authenticated
        if (Auth::check()) {
            // return view('Activity_Report');
            return redirect()->route('tab-activity.index');
        }

        try {
            $azure_user = Socialite::with('azure')->stateless()->user();
            $user = User::where('email', '=', $azure_user->email)->first();

            if (!$user) {
                $new_user = User::create([
                    'name' => $azure_user->getName(),
                    'email' => $azure_user->getEmail(),
                    'azure_id' => $azure_user->getId()
                ]);

                Auth::login($new_user);
                // return view('Activity_Report');
                return redirect()->route('tab-activity.index');
            } else {
                Auth::login($user);
                // return view('Activity_Report');
                return redirect()->route('tab-activity.index');
            }



            // $view = view('Activity_Report');

            // // Return the view instance
            //  return $view;

        } catch (\Throwable $th) {
            Log::error('Azure Callback Error: ' . $th->getMessage());
            dd('Something went wrong!' . $th->getMessage());
        }
    }

    public function logout(Request $request)
    {
        Auth::guard()->logout();
        $request->session()->flush();
        $azureLogoutUrl = Socialite::driver('azure')->getLogoutUrl(route('azure-auth'));
        // return redirect($azureLogoutUrl);
        return view('tab-login.login');
    }
}
