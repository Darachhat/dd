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
        return collect(self::cases())
            ->mapWithKeys(fn(self $c) => [$c->value => $c->label()])
            ->toArray();
    }
    public function label(): string
    {
        return match($this) {
            self::NOT_YET => 'Not Yet',
            self::DONE    => 'Done',
        };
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
    public function toArray(): array
    {
        return [
            'value' => $this->value,
            'label' => $this->label(),
            'color' => $this->color(),
            'icon'  => $this->icon(),
        ];
    }

}
