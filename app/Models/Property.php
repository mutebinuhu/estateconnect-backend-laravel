<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    //
    protected $fillable = [ 
         'title',
        'description',
        'location',
        'price',
        'currency',
        'bedrooms',
        'bathrooms',
        'area_sqft',
        'property_type',
        'status'
    ];
}
