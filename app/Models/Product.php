<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'stock',
        'image',
        'is_visible',
        'category_id'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_visible' => 'boolean',
    ];

    // Relationship: A Product belongs to a Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
