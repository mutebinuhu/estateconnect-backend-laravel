<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePropertyRequest;
use App\Http\Requests\UpdatePropertyRequest;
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

    public function show(Property $property)
    {
      
        return response()->json([
            "success"=>true,
            "data"=>$property
        ]);
    }
    public function store(StorePropertyRequest $request)
    {
        $validated = $request->validated();
        $property = Property::create($validated);
        $property->refresh();
     
       return response()->json([
            "success"=>true,
            "message"=>"Property Created SuccessFully",
            'data' => $property
         
        ], 201);
    }

    public function update(UpdatePropertyRequest $request, Property $property)
    {
 
        $validated = $request->validated();
        $property->update($validated);
        $property->refresh();
        return response()->json([
            "success"=>true,
             "message" => "Property Updated",
            'data' => $property
        ]);
    }
    public function destroy(Property $property)
    {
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
