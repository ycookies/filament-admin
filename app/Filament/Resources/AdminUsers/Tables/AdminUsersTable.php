<?php

namespace App\Filament\Resources\AdminUsers\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;
use Filament\Tables\Columns\ImageColumn;

class AdminUsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('avatar')
                    ->label('223')
                    ->disk('public')
                    ->visibility('public')
                    ->circular()
                    ->defaultImageUrl(url('/dcat-admin/images/toux1.png'))
                    ->size(40),
                TextColumn::make('username')
                    ->label(trans('admin-users.fields.username'))
                    ->searchable(),
                TextColumn::make('name')
                    ->label(trans('admin-users.fields.name'))
                    ->searchable(),
                TextColumn::make('email')
                    ->label(trans('admin-users.fields.email'))
                    ->searchable()
                    ->sortable(),
                ToggleColumn::make('is_active')
                    ->label(trans('admin-users.fields.is_active')),
                TextColumn::make('created_at')
                    ->label(trans('admin-users.fields.created_at'))
                    ->dateTime('Y-m-d H:i:s')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('is_active')
                    ->label(trans('admin-users.fields.is_active'))
                    ->options(trans('admin-users.options.status')),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
