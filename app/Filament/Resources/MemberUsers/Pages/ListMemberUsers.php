<?php

namespace App\Filament\Resources\MemberUsers\Pages;

use App\Filament\Resources\MemberUsers\MemberUserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMemberUsers extends ListRecords
{
    protected static string $resource = MemberUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),
        ];
    }
}

