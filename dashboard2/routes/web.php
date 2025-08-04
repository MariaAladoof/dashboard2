<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\chartsController;
use App\Http\Controllers\signinController;
use App\Http\Controllers\signupController;
use App\Http\Controllers\alertsControllor;
use App\Http\Controllers\blankControllor;
use App\Http\Controllers\buttonsControllor;
use App\Http\Controllers\cardsControllor;
use App\Http\Controllers\formInputesControllor;
use App\Http\Controllers\generalControllor;
use App\Http\Controllers\gridControllor;
use App\Http\Controllers\iconsFeatherControllor;
use App\Http\Controllers\indexControllor;
use App\Http\Controllers\invoiceControllor;
use App\Http\Controllers\mapsgoogleControllor;
use App\Http\Controllers\profileControllor;
use App\Http\Controllers\settingsControllor;
use App\Http\Controllers\typographyControllor;

//use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/charts',[chartsController::class,'charts'])->name('charts');
Route::get('/signin',[signinController::class,'signin'])->name('signin');
Route::get('/signup',[signupController::class,'signup'])->name('signup');
Route::get('/alert',[alertsControllor::class,'alert'])->name('alert');
Route::get('/blank',[blankControllor::class,'blank'])->name('blank');
Route::get('/button',[buttonsControllor::class,'button'])->name('button');
Route::get('/card',[cardsControllor::class,'card'])->name('card');
Route::get('/inpute',[formInputesControllor::class,'formInpute'])->name('inpute');
Route::get('/general',[generalControllor::class,'generals'])->name('general');
Route::get('/grid',[gridControllor::class,'grid'])->name('grid');
Route::get('/iconsfeather',[iconsFeatherControllor::class,'icons'])->name('iconsfeather');
Route::get('/index',[indexControllor::class,'index'])->name('index');
Route::get('/invoice',[invoiceControllor::class,'invoice'])->name('invoice');
Route::get('/maps',[mapsgoogleControllor::class,'maps'])->name('maps');
Route::get('/profile',[profileControllor::class,'profile'])->name('profile');
Route::get('/setting',[ settingsControllor::class,'setting'])->name('setting');
Route::get('/typography',[typographyControllor::class,'typography'])->name('typography');