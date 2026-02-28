<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HotelsResource\Pages;
use App\Filament\Resources\HotelsResource\RelationManagers;
use App\Models\Hotels;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class HotelsResource extends Resource
{
    protected static ?string $model = Hotels::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label('Name')
                    ->required(),
                TextInput::make('address')
                    ->label('Location')
                    ->required(),
                TextInput::make('website')
                    ->label('Website')
                    ->required(),
                TextInput::make('phone_number')
                    ->label('Phone Number')
                    ->required(),
                TextInput::make('audio_path')
                    ->label('Audio Path')
                    ->required(),
                Select::make('accessibility')
                    ->label('Accessibility')
                    ->options([
                        'wheelchair-accessible' => 'Wheelchair Accessible',
                        'stroller-friendly' => 'Stroller Friendly',
                        'hearing-impaired' => 'Hearing Impaired Assistance',
                        'visual-impaired' => 'Visual Impaired Assistance',
                        'senior-friendly' => 'Senior Friendly',
                        'multilingual-support' => 'Multilingual Support',
                        'elevators' => 'Elevators',
                        'accessible-restrooms' => 'Accessible Restrooms',
                        'braille-signage' => 'Braille Signage',
                        'tactile-maps' => 'Tactile Maps',
                    ])
                    ->multiple()
                    ->required(),
                MarkdownEditor::make('description')
                    ->label('Description')
                    ->required()
                    ->columnSpan(2),
                FileUpload::make('images')
                    ->label('Images')
                    ->image()
                    ->multiple()
                    ->required()
                    ->reorderable()
                    ->columnSpan(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('address')
                    ->label('Location')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('website')
                    ->label('Website')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('phone_number')
                    ->label('Phone Number')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('description')
                    ->label('Description')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('audio_path')
                    ->label('Audio Path')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHotels::route('/'),
            'create' => Pages\CreateHotels::route('/create'),
            'edit' => Pages\EditHotels::route('/{record}/edit'),
        ];
    }
}
