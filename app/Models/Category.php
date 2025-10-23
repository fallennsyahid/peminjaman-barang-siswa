<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{

    // ini untuk menyambungkan model ke table 
    protected $table = 'categories';

    // ini untuk mengatur field yang boleh diisi secara massal
    protected $fillable = ['category_name'];

    // ini untuk mendefinisikan relasi one-to-many dengan model Inventory
    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }
}
