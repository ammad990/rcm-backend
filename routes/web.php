<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\WEB\TestMails;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//Route::get('/report/ar-aging', 'API\ReportController@getARAging');
//Route::group(['namespace' => 'WEB'], function () {
//    Route::get('/mail', [TestMails::class, 'statistics']);
//});

Route::get('/', function () {
    return abort(404);
//    return view('welcome');
});


//Auth::routes();

// Route::get('/emails/due-date', [TestMails::class, 'dueDate']);
