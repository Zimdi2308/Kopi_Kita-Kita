<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuIngredient extends Model
{
    protected $table = 'menu_ingredients';

    protected $fillable = ['menu_id', 'ingredient_id', 'qty_needed'];

    protected function casts(): array
    {
        return ['qty_needed' => 'decimal:3'];
    }
}
