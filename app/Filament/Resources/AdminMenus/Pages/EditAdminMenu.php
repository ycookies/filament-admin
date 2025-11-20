<?php

namespace App\Filament\Resources\AdminMenus\Pages;

use App\Filament\Resources\AdminMenus\AdminMenuResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAdminMenu extends EditRecord
{
    protected static string $resource = AdminMenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
