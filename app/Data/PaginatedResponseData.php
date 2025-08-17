<?php

namespace App\Data;

use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
#[MapInputName(SnakeCaseMapper::class)]
#[MapOutputName(SnakeCaseMapper::class)]
class PaginatedResponseData extends Data
{
    public function __construct(
     public array $data,
     public PaginationMetaData $meta,
    public array $links,
    ){}

    public static function fromPaginator($paginator): self
    {
        $items = collect($paginator->items())->map(function ($item){
            return ProjectData::fromModel($item);
        })->toArray();

        return new self(
            data: $items,
            meta: PaginationMetaData::fromPaginator($paginator),
            links: $paginator->linkCollection()->toArray(),
        );
    }
}
