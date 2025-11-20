<?php

namespace App\Filament\Resources\ArticleCats\Pages;

use App\Filament\Resources\ArticleCats\ArticleCatResource;
use Filament\Resources\Pages\CreateRecord;

class CreateArticleCat extends CreateRecord
{
    protected static string $resource = ArticleCatResource::class;
}

