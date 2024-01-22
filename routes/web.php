<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\logincontroller;
use App\Http\Controllers\AzureController;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Controllers\crud_controller;
use App\Http\Controllers\homecontroller;


    Route::get('/', [AzureController::class, 'handleRedirect'])->name('azure-auth');

    Route::get('login/azure/callback', [AzureController::class, 'handleCallBack']);
    Route::get('/getlogout', [AzureController::class, 'logout'])->name('get_logout');



    // Template //
    Route::get('/layout', [logincontroller::class, 'template'])->name('template');

    // Logo Redirect to main page //
    Route::get('/backtohomepage', [homecontroller::class, 'backtohomepage'])->name('back.homepage');

    /////////// Activity Reports Routes ///////////////////
    Route::get('/get-all-reports', [crud_controller::class, 'getAllReports'])->name('getreports');

    Route::get('/Newproject', [homecontroller::class, 'newproj'])->name('new_project');

<<<<<<< Updated upstream
=======
    // Route::get('/quick_addActivity', [homecontroller::class, 'quick_add_activity'])->name('quick_addActivity');


>>>>>>> Stashed changes
    Route::get('/getprojectname', [crud_controller::class, 'getprojectname'])->name('get_projectname');

    Route::get('/get-engineers', [crud_controller::class, 'engineers']);

    Route::get('/get-time', [crud_controller::class, 'getTime']);

    Route::get('/Activity_Report/{engineername?}', [crud_controller::class, 'print'])->name('print_act_report');

    /////////// REPORT ///////////////////////////////////

    Route::get('/reports', [homecontroller::class, 'report_blade'])->name('report.dashboard');

    Route::get('point_System/meritdemeritview', [homecontroller::class, 'point_System'])->name('point_System.meritdemeritview');

    Route::get('point_System/newmdform', [homecontroller::class, 'md_form'])->name('point_System.newmdform');



