<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    protected $fillable = [
        'name',
        'ingredient_type_id'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
        'pivot'
    ];

    public function recipes()
    {
        return $this->belongsToMany(Recipe::class);
    }
    
    public function ingredientType()
    {
        return $this->belongsTo(IngredientType::class);
    }
}
