<?php

namespace App\Filament\Resources\ArticleCats;

use App\Filament\Resources\ArticleCats\Pages\CreateArticleCat;
use App\Filament\Resources\ArticleCats\Pages\EditArticleCat;
use App\Filament\Resources\ArticleCats\Pages\ListArticleCats;
use App\Filament\Resources\ArticleCats\Schemas\ArticleCatForm;
use App\Filament\Resources\ArticleCats\Tables\ArticleCatsTable;
use App\Models\ArticleCat;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use App\Filament\Pages\ArticleCatTree;

class ArticleCatResource extends Resource
{
    protected static ?string $model = ArticleCat::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

    protected static ?string $recordTitleAttribute = 'name';
    
    protected static ?string $navigationLabel = '文章分类';
    protected static ?int $navigationSort = 11;
    protected static ?string $modelLabel = '文章分类';
    protected static ?string $pluralModelLabel = '文章分类';

    public static function getNavigationGroup(): ?string
    {
        return '内容管理';
    }

    public static function form(Schema $schema): Schema
    {
        return ArticleCatForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ArticleCatsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListArticleCats::route('/'),
            'create' => CreateArticleCat::route('/create'),
            'edit' => EditArticleCat::route('/{record}/edit'),
        ];
    }
}

