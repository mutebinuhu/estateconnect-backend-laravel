<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use App\Models\Property;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agent extends Model
{
    //
    use HasFactory;

     public function leads():HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function properties():BelongsToMany
    {
        return $this->belongsToMany(Property::class)
                    ->withTimestamps();
    }

    
   

   
}
