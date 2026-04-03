<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'publisher',
        'language',
        'cover',
        'pageCount',
        'minimumAge',
        'rate',
        'imageSource',
        'uniqueCode',
        'authorName',
        'authorId',
        'discountPercentage',
        'price',
        'discountedPrice',
        'categoryCode',  
        'search_count',
        'view_count',
        'is_bestseller',
        'is_featured'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'discountedPrice' => 'decimal:2',
        'is_bestseller' => 'boolean',
        'is_featured' => 'boolean'
    ];

    public function author()
    {
        return $this->belongsTo(Author::class, 'authorId');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'categoryCode', 'code');
    }
}