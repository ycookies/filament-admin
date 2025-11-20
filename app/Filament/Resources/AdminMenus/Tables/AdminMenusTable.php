<?php

namespace App\Filament\Resources\AdminMenus\Tables;

use App\Models\AdminMenu;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class AdminMenusTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('parent'))
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('title')
                    ->label('标题')
                    ->searchable()
                    ->formatStateUsing(fn (string $state, AdminMenu $record): string => str_repeat('-- ', $record->depth()) . $state),

                // 展示图标
                IconColumn::make('icon')
                    ->label('菜单图标')
                    ->icon(fn (?string $state) => filled($state) ? $state : null)
                    //->toggleable(isToggledHiddenByDefault: true),
                    ->color('primary'),

                TextColumn::make('type')
                    ->label('类型')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        AdminMenu::TYPE_GROUP    => '分组',
                        AdminMenu::TYPE_RESOURCE => '资源',
                        AdminMenu::TYPE_PAGE     => '页面',
                        AdminMenu::TYPE_ROUTE    => '路由',
                        AdminMenu::TYPE_URL      => '链接',
                        default                  => '未知',
                    }),

                IconColumn::make('icon')
                    ->label('图标')
                    ->icon(fn (?string $state) => filled($state) ? $state : null)
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('target')
                    ->label('目标')
                    ->formatStateUsing(function (?string $state, AdminMenu $record): ?string {
                        if (blank($state)) {
                            return $record->uri ?: null;
                        }

                        return match ($record->type) {
                            AdminMenu::TYPE_RESOURCE, AdminMenu::TYPE_PAGE => class_basename($state),
                            default => $state,
                        };
                    })
                    ->tooltip(fn (?string $state, AdminMenu $record) => $state ?? $record->uri)
                    ->copyable()
                    ->copyMessage('已复制')
                    ->copyMessageDuration(1500)
                    ->limit(40),

                TextColumn::make('badge')
                    ->label('徽标')
                    ->badge()
                    ->color(fn (?string $color) => $color ?: 'primary')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('permission')
                    ->label('权限')
                    ->badge()
                    ->color('warning')
                    ->toggleable(isToggledHiddenByDefault: true),

                ToggleColumn::make('show')
                    ->label('显示')
                    ->afterStateUpdated(function (Component $livewire, $state) {
                        // 回调，重新加载侧边栏和顶部栏
                        $livewire->dispatch('refresh-sidebar');
                        //\App\Support\AdminMenuNavigationGenerator::flush();
                    }),

                ToggleColumn::make('is_collapsed')
                    ->label('折叠')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('order')
                    ->label('排序')
                    ->numeric(),

                TextColumn::make('updated_at')
                    ->label('更新时间')
                    ->since()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('panel')
                    ->label('面板')
                    ->options(AdminMenu::panelOptions()),

                SelectFilter::make('type')
                    ->label('类型')
                    ->options([
                        AdminMenu::TYPE_GROUP    => '分组',
                        AdminMenu::TYPE_RESOURCE => '资源',
                        AdminMenu::TYPE_PAGE     => '页面',
                        AdminMenu::TYPE_ROUTE    => '路由',
                        AdminMenu::TYPE_URL      => '链接',
                    ]),

                TernaryFilter::make('show')
                    ->label('显示状态')
                    ->placeholder('全部')
                    ->trueLabel('显示')
                    ->falseLabel('隐藏'),

                SelectFilter::make('parent_id')
                    ->label('父菜单')
                    ->options(fn () => AdminMenu::parentSelectOptions())
                    ->searchable()
                    ->preload(),
            ])
            ->defaultSort('order', 'asc')
            ->recordActions([
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}

