<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;


/*Route::get('/test-error', function () {
    throw new \RuntimeException(
        'Simulated database connection failure'
    );
});
*/
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


/*Route::get("/properties/{id}", function ($id) {

    return response()->json([
        'success' => true,
        'property_id' => $id
    ]);
})->whereNumber('id')->name('properties.show');
*/
Route::get("/locations/{location?}", function($location = null){
    return response()->json([
        "success"=>true,
        "location"=> $location ?? "All Locations"
    ]);
});

Route::get("property-link", function(){
    return response()->json([
        "url"=>route("properties.show", ["id"=>25])
    ]);
});

Route::prefix("v1")->group(function(){

     Route::apiResource("properties", PropertyController::class);

    Route::get('/agents', function () {
        return response()->json([
            'message' => 'Agents retrieved'
        ]);
    });

    Route::get('/leads', function () {
        return response()->json([
            'message' => 'Leads retrieved'
        ]);
    });

});


