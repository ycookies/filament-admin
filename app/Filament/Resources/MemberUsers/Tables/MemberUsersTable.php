<?php

namespace App\Filament\Resources\MemberUsers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Actions\CreateAction;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\TextInput;
class MemberUsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['store', 'level']))
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),

                ImageColumn::make('avatar')
                    ->label('头像')
                    ->circular()
                    ->defaultImageUrl(url('/dcat-admin/images/toux1.png'))
                    ->size(40),

                TextColumn::make('username')
                    ->label('用户名')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('nickname')
                    ->label('昵称')
                    ->searchable()
                    ->sortable()
                    ->default('-'),

                TextColumn::make('phone')
                    ->label('手机号')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->default('-'),

                BooleanColumn::make('is_active')
                    ->label('激活')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('lastLoginTime')
                    ->label('最后登录')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('注册时间')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->searchable(false)
            ->filters([
                Filter::make('username')
                    ->label('用户名')
                    ->schema([
                        TextInput::make('username')
                            ->label('用户名')
                            ->placeholder('请输入用户名')
                    ])->query(function (Builder $query, array $data) {
                        return $query->where('username', 'like', '%' . $data['username'] . '%');
                    }),
                TernaryFilter::make('status')
                    ->label('状态')
                    ->placeholder('全部')
                    ->trueLabel('正常')
                    ->falseLabel('禁用'),

                TernaryFilter::make('phoneVerified')
                    ->label('手机验证')
                    ->placeholder('全部')
                    ->trueLabel('已验证')
                    ->falseLabel('未验证'),

                TernaryFilter::make('emailVerified')
                    ->label('邮箱验证')
                    ->placeholder('全部')
                    ->trueLabel('已验证')
                    ->falseLabel('未验证'),

                TernaryFilter::make('is_certified')
                    ->label('实名认证')
                    ->placeholder('全部')
                    ->trueLabel('已认证')
                    ->falseLabel('未认证'),

                TernaryFilter::make('is_active')
                    ->label('激活状态')
                    ->placeholder('全部')
                    ->trueLabel('已激活')
                    ->falseLabel('未激活'),
                SelectFilter::make('vipId')
                    ->label('VIP等级')
                    ->relationship('level', 'level_name')
                    ->searchable()
                    ->preload(),
            ],layout: FiltersLayout::AboveContent)
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                CreateAction::make(),
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->groups([
                \Filament\Tables\Grouping\Group::make('store.store_name')
                    ->label('按店铺分组')
                    ->collapsible(),
                \Filament\Tables\Grouping\Group::make('level.level_name')
                    ->label('按VIP等级分组')
                    ->collapsible(),
            ]);
    }
}

