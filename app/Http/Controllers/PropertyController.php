<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PropertyController extends Controller
{
    //
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Properties retrieved successfully'
        ]);
    }

    public function show(int $id)
    {
        return response()->json([
            "message" => "Property Retrieved",
            "id" => $id
        ]);
    }
    public function store(Request $request)
    {
        return response()->json([
            "message" => "Item added and stored",
            "data" => $request->only(["title", "price"])
        ], 201);
    }

    public function update(Request $request, $id)
    {
        return response()->json([
            "message" => "Property Updated",
            'data' => $request->only(['title', 'price']),
            "id" => $id
        ]);
    }
    public function destroy($id)
    {
        return response()->json([
            "message"=>"Property Deleted",
            "id"=>$id
        ]);
    }
}
