<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'description', 'code'];

    public function inventoryItems()
    {
        return $this->hasMany(InventoryItem::class);
    }
}
