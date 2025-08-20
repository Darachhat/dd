<?php

namespace App\Data;

use App\Models\Project;
use Carbon\Carbon;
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
class ProjectData extends Data
{
    public function __construct(
        public ?int $id,
        public string $title,
        public string $description,
        public int $category_id,
        public ?int $subcategory_id,
        public ?CategoryData $category,
        public ?SubcategoryData $subcategory,
        public bool $is_featured,
        #[DataCollectionOf(MediaData::class)]
        public ?DataCollection $images,
        #[DataCollectionOf(MediaData::class)]
        public ?DataCollection $videos,
        public ?MediaData $first_image,
        public ?MediaData $first_video,
        public ?Carbon $created_at,
        public ?Carbon $updated_at,
    ) {}

    public static function fromModel(Project $project): self
    {
        $project->load(['category','subcategory','media']);

        $images = new DataCollection(
            MediaData::class,
            $project->getMedia('images')->map(fn($m) => MediaData::fromMedia($m))->all()
        );

        $videos = new DataCollection(
            MediaData::class,
            $project->getMedia('videos')->map(fn($m) => MediaData::fromMedia($m))->all()
        );

        return new self(
            id: $project->id,
            title: $project->title,
            description: $project->description,
            category_id: $project->category_id,
            subcategory_id: $project->subcategory_id,
            category: $project->category ? CategoryData::fromModel($project->category) : null,
            subcategory: $project->subcategory ? SubcategoryData::fromModel($project->subcategory) : null,
            is_featured: $project->is_featured,
            images: $images,
            videos: $videos,
            first_image: $project->getFirstMedia('images')
                ? MediaData::fromMedia($project->getFirstMedia('images'))
                : null,
            first_video: $project->getFirstMedia('videos')
                ? MediaData::fromMedia($project->getFirstMedia('videos'))
                : null,
            created_at: $project->created_at,
            updated_at: $project->updated_at,
        );
    }

    public function toModel(): array
    {
        return [
            'title'          => $this->title,
            'description'    => $this->description,
            'category_id'    => $this->category_id,
            'subcategory_id' => $this->subcategory_id,
            'is_featured'    => $this->is_featured,
        ];
    }
}
