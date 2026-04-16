<?php

use App\Http\Controllers\AboutIconController;
use App\Http\Controllers\AboutSkill;
use App\Http\Controllers\BannerIconController;
use App\Http\Controllers\CvController;
// use App\Http\Controllers\ContactMassageController;
use App\Http\Controllers\FirstAnimitionController;
use App\Http\Controllers\FooterIconCotroller;
// use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\LogoController;
use App\Http\Controllers\UserMeeController;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\suppliercontroller;
use Illuminate\Support\Facades\Route;







// use App\Http\Controllers\Auth\SocialLoginController;
// use Laravel\Socialite\Facades\Socialite;

// Google Login
// Route::get('/auth/google', [SocialLoginController::class, 'redirectToGoogle']);
// Route::get('/auth/google/callback', [SocialLoginController::class, 'handleGoogleCallback']);

// Facebook Login
// Route::get('/auth/facebook', [SocialLoginController::class, 'redirectToFacebook']);
// Route::get('/auth/facebook/callback', [SocialLoginController::class, 'handleFacebookCallback']);






/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/',[IndexController::class,'index']);
Route::post('store',[IndexController::class,'store'])->name('store');


// Route::get('/dashboard',[DashboardController::class,'dashboard']);


// AboutIconController
Route::get('/about_icon',[AboutIconController::class,'index'])->name('about_icon.index');
Route::get('/about_icon/create',[AboutIconController::class,'create'])->name('about_icon.create');
Route::post('/about_icon/store',[AboutIconController::class,'store'])->name('about_icon.store');
Route::post('/about_icon/destroy',[AboutIconController::class,'destroy'])->name('about_icon.destroy');
Route::post('/about_icon/edit',[AboutIconController::class,'edit'])->name('about_icon.edit');
Route::post('/about_icon/update',[AboutIconController::class,'update'])->name('about_icon.update');

// AboutSkill
Route::get('/about_skill',[AboutSkill::class,'index'])->name('about_skill.index');
Route::get('/about_skill/create',[AboutSkill::class,'create'])->name('about_skill.create');
Route::post('/about_skill/store',[AboutSkill::class,'store'])->name('about_skill.store');
Route::post('/about_skill/destroy',[AboutSkill::class,'destroy'])->name('about_skill.destroy');
Route::post('/about_skill/edit',[AboutSkill::class,'edit'])->name('about_skill.edit');
Route::post('/about_skill/update',[AboutSkill::class,'update'])->name('about_skill.update');

// BannerIconController
Route::get('/banner_icon',[BannerIconController::class,'index'])->name('banner_icon.index');
Route::get('/banner_icon/create',[BannerIconController::class,'create'])->name('banner_icon.create');
Route::post('/banner_icon/store',[BannerIconController::class,'store'])->name('banner_icon.store');
Route::post('/banner_icon/destroy',[BannerIconController::class,'destroy'])->name('banner_icon.destroy');
Route::post('/banner_icon/edit',[BannerIconController::class,'edit'])->name('banner_icon.edit');
Route::post('/banner_icon/update',[BannerIconController::class,'update'])->name('banner_icon.update');


//CvController
Route::get('/cv', [CvController::class, 'index'])->name('cv.index');
Route::get('/cv/create', [CvController::class, 'create'])->name('cv.create');
Route::post('/cv/store', [CvController::class, 'store'])->name('cv.store');
Route::get('/cv/{id}/edit', [CvController::class, 'edit'])->name('cv.edit');
Route::put('/cv/{id}/update', [CvController::class, 'update'])->name('cv.update');
Route::delete('/cv/{id}/delete', [CvController::class, 'destroy'])->name('cv.destroy');



// FirstAnimitionController
Route::get('/first_anim',[FirstAnimitionController::class,'index'])->name('first_anim.index');
Route::get('/first_anim/create',[FirstAnimitionController::class,'create'])->name('first_anim.create');
Route::post('/first_anim/store',[FirstAnimitionController::class,'store'])->name('first_anim.store');
Route::post('/first_anim/destroy',[FirstAnimitionController::class,'destroy'])->name('first_anim.destroy');
Route::post('/first_anim/edit',[FirstAnimitionController::class,'edit'])->name('first_anim.edit');
Route::post('/first_anim/update',[FirstAnimitionController::class,'update'])->name('first_anim.update');

// FooterIconCotroller
Route::get('/footer_icon',[FooterIconCotroller::class,'index'])->name('footer_icon.index');
Route::get('/footer_icon/create',[FooterIconCotroller::class,'create'])->name('footer_icon.create');
Route::post('/footer_icon/store',[FooterIconCotroller::class,'store'])->name('footer_icon.store');
Route::post('/footer_icon/destroy',[FooterIconCotroller::class,'destroy'])->name('footer_icon.destroy');
// Show edit form (GET)
Route::get('/footer_icon/edit/{id}', [FooterIconCotroller::class, 'edit'])->name('footer_icon.edit');

// Update form (POST/PUT)
Route::post('/footer_icon/update', [FooterIconCotroller::class, 'update'])->name('footer_icon.update');

//LogoController
Route::get('/logo', [LogoController::class, 'index'])->name('logo.index');
Route::post('/logo/edit', [LogoController::class, 'edit'])->name('logo.edit');
Route::put('/logo/update', [LogoController::class, 'update'])->name('logo.update');

// users
Route::get('/users',[UserMeeController::class,'index'])->name('users.index');
Route::post('/users/destroy',[UserMeeController::class,'destroy'])->name('users.destroy');
Route::post('/users/edit',[UserMeeController::class,'edit'])->name('users.edit');
Route::post('/users/update',[UserMeeController::class,'update'])->name('users.update');

Route::post('/destroy',[HomeController::class,'destroy'])->name('destroy');
//


// AboutIconController
Route::get('/supplier',[suppliercontroller::class,'index'])->name('supplier.index');
Route::get('/supplier/create',[suppliercontroller::class,'create'])->name('supplier.create');
Route::post('/supplier/store',[suppliercontroller::class,'store'])->name('supplier.store');
Route::post('/supplier/destroy',[suppliercontroller::class,'destroy'])->name('supplier.destroy');
Route::post('/supplier/edit',[suppliercontroller::class,'edit'])->name('supplier.edit');
Route::post('/supplier/update',[suppliercontroller::class,'update'])->name('supplier.update');

Route::get('/banner-icon/pdf/{id}', [App\Http\Controllers\BannerIconController::class, 'downloadPdf'])
    ->name('banner_icon.pdf');

Route::get('/asset/{id}/history', [FooterIconCotroller::class, 'history'])->name('asset.history');
Route::post('/asset/history/store', [FooterIconCotroller::class, 'historyStore'])->name('asset.history.store');
Route::delete('/asset/history/delete', [FooterIconCotroller::class, 'historyDelete'])->name('asset.history.delete');



Route::get('/asset/{id}', [FooterIconCotroller::class, 'publicView']);

Route::get('/asset/download/{id}', [FooterIconCotroller::class, 'downloadPdf'])
    ->name('asset.download');

Route::get('/asset/history/review/{id}', [FooterIconCotroller::class, 'reviewEdit'])
    ->name('asset.history.review.edit');

// Route::post('/asset/history/review/{id}', [FooterIconCotroller::class, 'reviewUpdate'])
//     ->name('asset.history.review.update');
Route::patch('/asset/history/review/{id}', [FooterIconCotroller::class, 'reviewUpdate'])->name('asset.history.review.update');


Route::patch('/asset/history/status/{id}', [FooterIconCotroller::class, 'updateStatus'])->name('asset.history.status.update');


Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
