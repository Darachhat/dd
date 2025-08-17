<?php

namespace App\Enums;


use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
enum CategoryEnum: string
{
    case DESIGN = 'Design';
    case VIDEO = 'Video';
    case WEBSITE = 'Website';


    // get the raw enum values.
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    // get key-value pairs for UI dropdowns or forms.
    public static function options(): array
    {
        return [
            self::DESIGN->value => 'Design',
            self::VIDEO->value => 'Video',
            self::WEBSITE->value => 'Website',
        ];
    }
    public function label(): string
    {
        return match($this) {
            self::DESIGN => 'Design',
            self::VIDEO => 'Video',
            self::WEBSITE => 'Website',
        };
    }
    public function description(): string
    {
        return match($this) {
            self::DESIGN => 'Posters, banners, social media graphics',
            self::VIDEO => 'Motion graphics, video editing, promotional videos',
            self::WEBSITE => 'UX/UI design, website templates, web development',
        };
    }
}
