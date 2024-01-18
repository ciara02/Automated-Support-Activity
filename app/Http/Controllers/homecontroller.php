<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

use Yajra\DataTables\Facades\DataTables;

class homecontroller extends Controller
{

    // public function displayUser(){

    //     $azure_user = Auth::User()->name;

    //     return view ('Activity_Report', compact('azure_user'));
    // }

    // public function display(Request $request)
    // {
    //     if ($request->ajax()) {
    //         $data = User::latest()->get();
    //         return Datatables::of($data)
    //                 ->addIndexColumn()
    //                 ->addColumn('action', function($row){
   
    //                        $btn = '<a href="javascript:void(0)" class="edit btn btn-primary btn-sm">View</a>';
     
    //                         return $btn;
    //                 })
    //                 ->rawColumns(['action'])
    //                 ->make(true);
    //     }
      
    //     return view('users');
    // }


    public function generateASAnumber()
{
    // Get current date
    $currentDate = now();
    $formattedDate = $currentDate->format('Ymd');

    // Generate random 5-digit number
    $randomNumber = str_pad(mt_rand(1, 99999), 6, '0', STR_PAD_LEFT);

    // Combine date and random number to create the ASA number
    $asaNumber = $formattedDate . '-' . $randomNumber;

    return $asaNumber;
}

    public function newproj(){

        $asaNumber = $this->generateASAnumber();

        return view('NewProject' , compact('asaNumber'));
}

public function point_System(){

   

    return view('point_System.meritdemeritview');
}

public function md_form(){

    return view('point_System.newmdform');
}
}
