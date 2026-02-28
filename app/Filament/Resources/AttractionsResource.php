<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AttractionsResource\Pages;
use App\Filament\Resources\AttractionsResource\RelationManagers;
use App\Models\Attractions;
use Faker\Core\File;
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
use SebastianBergmann\CodeUnit\FileUnit;

class AttractionsResource extends Resource
{
    protected static ?string $model = Attractions::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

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
                    // website
                TextInput::make('website')
                    ->label('Website')
                    ->required(),
                // phone_number
                TextInput::make('phone_number')
                    ->label('Phone Number')
                    ->required(),
                // description
                MarkdownEditor::make('description')
                    ->label('Description')
                    ->required(),
                // audio_path
                TextInput::make('audio_path')
                    ->label('Audio Path')
                    ->required(),
                // images
                FileUpload::make('images')
                    ->label('Images')
                    ->image()
                    ->multiple()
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
            'index' => Pages\ListAttractions::route('/'),
            'create' => Pages\CreateAttractions::route('/create'),
            'edit' => Pages\EditAttractions::route('/{record}/edit'),
        ];
    }
}
