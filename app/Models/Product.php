<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    //
    public $fillable = ['name', 'description','price', 'sku'];

    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class);
    }
}
