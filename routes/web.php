<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\PostController;


//get routes
Route::get('/name',function(){
    return view('name');
});     
Route::get('/',function(){
    return view('contact');
});

Route::resource('post', PostController::class);

//post routes

Route::post("/submit",function(Request $request){
    $request->validate([
        'name' => 'required|min:3|max:20',
        'email' => 'required|email',
    ]);

    


    $fullname = $request->input('name');
    $email = $request->input('email');
    // Process the form data
   return "Form submitted successfully! Name: {$fullname}, Email: {$email}";
})->name('submit');