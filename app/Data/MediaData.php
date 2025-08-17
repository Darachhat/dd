<?php

namespace App\Data;

use Carbon\Carbon;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
#[MapInputName(SnakeCaseMapper::class)]
#[MapOutputName(SnakeCaseMapper::class)]
class MediaData extends Data
{
    public function __construct(
        public ?int $id,
        public string $name,
        public string $file_name,
        public string $mime_type,
        public int $size,
        public string $human_readable_size,
        public string $collection_name,
        public string $url,
        public ?string $thumb_url,
        public ?string $medium_url,
        public ?string $large_url,
        public ?Carbon $created_at,
    ){}

    public static function from(...$payloads): static
    {
        // Handle Media model specifically
        if (count($payloads) === 1 && $payloads[0] instanceof Media) {
            return static::fromMedia($payloads[0]);
        }

        // Handle array data
        if (count($payloads) === 1 && is_array($payloads[0])) {
            return parent::from($payloads[0]);
        }

        return parent::from(...$payloads);
    }
    private static function formatBytes(int $size, int $precision = 2): string
    {
        if ($size === 0 ) return '0 B';

        $base = log($size, 1024);
        $suffixes = ['B', 'KB', 'MB', 'GB', 'TB'];

        return round(pow(1024, $base - floor($base)), $precision) . ' ' . $suffixes[floor($base)];
    }

    public static function fromMedia(Media $media): self
    {
        return new self(
            id: $media->id,
            name: $media->name,
            file_name: $media->file_name,
            mime_type: $media->mime_type,
            size: $media->size,
            human_readable_size: self::formatBytes($media->size),
            collection_name: $media->collection_name,
            url: $media->getUrl(),
            thumb_url: $media->hasGeneratedConversion('thumb') ? $media->getUrl('thumb') : null,
            medium_url: $media->hasGeneratedConversion('medium') ? $media->getUrl('medium') : null,
            large_url: $media->hasGeneratedConversion('large') ? $media->getUrl('large') : null,
            created_at: $media->created_at,
        );
    }

}
