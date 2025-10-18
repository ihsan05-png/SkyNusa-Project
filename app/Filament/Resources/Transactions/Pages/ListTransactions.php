<?php

namespace App\Filament\Resources\Transactions\Pages;

use App\Filament\Resources\Transactions\TransactionResource;
use App\Filament\Resources\Transactions\Widgets;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTransactions extends ListRecords
{
    protected static string $resource = TransactionResource::class;
    
    public function getHeaderWidgets(): array
    {
        return [
            Widgets\TransactionOverview::class
        ];
    }
    //protected function getHeaderActions(): array
   // {
   //     return [
   //         CreateAction::make(),
   //     ];
   // }
   // }
}
