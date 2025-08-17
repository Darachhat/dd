<?php

namespace App\Enums;

use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
enum DesignSubcategoryEnum: string
{
    case POSTERS = 'posters';
    case BANNERS = 'banners';
    case SOCIAL_MEDIA = 'social-media';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::POSTERS->value => 'Posters',
            self::BANNERS->value => 'Banners',
            self::SOCIAL_MEDIA->value => 'Social Media',
        ];
    }

    public function label(): string
    {
        return match($this) {
            self::POSTERS => 'Posters',
            self::BANNERS => 'Banners',
            self::SOCIAL_MEDIA => 'Social Media',
        };
    }
}
