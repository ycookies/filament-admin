<?php

namespace App\Filament\Resources\ArticleCats\Pages;

use App\Filament\Resources\ArticleCats\ArticleCatResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListArticleCats extends ListRecords
{
    protected static string $resource = ArticleCatResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

