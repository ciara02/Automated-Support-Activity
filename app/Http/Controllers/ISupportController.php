<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ISupportController extends Controller
{
    public function implementationIndex() {
        return view('tab-isupport-service.implementation.index');
    }
}
