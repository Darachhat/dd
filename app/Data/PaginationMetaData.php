<?php

namespace App\Data;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
#[MapInputName(SnakeCaseMapper::class)]
#[MapOutputName(SnakeCaseMapper::class)]
class PaginationMetaData extends Data
{
    public function __construct(
        public int $current_page,
        public int $from,
        public int $last_page,
        public array $links,
        public string $path,
        public int $per_page,
        public int $to,
        public int $total,
    ){}

    public static function fromPaginator($paginator): self
    {
        return new self(
            current_page: $paginator->currentPage(),
            from: $paginator->firstItem() ?? 0,
            last_page: $paginator->lastPage(),
            links: $paginator->getUrlRange(1, $paginator->lastPage()),
            path: $paginator->path(),
            per_page: $paginator->perPage(),
            to: $paginator->lastItem() ?? 0,
            total: $paginator->total(),
        );
    }
}
