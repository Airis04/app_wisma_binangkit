<?php

namespace App\Filament\Resources\HomestayResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FacilitiesRelationManager extends RelationManager
{
    protected static string $relationship = 'facilities';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(100)
                    ->helperText('e.g., Swimming Pool, WiFi, Restaurant'),
                Forms\Components\Select::make('icon')
                    ->options([
                        'pool' => 'Swimming Pool',
                        'wifi' => 'WiFi',
                        'restaurant' => 'Restaurant',
                        'local_parking' => 'Parking',
                        'meeting_room' => 'Meeting Room',
                        'elevator' => 'Elevator',
                        'fitness_center' => 'Fitness Center',
                        'access_time' => '24 Hours Open',
                        'ac_unit' => 'Air Conditioning',
                        'hot_tub' => 'Hot Tub',
                        'spa' => 'Spa',
                        'local_laundry_service' => 'Laundry',
                        'room_service' => 'Room Service',
                        'beach_access' => 'Beach Access',
                    ])
                    ->searchable(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name'),
                Tables\Columns\TextColumn::make('icon')
                    ->badge(),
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
