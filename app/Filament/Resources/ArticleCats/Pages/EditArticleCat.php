<?php

namespace App\Filament\Resources\ArticleCats\Pages;

use App\Filament\Resources\ArticleCats\ArticleCatResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditArticleCat extends EditRecord
{
    protected static string $resource = ArticleCatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

