<?php

namespace App\Filament\Resources\Transactions\Schemas;

use App\Models\FlightClass;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Umum')
                    ->schema([
                        TextInput::make('code')
                            ->required(),
                        Select::make('flight_id')
                            ->relationship('flight', 'flight_number')
                            ->required(),
                        Select::make('flight_class_id')
                            ->label('Class')
                            ->options(function () {
                                 $uniqueClassTypes = FlightClass::query()
                                 ->distinct()
                                 ->pluck('class_type') 
                                 ->toArray();  
                                 return array_combine($uniqueClassTypes, $uniqueClassTypes);
                            })
                            ->searchable()
                            ->required(),
                    ])->columnSpan(2),
                Section::make('Informasi Penumpang')
                    ->schema([
                        TextInput::make('number_of_passengers')
                            ->required(),
                        TextInput::make('nama')
                            ->label('Name')
                            ->required(),
                        TextInput::make('email')
                            ->required(),
                        TextInput::make('phone')
                            ->required(),
                        Section::make('Daftar Penumpang')
                            ->schema([
                                Repeater::make('Passenger')
                                    ->relationship('passengers')
                                    ->schema([
                                        TextInput::make('seat.name')
                                             ->label('Seat Name')
                                             ->required(),
                                        TextInput::make('name')
                                            ->required(),
                                        TextInput::make('date_of_birth')
                                            ->required(),
                                        TextInput::make('nationality')
                                            ->required(),
                                    ])
                            ])
                    ])->columnSpan(2),
                Section::make('Pembayaran')
                    ->schema([
                        TextInput::make('promo.code')
                            ->required(),
                        TextInput::make('promo.discount_type')
                            ->required(),
                        TextInput::make('promo.discount')
                            ->required(),
                        TextInput::make('payment_status')
                            ->required(),
                        TextInput::make('subtotal')
                            ->required(),
                        TextInput::make('grandtotal')
                            ->required(),
                    ])->columnSpan(2),
            ]);
    }
}
