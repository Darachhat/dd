<?php

namespace App\Data;

use App\Enums\CategoryEnum;
use App\Enums\ContactStatusEnum;
use Carbon\Carbon;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

/** @typescript */
#[TypeScript]
#[MapInputName(SnakeCaseMapper::class)]
#[MapOutputName(SnakeCaseMapper::class)]
class ContactData extends Data
{
    public function __construct(
        public ?int              $id,
        public string            $email,
        public string            $name,
        public ?string           $phone,
        public CategoryEnum      $category,
        public string            $message,
        public ContactStatusEnum $status,
        public ?Carbon           $created_at,
        public ?Carbon           $updated_at,
    ) {}

    public static function fromModel(\App\Models\Contact $contact): self
    {
        return new self(
            id: $contact->id,
            email: $contact->email,
            name: $contact->name,
            phone: $contact->phone,
            category: $contact->category,
            message: $contact->message,
            status: $contact->status,
            created_at: $contact->created_at,
            updated_at:  $contact->updated_at,
        );
    }

    public function toModel(): array
    {
        return [
            'email' => $this->email,
            'name' => $this->name,
            'phone' => $this->phone,
            'category' => $this->category,
            'message' => $this->message,
            'status' => $this->status,
        ];
    }
}
