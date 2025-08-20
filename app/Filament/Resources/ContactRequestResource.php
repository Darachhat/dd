<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactRequestResource\Pages;
use App\Models\Contact;
use App\Enums\CategoryEnum;
use App\Enums\ContactStatusEnum;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ContactRequestResource extends Resource
{
    protected static ?string $model = Contact::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationLabel = 'Contact Requests';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->maxLength(20),
                Forms\Components\Select::make('category')
                    ->options(CategoryEnum::options())
                    ->required(),
                Forms\Components\Textarea::make('message')
                    ->required()
                    ->maxLength(1000),
                Forms\Components\Select::make('status')
                    ->options(ContactStatusEnum::options())
                    ->required()
                    ->default(ContactStatusEnum::NOT_YET),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('No')
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->color(fn (CategoryEnum $state): string => match ($state) {
                        CategoryEnum::DESIGN => 'info',
                        CategoryEnum::VIDEO => 'warning',
                        CategoryEnum::WEBSITE => 'success',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date/Time')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\SelectColumn::make('status')
                    ->options(ContactStatusEnum::options())
                    ->selectablePlaceholder(false),
                Tables\Columns\TextColumn::make('message')
                    ->limit(50)
                    ->tooltip(function (Contact $record): string {
                        return $record->message;
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->options(CategoryEnum::options()),
                Tables\Filters\SelectFilter::make('status')
                    ->options(ContactStatusEnum::options()),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListContactRequests::route('/'),
            'create' => Pages\CreateContactRequest::route('/create'),
            'edit' => Pages\EditContactRequest::route('/{record}/edit'),
        ];
    }
}
