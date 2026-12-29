<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePropertyRequest;
use App\Http\Requests\UpdatePropertyRequest;
use App\Http\Resources\PropertyResource;
use App\Models\Property;
use App\Services\PropertyService;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\HttpCache\Store;

class PropertyController extends Controller
{
    //
    public function __construct(private PropertyService $propertyService )
    {
    }
    public function index()
    {
        
       /* $properties = Property::orderBy('id')->paginate(15);
        $properties->load('agents');
        
        return PropertyResource::collection($properties)
        ->additional([
            "success"=>true,
            "message"=>"Properties Successfully Retrieved"
        ]);
        */
       
             $properties = Property::available()
                        ->inLocation("Dubai")
                        ->maxPrice(3000000)
                        ->orderBy('price')
                        ->paginate(15);
                        
        return PropertyResource::collection($properties);
    }

    public function show(Property $property)
    {
        //loads agents relationship
        $property->load('agents');
        return  (new PropertyResource($property))
            ->additional([
            "success"=>true,
            "message"=>"Property retrieved successfully"
        ]);

  
                        
    }
    public function store(StorePropertyRequest $request)
    {
        

        $property = $this->propertyService->createProperty($request->validated());

        return (new PropertyResource($property))
                ->additional([
                    'success' => true,
                 'message' => 'Property created successfully'
                ])
                ->response()
                ->setStatusCode(201);
    }

    public function update(UpdatePropertyRequest $request, Property $property)
    {
 
        $property->update($request->validated());
        $property->refresh();
        return (new PropertyResource($property))
                ->additional([
                    "success"=>true,
                    "message"=>"Property Successfully Updated"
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
