<?php

namespace App\Filament\Resources\HomestayResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DetailsRelationManager extends RelationManager
{
    protected static string $relationship = 'details';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('key')
                    ->options([
                        'type' => 'Property Type',
                        'bedrooms' => 'Bedrooms',
                        'bathrooms' => 'Bathrooms',
                        'sqft' => 'Square Feet',
                        'max_guests' => 'Max Guests',
                        'floors' => 'Floors',
                    ])
                    ->required()
                    ->searchable(),
                Forms\Components\TextInput::make('value')
                    ->required()
                    ->helperText('e.g., 4, 2, 4000, Hotel'),
                Forms\Components\Select::make('icon')
                    ->options([
                        'hotel' => 'Hotel',
                        'bed' => 'Bed',
                        'bathtub' => 'Bathtub',
                        'square_foot' => 'Square Foot',
                        'group' => 'Group/Guests',
                        'stairs' => 'Stairs/Floors',
                    ])
                    ->searchable(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('key')
            ->columns([
                Tables\Columns\TextColumn::make('key')
                    ->badge(),
                Tables\Columns\TextColumn::make('value'),
                Tables\Columns\TextColumn::make('icon'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
}
