<?php

namespace App\Filament\Resources\Users\Tables;

use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('avatar_url')
                    ->label('头像')
                    ->formatStateUsing(function ($state, $record) {
                        return '<img src="' . e($record->avatar_url) . '" width="44" height="44" style="object-fit:cover;border-radius:44px;" alt="头像">';
                    })
                    ->html()
                    ->sortable(false)
                    ->searchable(false),
                TextColumn::make('name')
                    ->label('姓名')
                    ->searchable(),
                TextColumn::make('roles')
                    ->label('角色')
                    ->formatStateUsing(function ($record): string {
                        $roles = $record->roles()->pluck('alias')->toArray();
                        return empty($roles) ? '-' : implode('、', $roles);
                    })
                    ->badge()
                    ->color(function ($state): string {
                        if ($state === '-') return 'gray';

                        $roles = explode('、', $state);
                        if (in_array('admin', $roles)) return 'danger';
                        if (in_array('teacher', $roles)) return 'success';
                        if (in_array('student', $roles)) return 'info';
                        if (in_array('parent', $roles)) return 'warning';

                        return 'primary';
                    })
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        // Postgres-friendly case-insensitive search on related role names
                        return $query->whereHas('roles', function ($q) use ($search) {
                            $q->where('name', 'ILIKE', "%{$search}%");
                        });
                    }),
                TextColumn::make('identity')
                    ->label('身份')
                    ->formatStateUsing(function (string $state): string {
                        return match ($state) {
                            '0' => '管理员',
                            '1' => '教师',
                            '2' => '学生',
                            '3' => '家长',
                            default => '未知',
                        };
                    })
                    ->searchable(),
                TextColumn::make('phone')
                    ->label('手机号')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('已复制')
                    ->copyMessageDuration(1500),
                TextColumn::make('sex')
                    ->label('性别')
                    ->formatStateUsing(function (string $state): string {
                        return match ($state) {
                            '0' => '男',
                            '1' => '女',
                            default => '未知',
                        };
                    }),
                TextColumn::make('last_login_at')
                    ->label('最后登录')
                    ->since()
                    ->toggleable(),
                TextColumn::make('status')
                    ->label('状态')
                    ->formatStateUsing(fn($state): string => UserStatus::fromInt((int) $state)?->label() ?? '-')
                    ->badge()
                    ->color(fn($state): string => UserStatus::fromInt((int) $state)?->color() ?? 'gray')
                    ->toggleable(),
                IconColumn::make('is_active')
                    ->label('启用')
                    ->boolean()
                    ->alignCenter()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('创建时间')
                    ->dateTime('Y-m-d'),

            ])
            ->filters([
                SelectFilter::make('identity')
                    ->label('身份')
                    ->options([
                        '0' => '管理员',
                        '1' => '教师',
                        '2' => '学生',
                        '3' => '家长',
                    ]),
                SelectFilter::make('roles')
                    ->label('角色')
                    ->relationship('roles', 'name')
                    ->multiple()
                    ->preload(),
                SelectFilter::make('status')->label('状态')->options([
                    '1' => '已激活',      // activated
                    '0' => '封禁',        // banned
                    '2' => '未通过',      // disapproved
                    '3' => '待验证',      // pending_verification
                    '4' => '待审核',      // pending_approval
                ])

            ])
            ->recordActions([
                EditAction::make()->label('编辑'),
                DeleteAction::make()->label('删除'),
            ])
            ->recordUrl(null)
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('批量删除用户'),
                ]),
            ]);
    }
}
