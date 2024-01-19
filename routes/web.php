<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\logincontroller;
use App\Http\Controllers\AzureController;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Controllers\crud_controller;
use App\Http\Controllers\homecontroller;


Route::get('/', [AzureController::class, 'handleRedirect'])->name('azure-auth');
// Route::get('login/azure/callback', [AzureController::class, 'handleCallBack']);
Route::get('login/azure/callback', [AzureController::class, 'handleCallBack']);


// /* Get Route for Login User  */
// Route::get('/', [logincontroller::class, 'index'])->name('acc.index');

//  /* Post Route for Login User  */
// Route::post('/signIn', [logincontroller::class, 'login'])->name('acclogin.index');


Route::get('/getlogout', [AzureController::class, 'logout'])->name('get_logout');

/* Get Route for Activity Report Dashboard  */
// Route::get('/Activity_Report',[logincontroller::class, 'Activity_Report'])->name('ActReports');

/* Template */
Route::get('/layout', [logincontroller::class, 'template'])->name('template');

// Route::get('/users', [homecontroller::class, 'display'])->name('user.display');

Route::get('/get-all-reports', [crud_controller::class, 'getAllReports'])->name('getreports');

Route::get('/Newproject', [homecontroller::class, 'newproj'])->name('new_project');

    // Route::get('/quick_addActivity', [homecontroller::class, 'quick_add_activity'])->name('quick_addActivity');


Route::get('/getprojectname', [crud_controller::class, 'getprojectname'])->name('get_projectname');

Route::get('/get-engineers', [crud_controller::class, 'engineers']);


Route::get('/get-time', [crud_controller::class, 'getTime']);


Route::get('/Activity_Report/{engineername?}', [crud_controller::class, 'print'])->name('print_act_report');