<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    //
    public function index()
    {
        $properties = Property::orderBy('id')->paginate(15);
        return response()->json([
            "success"=>true,
            "data"=>$properties
        ]);
    }

    public function show(int $id)
    {
       $property = Property::findOrFail($id);
       return response()->json([
            "success"=>true,
            "data"=>$property
        ]);
    }
    public function store(Request $request)
    {
       $validated = $request->validate([
         'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'location' => 'required|string|max:150',
        'price' => 'required|numeric|min:0|max:9999999999999.99',
        'currency' => 'sometimes|string|size:3',
        'bedrooms' => 'sometimes|integer|min:0',
        'bathrooms' => 'sometimes|integer|min:0',
        'area_sqft' => 'nullable|numeric|min:0|max:99999999.99',
        'property_type' => 'required|string|max:50',
        'status' => 'sometimes|in:available,sold,rented'
       ]);

       $property = Property::create($validated);
       return response()->json([
            "success"=>true,
            'data' => $property->refresh()
         
        ], 201);
    }

    public function update(Request $request, int $id)
    {

        $property = Property::findOrFail($id);
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
        'description' => 'nullable|string',
        'location' => 'sometimes|required|string|max:150',
        'price' => 'sometimes|required|numeric|min:0|max:9999999999999.99',
        'currency' => 'sometimes|required|string|size:3',
        'bedrooms' => 'sometimes|required|integer|min:0',
        'bathrooms' => 'sometimes|required|integer|min:0',
        'area_sqft' => 'nullable|numeric|min:0|max:99999999.99',
        'property_type' => 'sometimes|required|string|max:50',
        'status' => 'sometimes|required|in:available,sold,rented'
        ]);
        $property->update($validated);
        return response()->json([
            "success"=>true,
             "message" => "Property Updated",
            'data' => $property->refresh(),
        ]);
    }
    public function destroy(int $id)
    {
        $property = Property::findOrFail($id);
        $property->delete();
        return response()->noContent();
    }

    public function updateProperty(Request $request, int $id)
    {
        $property = Property::findOrFail($id);
        $validated = $request->validate([
        'price' => 'sometimes|required|numeric|min:0|max:9999999999999.99',
        ]);

        $property->update($validated);

        return response()->json([
            "success"=>true,
             "message" => "Property Updated",
            'data' => $property->refresh(),
        ]);


    }
}
