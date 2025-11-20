<?php

namespace App\Filament\Resources\MemberUsers;

use App\Filament\Resources\MemberUsers\Pages\CreateMemberUser;
use App\Filament\Resources\MemberUsers\Pages\EditMemberUser;
use App\Filament\Resources\MemberUsers\Pages\ListMemberUsers;
use App\Filament\Resources\MemberUsers\Schemas\MemberUserForm;
use App\Filament\Resources\MemberUsers\Tables\MemberUsersTable;
use App\Models\MemberUser;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MemberUserResource extends Resource
{
    protected static ?string $model = MemberUser::class;
    
    protected static ?string $recordTitleAttribute = 'username';
    
    protected static ?string $modelLabel = '会员列表';
    
    protected static ?string $pluralModelLabel = '会员列表';
    
    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedUser;
    
    protected static string | UnitEnum | null $navigationGroup = '会员管理';
    
    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

    public static function form(Schema $schema): Schema
    {
        return MemberUserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MemberUsersTable::configure($table)->defaultSort('id', 'desc');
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
            'index'  => ListMemberUsers::route('/'),
            'create' => CreateMemberUser::route('/create'),
            'edit'   => EditMemberUser::route('/{record}/edit'),
        ];
    }
}

