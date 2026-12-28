<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\Agent;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Ramsey\Uuid\Type\Integer;

class Property extends Model
{
    //
    use HasFactory, SoftDeletes;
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

    public function agents():BelongsToMany
    {
        return $this->belongsToMany(Agent::class)
                ->withTimestamps();
    }
    public function leads():HasMany
    {
        return $this->hasMany(Lead::class);
    }

   #[Scope]
   protected function available(Builder $query):void
   {
    $query->where('status', 'available');
   }

   #[Scope]
   protected function inLocation(Builder $query, string $location):void
   {
    $query->where('location', $location);
   }

    #[Scope]
   protected function maxPrice(Builder $query, int $maxPrice):void
   {
    $query->where('price', '<=', $maxPrice);
   }

}
