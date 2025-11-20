<?php

namespace App\Filament\Resources\ArticleCats\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ArticleCatsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['parent', 'store']))
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('name')
                    ->label('分类名称')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),

                SelectColumn::make('parent_id')
                    ->label('父分类')
                    ->optionsRelationship('parent', 'name', fn (Builder $query, $record) => 
                        $record ? $query->where('id', '!=', $record->id) : $query
                    )
                    ->searchable()
                    //->preload()
                    ->placeholder('顶级分类（留空）')
                    ->sortable(),

                TextColumn::make('store.store_name')
                    ->label('所属店铺')
                    ->sortable()
                    ->searchable()
                    ->placeholder('—'),

                TextColumn::make('depth')
                    ->label('层级')
                    ->badge()
                    ->color(fn (int $state): string => match ($state) {
                        0 => 'success',
                        1 => 'info',
                        2 => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('sort_order')
                    ->label('排序')
                    ->sortable()
                    ->alignCenter(),

                TextColumn::make('articles_count')
                    ->label('文章数量')
                    ->counts('articles')
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                TextColumn::make('description')
                    ->label('描述')
                    ->limit(30)
                    ->tooltip(fn ($record) => $record->description)
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('创建时间')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('parent_id')
                    ->label('父分类')
                    ->relationship('parent', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('store_id')
                    ->label('所属店铺')
                    ->relationship('store', 'store_name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order', 'asc');
    }
}

