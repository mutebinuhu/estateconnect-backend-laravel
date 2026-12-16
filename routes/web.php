<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get("/properties", function(){
    return response()->json([
        'success' => true,
        'message' => 'Properties retrieved successfully'
    ]);
});