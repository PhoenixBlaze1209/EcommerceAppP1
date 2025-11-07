<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Add this array
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'category_id', // Add this
    ];

    // Add this method
    public function category(): BelongsTo
    {
        // A Product BELONGS TO one Category
        return $this->belongsTo(Category::class);
    }


}
