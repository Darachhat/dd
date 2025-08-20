<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use App\Enums\CategoryEnum;
use App\Enums\DesignSubcategoryEnum;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Project Information')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description')
                            ->required()
                            ->maxLength(1000)
                            ->rows(4),
                        Forms\Components\Select::make('category')
                            ->options(CategoryEnum::options())
                            ->required()
                            ->reactive(),
                        Forms\Components\Select::make('subcategory')
                            ->options(DesignSubcategoryEnum::options())
                            ->visible(fn (callable $get) => $get('category') === CategoryEnum::DESIGN->value),
                        Forms\Components\Toggle::make('is_featured')
                            ->label('Featured Project'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Media Files')
                    ->schema([
                        SpatieMediaLibraryFileUpload::make('images')
                            ->collection('images')
                            ->multiple()
                            ->maxFiles(10)
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
                            ->maxSize(5120) // 5MB
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('16:9')
                            ->imageResizeTargetWidth('1200')
                            ->imageResizeTargetHeight('800'),

                        SpatieMediaLibraryFileUpload::make('videos')
                            ->collection('videos')
                            ->multiple()
                            ->maxFiles(5)
                            ->acceptedFileTypes(['video/mp4', 'video/avi', 'video/mov', 'video/wmv', 'video/webm'])
                            ->maxSize(51200), // 50MB
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\SpatieMediaLibraryImageColumn::make('images')
                    ->collection('images')
                    ->conversion('thumb')
                    ->size(60),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->color(fn (CategoryEnum $state): string => match ($state) {
                        CategoryEnum::DESIGN => 'info',
                        CategoryEnum::VIDEO => 'warning',
                        CategoryEnum::WEBSITE => 'success',
                    }),
                Tables\Columns\TextColumn::make('subcategory')
                    ->badge()
                    ->color('gray'),
                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean(),
                Tables\Columns\TextColumn::make('media_count')
                    ->label('Media')
                    ->getStateUsing(function (Project $record): string {
                        $images = $record->getMedia('images')->count();
                        $videos = $record->getMedia('videos')->count();
                        return "{$images} img, {$videos} vid";
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options(CategoryEnum::options()),
                Tables\Filters\SelectFilter::make('subcategory')
                    ->options(DesignSubcategoryEnum::options()),
                Tables\Filters\TernaryFilter::make('is_featured'),
            ])
            ->actions([
                Tables\Actions\Action::make('manage_media')
                    ->label('Media')
                    ->icon('heroicon-o-photo')
                    ->color('info')
                    ->url(fn (Project $record): string => static::getUrl('media', ['record' => $record]))
                    ->tooltip('Manage project media files'),
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
            'view' => Pages\ViewProject::route('/{record}'),
            'media' => Pages\MediaProject::route('/{record}/media'),
        ];
    }
}
