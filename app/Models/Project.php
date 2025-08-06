<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use App\Enums\CategoryEnum;
use App\Enums\DesignSubcategoryEnum;

class Project extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'title',
        'description',
        'category',
        'subcategory',
        'is_featured'
    ];

    protected $casts = [
        'category' => CategoryEnum::class,
        'subcategory' => DesignSubcategoryEnum::class,
        'is_featured' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Define media collections
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
            ->singleFile(false); // Allow multiple files

        $this->addMediaCollection('videos')
            ->acceptsMimeTypes(['video/mp4', 'video/avi', 'video/mov', 'video/wmv', 'video/webm'])
            ->singleFile(false); // Allow multiple files

        $this->addMediaCollection('thumbnails')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
            ->singleFile(false);
    }

    // Define media conversions (for image optimization)
    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(300)
            ->height(300)
            ->sharpen(10)
            ->performOnCollections('images', 'thumbnails');

        $this->addMediaConversion('large')
            ->width(1200)
            ->height(800)
            ->sharpen(10)
            ->performOnCollections('images');

        $this->addMediaConversion('medium')
            ->width(600)
            ->height(400)
            ->sharpen(10)
            ->performOnCollections('images');
    }

    // Accessor methods for easy access
    public function getImagesAttribute()
    {
        return $this->getMedia('images');
    }

    public function getVideosAttribute()
    {
        return $this->getMedia('videos');
    }

    public function getThumbnailsAttribute()
    {
        return $this->getMedia('thumbnails');
    }

    public function getFirstImageAttribute()
    {
        return $this->getFirstMedia('images');
    }

    public function getFirstVideoAttribute()
    {
        return $this->getFirstMedia('videos');
    }

    // Scope methods
    public function scopeByCategory($query, CategoryEnum $category)
    {
        return $query->where('category', $category);
    }

    public function scopeBySubcategory($query, DesignSubcategoryEnum $subcategory)
    {
        return $query->where('subcategory', $subcategory);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    // Helper method to get media URLs
    public function getMediaUrls(string $collection = 'images'): array
    {
        return $this->getMedia($collection)->map(function ($media) {
            return [
                'id' => $media->id,
                'url' => $media->getUrl(),
                'thumb' => $media->getUrl('thumb'),
                'name' => $media->name,
                'size' => $media->size,
                'mime_type' => $media->mime_type,
            ];
        })->toArray();
    }
}
