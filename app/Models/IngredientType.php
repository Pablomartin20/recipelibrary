<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IngredientType extends Model
{
    protected $fillable = ['name'];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    public function ingredients()
    {
        return $this->hasMany(Ingredient::class);
    }
}
