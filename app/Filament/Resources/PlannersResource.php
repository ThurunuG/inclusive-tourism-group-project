<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PlannersResource\Pages;
use App\Filament\Resources\PlannersResource\RelationManagers;
use App\Models\Planners;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PlannersResource extends Resource
{
    protected static ?string $model = Planners::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Select::make('attraction_id')
                    ->relationship('attraction', 'name')
                    ->nullable(),
                Select::make('hotel_id')
                    ->relationship('hotel', 'name')
                    ->nullable(),
                DatePicker::make('date')
                    ->required(),
                TimePicker::make('time')
                    ->required(),
                TextInput::make('location')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name'),
                TextColumn::make('attraction.name'),
                TextColumn::make('hotel.name'),
                TextColumn::make('date'),
                TextColumn::make('time'),
                TextColumn::make('location'),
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
            'index' => Pages\ListPlanners::route('/'),
            'create' => Pages\CreatePlanners::route('/create'),
            'edit' => Pages\EditPlanners::route('/{record}/edit'),
        ];
    }
}
