<?php
namespace App\Data;

use App\Enums\CategoryEnum;
use App\Enums\DesignSubcategoryEnum;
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
        public CategoryEnum $category,
        public ?DesignSubcategoryEnum $subcategory,
        public bool $is_featured,
        /** @var DataCollection<MediaData> */
        #[DataCollectionOf(MediaData::class)]
        public ?DataCollection $images,
        /** @var DataCollection<MediaData> */
        #[DataCollectionOf(MediaData::class)]
        public ?DataCollection $videos,
        public ?MediaData $first_image,
        public ?MediaData $first_video,
        public ?Carbon $created_at,
        public ?Carbon $updated_at,
    ) {}

    public static function fromModel(\App\Models\Project $project): self
    {
        $project->load('media');

        $images = new DataCollection(
            MediaData::class,
            $project->getMedia('images')->map(fn($media) => MediaData::fromMedia($media))->all()
        );

        $videos = new DataCollection(
            MediaData::class,
            $project->getMedia('videos')->map(fn($media) => MediaData::fromMedia($media))->all()
        );

        return new self(
            id: $project->id,
            title: $project->title,
            description: $project->description,
            category: $project->category,
            subcategory: $project->subcategory,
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

    public function Model(): array
    {
        return [
            'title' => $this->title,
            'description' => $this->description,
            'category' => $this->category,
            'subcategory' => $this->subcategory,
            'is_featured' => $this->is_featured,
        ];
    }
}
