<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\tbl_project_list;

use Yajra\DataTables\Facades\DataTables;

class homecontroller extends Controller
{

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

    public function newproj()
    {

        $asaNumber = $this->generateASAnumber();

<<<<<<< Updated upstream
        return view('NewProject', compact('asaNumber'));
    }

    public function backtohomepage()
    {
        return view('Activity_Report');
    }

    
    //////////////////////////////// Report Analysis Dashboard /////////////////////////////////
    
    public function report_blade()
    {
        $projects = tbl_project_list::select('proj_code')->get();
        return view('Report_Analysis', compact('projects'));

        // return view('Report_Analysis');
    }

    public function point_System()
    {
        return view('point_System.meritdemeritview');
    }

    public function md_form()
    {
        return view('point_System.newmdform');
    }


 
=======
        return view('NewProject' , compact('asaNumber'));
}


    // public function quick_add_activity(){

    // $asaNumber = $this->generateASAnumber();

    // // return view('Activity_Report' , compact('asaNumber'));

    // return response()->json(['asaNumber' => $asaNumber]);

    // }


>>>>>>> Stashed changes
}
