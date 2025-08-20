<?php

namespace App\Filament\Resources\ProjectResource\Pages;

use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use App\Filament\Resources\ProjectResource;
use Filament\Actions;
use Filament\Forms\Form;
use Filament\Resources\Pages\EditRecord;

class MediaProject extends EditRecord
{
    protected static string $resource = ProjectResource::class;

    protected static ?string $title = 'Project Media';

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                SpatieMediaLibraryFileUpload::make('images')
                    ->label('Images')
                    ->image()
                    ->multiple()
                    ->openable()
                    ->panelLayout('grid')
                    ->collection('images')
                    ->reorderable()
                    ->appendFiles()
                    ->preserveFilenames()
                    ->maxFiles(20)
                    ->maxSize(10240) // 10MB
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
                    ->imageResizeMode('cover')
                    ->imageCropAspectRatio('16:9')
                    ->imageResizeTargetWidth('1200')
                    ->imageResizeTargetHeight('800')
                    ->helperText('Upload up to 20 images. Max size: 10MB per image. Recommended: 1200x800px')
                    ->columnSpan(2),

                SpatieMediaLibraryFileUpload::make('videos')
                    ->label('Videos')
                    ->multiple()
                    ->openable()
                    ->panelLayout('grid')
                    ->collection('videos')
                    ->reorderable()
                    ->appendFiles()
                    ->preserveFilenames()
                    ->maxFiles(10)
                    ->maxSize(102400) // 100MB
                    ->acceptedFileTypes(['video/mp4', 'video/avi', 'video/mov', 'video/wmv', 'video/webm'])
                    ->helperText('Upload up to 10 videos. Max size: 100MB per video. Supported: MP4, AVI, MOV, WMV, WEBM')
                    ->columnSpan(2),
            ])
            ->columns(2);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('back_to_project')
                ->label('Back to Project')
                ->icon('heroicon-o-arrow-left')
                ->url(fn (): string => ProjectResource::getUrl('index'))
                ->color('gray'),
            Actions\Action::make('edit_project')
                ->label('Edit Project Info')
                ->icon('heroicon-o-pencil')
                ->url(fn (): string => ProjectResource::getUrl('edit', ['record' => $this->record]))
                ->color('warning'),
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return ProjectResource::getUrl('index');
    }

    public function getTitle(): string
    {
        return "Media - {$this->record->title}";
    }
}
