<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiningTable extends Model
{
    protected $table = 'tables';

    protected $fillable = ['table_number', 'qr_token', 'status'];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'table_id');
    }
}
