<?php

namespace App\Enums;

enum ContactRequestStatusEnum: string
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


    public function label(): string
    {
        return match($this) {
            self::NOT_YET => 'Not Yet',
            self::DONE => 'Done',
        };
    }
}
