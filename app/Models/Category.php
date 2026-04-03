<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'parent_id'
    ];

    public $timestamps = true;

    // Parent category (if this is a subcategory)
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Child categories (subcategories)
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')->with('children');
    }

    // Books in this category
    public function books()
    {
        return $this->hasMany(Book::class);
    }
}