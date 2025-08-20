<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
        'category_id',
        'subcategory_id',
        'is_featured'
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class);
    }

    // Define media collections
    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
            ->singleFile(false);

        $this->addMediaCollection('videos')
            ->acceptsMimeTypes(['video/mp4', 'video/avi', 'video/mov', 'video/wmv', 'video/webm'])
            ->singleFile(false);
    }

    // Define media conversions
    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(300)
            ->height(300)
            ->sharpen(10)
            ->performOnCollections('images');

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

    public function getFirstImageAttribute()
    {
        return $this->getFirstMedia('images');
    }

    public function getFirstVideoAttribute()
    {
        return $this->getFirstMedia('videos');
    }

    // Scope methods
    public function scopeInCategory($query, int $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeInSubcategory($query, int $subcategoryId)
    {
        return $query->where('subcategory', $subcategoryId);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    //  get media URLs
    public function getMediaUrls(string $collection = 'images'): array
    {
        return $this->getMedia($collection)->map(function ($media) {
            return [
                'id' => $media->id,
                'url' => $media->getUrl(),
                'thumb' => $media->hasGeneratedConversion('thumb') ? $media->getUrl('thumb') : $media->getUrl(),
                'name' => $media->name,
                'size' => $media->size,
                'mime_type' => $media->mime_type,
            ];
        })->toArray();
    }

    protected static function booted(): void
    {
        static::saving(function (Project $project) {
            if ($project->subcategory_id && $project->category_id) {
                $sub = Subcategory::where('id', $project->subcategory_id)
                    ->where('category_id', $project->category_id)
                    ->exists();
                if (! $sub) {
                    throw new \RuntimeException('Subcategory does not belong to selected category.');
                }
            }
        });
    }
}
