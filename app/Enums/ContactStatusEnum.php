<?php

namespace App\Enums;

use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
enum ContactStatusEnum: string
{
    case NOT_YET = 'Not yet';
    case DONE = 'Done';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        return [
            self::NOT_YET->value => 'Not Yet',
            self::DONE->value => 'Done',
        ];
    }

    public function color(): string
    {
        return match ($this) {
            self::NOT_YET => 'gray',
            self::DONE => 'green',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::NOT_YET => 'clock',
            self::DONE => 'check-circle',
        };

    }

}
