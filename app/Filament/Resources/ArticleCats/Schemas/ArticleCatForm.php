<?php

namespace App\Filament\Resources\ArticleCats\Schemas;

use App\Models\ArticleCat;
use App\Models\Store;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Filament\Support\Features\FeatureFlag; 

class ArticleCatForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('基本信息')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                   ->inlineLabel()
                                    ->label('分类名称')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpan(1),

                                Select::make('store_id')
                                    ->label('所属店铺')
                                    ->relationship('store', 'store_name')
                                    ->searchable()
                                    ->preload()
                                    ->columnSpan(1),

                                Select::make('parent_id')
                                    ->label('父分类')
                                    ->relationship('parent', 'name', fn (Builder $query, $record) => 
                                        $record ? $query->where('id', '!=', $record->id) : $query
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('选择父分类（留空为顶级分类）')
                                    ->helperText('选择父分类后，当前分类将成为子分类')
                                    ->columnSpan(1),

                                TextInput::make('sort_order')
                                    ->label('排序')
                                    ->numeric()
                                    ->default(0)
                                    ->helperText('数字越小越靠前')
                                    ->columnSpan(1),

                                Textarea::make('description')
                                    ->label('描述')
                                    ->rows(3)
                                    ->maxLength(500)
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }
}

