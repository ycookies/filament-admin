<?php

namespace App\Filament\Resources\AdminMenus\Schemas;

use App\Models\AdminMenu;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Guava\IconPicker\Forms\Components\IconPicker;

class AdminMenuForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('基础信息')
                    ->schema([
                        Grid::make()
                            ->schema([
                                Select::make('panel')
                                    ->label('所属面板')
                                    ->options(fn (): array => AdminMenu::panelOptions())
                                    ->default(fn () => Filament::getCurrentPanel()?->getId())
                                    ->required()
                                    ->reactive()
                                    ->afterStateUpdated(function (callable $set) {
                                        $set('parent_id', null);
                                        $set('target', null);
                                    }),

                                Select::make('parent_id')
                                    ->label('父菜单')
                                    ->options(fn (callable $get, ?AdminMenu $record): array => AdminMenu::parentSelectOptions(
                                        $get('panel') ?? Filament::getCurrentPanel()?->getId(),
                                        $record?->getKey(),
                                    ))
                                    ->default(0)
                                    ->searchable()
                                    ->preload()
                                    ->nullable()
                                    ->hint('顶级菜单留空')
                                    ->reactive(),

                                TextInput::make('title')
                                    ->label('标题')
                                    ->required()
                                    ->maxLength(255),

                                Select::make('type')
                                    ->label('类型')
                                    ->options([
                                        AdminMenu::TYPE_GROUP    => '分组',
                                        AdminMenu::TYPE_RESOURCE => '资源',
                                        AdminMenu::TYPE_PAGE     => '页面',
                                        AdminMenu::TYPE_ROUTE    => '路由',
                                        AdminMenu::TYPE_URL      => '链接',
                                    ])
                                    ->default(AdminMenu::TYPE_ROUTE)
                                    ->required()
                                    ->reactive(),

                                IconPicker::make('icon')
                                    ->label('图标')
                                    ->gridSearchResults()
                                    ->iconsSearchResults(false),
                            ])
                            ->columns(2),
                    ]),

                Section::make('目标与路由')
                    ->schema([
                        Select::make('target')
                            ->label('资源')
                            ->options(function (callable $get): array {
                                $panelId = $get('panel');
                                if (empty($panelId)) {
                                    $panelId = Filament::getCurrentPanel()?->getId();
                                }
                                return AdminMenu::resourceOptions($panelId);
                            })
                            ->searchable()
                            ->preload()
                            ->hidden(fn (callable $get) => $get('type') !== AdminMenu::TYPE_RESOURCE)
                            ->required(fn (callable $get) => $get('type') === AdminMenu::TYPE_RESOURCE)
                            ->dehydrated(fn (callable $get) => $get('type') === AdminMenu::TYPE_RESOURCE)
                            ->reactive(),

                        Select::make('target_page')
                            ->label('页面')
                            ->statePath('target')
                            ->options(function (callable $get): array {
                                $panelId = $get('panel');
                                if (empty($panelId)) {
                                    $panelId = Filament::getCurrentPanel()?->getId();
                                }
                                return AdminMenu::pageOptions($panelId);
                            })
                            ->searchable()
                            ->preload()
                            ->hidden(fn (callable $get) => $get('type') !== AdminMenu::TYPE_PAGE)
                            ->required(fn (callable $get) => $get('type') === AdminMenu::TYPE_PAGE)
                            ->dehydrated(fn (callable $get) => $get('type') === AdminMenu::TYPE_PAGE)
                            ->reactive()
                            ->afterStateUpdated(fn (callable $set) => $set('target', null)),

                        TextInput::make('uri')
                            ->label('备用路径')
                            ->placeholder('可选，作为路由/链接的备用路径')
                            ->maxLength(255)
                            ->helperText('用于无法直接解析的路由或页面，留空则依据类型自动生成。'),
                    ])
                    ->columns(2),

                Section::make('展示与权限')
                    ->schema([
                        Grid::make()
                            ->schema([
                                TextInput::make('order')
                                    ->label('排序')
                                    ->numeric()
                                    ->default(0)
                                    ->required()
                                    ->helperText('数字越小越靠前。'),

                                Toggle::make('show')
                                    ->label('显示')
                                    ->default(true),

                                Toggle::make('is_collapsed')
                                    ->label('默认折叠')
                                    ->default(true)
                                    ->hidden(fn (callable $get) => $get('type') !== AdminMenu::TYPE_GROUP),

                                TextInput::make('badge')
                                    ->label('徽标文本')
                                    ->maxLength(20),

                                TextInput::make('badge_color')
                                    ->label('徽标颜色')
                                    ->placeholder('primary / success / danger ...')
                                    ->maxLength(20),

                                TextInput::make('permission')
                                    ->label('权限标识')
                                    ->placeholder('如: manage.users')
                                    ->helperText('留空则不限制权限。'),

                                TextInput::make('extension')
                                    ->label('扩展标识')
                                    ->placeholder('例如: filament')
                                    ->maxLength(50),
                            ])
                            ->columns(2),
                    ]),
            ]);
    }
}

