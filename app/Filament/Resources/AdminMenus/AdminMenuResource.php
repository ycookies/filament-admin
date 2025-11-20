<?php

namespace App\Filament\Resources\AdminMenus;

use App\Filament\Resources\AdminMenus\Pages\CreateAdminMenu;
use App\Filament\Resources\AdminMenus\Pages\EditAdminMenu;
use App\Filament\Resources\AdminMenus\Pages\ListAdminMenus;
use App\Filament\Resources\AdminMenus\Schemas\AdminMenuForm;
use App\Filament\Resources\AdminMenus\Tables\AdminMenusTable;
use App\Models\AdminMenu;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AdminMenuResource extends Resource
{
    protected static ?string $model = AdminMenu::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?string $navigationLabel                  = '菜单管理';
    protected static ?string $modelLabel                       = '菜单';
    protected static ?string $pluralModelLabel                 = '菜单';
    protected static string | UnitEnum | null $navigationGroup = '后台管理';
    protected static ?int $navigationSort                      = 3;

    public static function form(Schema $schema): Schema
    {
        return AdminMenuForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AdminMenusTable::configure($table);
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
            'index'  => ListAdminMenus::route('/'),
            'create' => CreateAdminMenu::route('/create'),
            'edit'   => EditAdminMenu::route('/{record}/edit'),
        ];
    }
}
