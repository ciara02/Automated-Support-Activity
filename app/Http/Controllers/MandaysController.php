<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MandaysController extends Controller
{
    

    public function index(){

            return view ('tab-manday.index');

    }
}
