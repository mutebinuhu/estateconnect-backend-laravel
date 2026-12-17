<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Property extends Model
{
    //
    use HasFactory;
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

    protected function casts ():array
    {
        return [
            'price' => 'decimal:2',
        'area_sqft' => 'decimal:2',
        'bedrooms' => 'integer',
        'bathrooms' => 'integer'
        ];
    }
}
