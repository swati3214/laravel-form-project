<?php

use Illuminate\Support\Facades\Route;
use  App\Http\Controllers\UserControllerForm;
// use  App\Http\Controllers\FormController;
// use App\Http\Controllers\UserController;
// use App\Http\Controllers\User_Admin_COntroller ;
// use App\Http\Controllers\advformcontroller;

// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/user',[UserController::class,'getUser']);

// Route::get('/about',[UserController::class,'aboutUser']);
// Route::get('/user',[UserController::class,'display_name']);

// Route::get('/user/{name}',[UserController::class,'getUserName']);


// Admin login 
// Route::get('/admin',[UserController::class,'adminLogin']);



// Route::get('/home', function () {
//     return view('home');
// });

// route::redirect('/home','/'); for redirecting 

// Route::get('/about/{name}', function($name) {
//     // echo $name;
//     return view ('about',['name'=>$name]);                       
// });

// Route::view('/home','home');
// Route::view('/about_page','about_page');

// Route::get('/userhome',[User_Admin_COntroller::class,'userHome']);
// Route::get('/userabout',[User_Admin_COntroller::class,'userAbout']);
// Route::view('/home',function(){
//   return view('home');
// });

// Route::get('/home',[UserController::class,'display_name']);

// if the file is inside the folder then the route is made like this 
// Route::view('/inner','common.inner');

// ----- FORM 
// here user-form  will be written same as writtened in  form action part 
// Route::view('/user-form','user_form');

// Route::post('add_user',[FormController::class,'add_user']);

// Route::view('/advform','advanceuserform');

// // from firm action 
// Route::post('add_adv_user',[advformcontroller::class,'add_adv_user']);
Route ::view('reg_form','userform');
Route::post('user_form',[UserControllerForm::class,'submit']);