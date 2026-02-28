<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReviewsResource\Pages;
use App\Filament\Resources\ReviewsResource\RelationManagers;
use App\Models\hotels;
use App\Models\Reviews;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ReviewsResource extends Resource
{
    protected static ?string $model = Reviews::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('rating')
                ->label('Rating')
                ->required()
                ->numeric()
                ->minValue(0)
                ->maxValue(5),

            TextInput::make('comment')
                ->label('Comment')
                ->required()
                ->maxLength(255),

            DatePicker::make('date')
                ->displayFormat('F j, Y')
                ->format('Y-m-d')
                ->weekStartsOnMonday(),

            Select::make('user_id')
                ->label('User')
                ->options(User::all()->pluck('name', 'id'))
                ->required(),

            Select::make('hotel_id')
                ->label('Hotel')
                ->options(hotels::all()->pluck('name', 'id'))
                ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('rating')
                    ->label('Rating')
                    ->sortable(),

                TextColumn::make('comment')
                    ->label('Comment')
                    ->sortable(),

                TextColumn::make('date')
                    ->label('Date')
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('User')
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
            'index' => Pages\ListReviews::route('/'),
            'create' => Pages\CreateReviews::route('/create'),
            'edit' => Pages\EditReviews::route('/{record}/edit'),
        ];
    }
}
