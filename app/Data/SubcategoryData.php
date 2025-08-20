<?php

namespace App\Data;

use App\Models\Subcategory;
use Spatie\LaravelData\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class SubcategoryData extends Data
{
    public function __construct(
        public int $id,
        public int $category_id,
        public string $name,
        public bool $is_active,
    ) {}

    public static function fromModel(Subcategory $subcategory): self
    {
        return new self(
            id: $subcategory->id,
            category_id: $subcategory->category_id,
            name: $subcategory->name,
            is_active: $subcategory->is_active,
        );
    }
}
