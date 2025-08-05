<?php

namespace App\Models;

use App\Enums\CategoryEnum;
use App\Enums\DesignSubcategoryEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'category',
        'subcategory',
        'image_path',
        'video_path',
        'is_featured'
    ];

    //converts attributes to specific data types
    protected $casts = [
        'is_featured' => 'boolean',
        'category' => CategoryEnum::class,
        'subcategory' => DesignSubcategoryEnum::class,
    ];
    public function scopeByCategory($query, CategoryEnum $category)
    {
        return $query->where('category', $category);
    }

    public function scopeBySubcategory($query, DesignSubcategoryEnum $subcategory)
    {
        return $query->where('subcategory', $subcategory);
    }

    //featured projects
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }
}
