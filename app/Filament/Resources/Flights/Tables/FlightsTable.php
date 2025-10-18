<?php

namespace App\Filament\Resources\Flights\Tables;

use App\Models\Flight;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class FlightsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('flight_number')
                    ->searchable(),
                TextColumn::make('airline_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('route_duration')
                    ->label('Route & Duration')
                    ->getStateUsing(function (Flight $record): string {
                        $segments = $record->segments()->orderBy('sequence')->get();
                        
                        if ($segments->isEmpty()) {
                            return 'No segments';
                        }
                        
                        // Ambil segment pertama (departure) dan terakhir (arrival)
                        $departureSegment = $segments->first();
                        $arrivalSegment = $segments->last();
                        
                        $route = $departureSegment->airport->iata_code . ' - ' . $arrivalSegment->airport->iata_code;
                        $duration = (new \DateTime($departureSegment->time))->format('d M Y H:i') . ' - ' . (new \DateTime($arrivalSegment->time))->format('d M Y H:i');
                        
                        return $route . ' | ' . $duration;
                    }),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
