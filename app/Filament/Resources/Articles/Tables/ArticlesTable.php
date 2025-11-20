<?php

namespace App\Filament\Resources\Articles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\BooleanColumn;
class ArticlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
            TextColumn::make('id')->label('ID')->sortable(),
            TextColumn::make('store_id')->label('Store ID')->sortable(),
            TextColumn::make('user_id')->label('User ID')->sortable(),
            TextColumn::make('cat_id')->label('Category ID')->sortable(),
            BooleanColumn::make('tuijian')->label('Recommended'),
            TextColumn::make('click')->label('Clicks')->sortable(),
            TextColumn::make('title')->label('Title')->limit(30)->searchable(),
            TextColumn::make('title_as')->label('Title (Alternative)')->limit(30),
            TextColumn::make('contents')->label('Contents')->limit(50),
            TextColumn::make('writer')->label('Writer')->limit(20),
            TextColumn::make('keywords')->label('Keywords')->limit(30),
            TextColumn::make('seotitle')->label('SEO Title')->limit(30),
            TextColumn::make('description')->label('Description')->limit(50),
            BooleanColumn::make('status')->label('Status'),
            BooleanColumn::make('is_file')->label('With File'),
            BooleanColumn::make('is_sale')->label('For Sale'),
            TextColumn::make('sale_price')->label('Sale Price')->money('CNY'),
            TextColumn::make('sale_price_vip')->label('VIP Price')->money('CNY'),
            BooleanColumn::make('is_top')->label('Top'),
            BooleanColumn::make('is_hot')->label('Hot'),
            BooleanColumn::make('is_new')->label('New'),
            ])
            ->filters([
                //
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
