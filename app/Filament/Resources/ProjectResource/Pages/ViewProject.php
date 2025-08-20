<?php

namespace App\Filament\Resources\ProjectResource\Pages;

use App\Filament\Resources\ProjectResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Support\Enums\FontWeight;

class ViewProject extends ViewRecord
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('manage_media')
                ->label('Manage Media')
                ->icon('heroicon-o-photo')
                ->color('info')
                ->url(fn (): string => $this->getResource()::getUrl('media', ['record' => $this->record])),
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Project Information')
                    ->schema([
                        Infolists\Components\TextEntry::make('title')
                            ->size(Infolists\Components\TextEntry\TextEntrySize::Large)
                            ->weight(FontWeight::Bold),
                        Infolists\Components\TextEntry::make('description')
                            ->columnSpanFull(),
                        Infolists\Components\TextEntry::make('category')
                            ->badge()
                            ->color(fn ($state): string => match ($state->value) {
                                'Design' => 'info',
                                'Video' => 'warning',
                                'Website' => 'success',
                                default => 'gray',
                            }),
                        Infolists\Components\TextEntry::make('subcategory')
                            ->badge()
                            ->color('gray')
                            ->visible(fn ($record) => !empty($record->subcategory)),
                        Infolists\Components\IconEntry::make('is_featured')
                            ->label('Featured Project')
                            ->boolean(),
                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Created')
                            ->dateTime(),
                    ])
                    ->columns(3),

                Infolists\Components\Section::make('Media Files')
                    ->schema([
                        Infolists\Components\TextEntry::make('images_count')
                            ->label('Images')
                            ->getStateUsing(fn ($record) => $record->getMedia('images')->count())
                            ->badge()
                            ->color('success'),
                        Infolists\Components\TextEntry::make('videos_count')
                            ->label('Videos')
                            ->getStateUsing(fn ($record) => $record->getMedia('videos')->count())
                            ->badge()
                            ->color('info'),
                        Infolists\Components\TextEntry::make('total_media_size')
                            ->label('Total Size')
                            ->getStateUsing(function ($record) {
                                $totalSize = $record->media->sum('size');
                                return $this->formatBytes($totalSize);
                            })
                            ->badge()
                            ->color('warning'),
                    ])
                    ->columns(3),

                Infolists\Components\Section::make('Media Preview')
                    ->schema([
                        Infolists\Components\ImageEntry::make('first_image')
                            ->label('Preview Image')
                            ->getStateUsing(function ($record) {
                                $firstImage = $record->getFirstMedia('images');
                                return $firstImage ? $firstImage->getUrl() : null;
                            })
                            ->size(200),
                    ])
                    ->visible(fn ($record) => $record->getMedia('images')->count() > 0),
            ]);
    }

    private function formatBytes(int $size, int $precision = 2): string
    {
        if ($size === 0) return '0 B';

        $base = log($size, 1024);
        $suffixes = ['B', 'KB', 'MB', 'GB', 'TB'];

        return round(pow(1024, $base - floor($base)), $precision) . ' ' . $suffixes[floor($base)];
    }
}
