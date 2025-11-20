<?php

namespace App\Filament\Pages;

use App\Models\ArticleCat;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use SolutionForest\FilamentTree\Pages\TreePage;

class ArticleCatTree extends TreePage
{
    protected static string $model = ArticleCat::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = '文章分类树';
    protected static ?string $title = '文章分类树';
    protected static int $maxDepth = 2;

    protected function getTreeToolbarActions(): array
    {
        return [
        ];
    }

    protected function getActions(): array
    {
        return [

            $this->getCreateAction(),

            // SAMPLE CODE, CAN DELETE
            //\Filament\Pages\Actions\Action::make('sampleAction'),
        ];
    }

    protected function getFormSchema(): array
    {
        return [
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
            ];
    }

    protected function getTreeQuery(): Builder
    {
        return ArticleCat::query()
            ->with(['store', 'children'])
            ->withCount('articles')
            ->ordered();
    }

    public function getTreeRecordTitle(?Model $record = null): string
    {
        if (! $record) {
            return '';
        }

        $articleCount = (int) ($record->articles_count ?? $record->articles()->count());
        $articleBadge = '';//$articleCount > 0 ? "（{$articleCount} 篇）" : '';

        return sprintf('[#%d] %s%s', $record->getKey(), $record->name ?? '未命名分类', $articleBadge);
    }

    public function getTreeRecordDescription(?Model $record = null): string|HtmlString|null
    {
        return null;
        if (! $record) {
            return null;
        }

        $segments = collect([
            $record->store?->store_name ? '店铺：' . $record->store->store_name : null,
            '排序：' . ($record->sort_order ?? 0),
            $record->description ? Str::limit($record->description, 60) : null,
        ])->filter();

        if ($segments->isEmpty()) {
            return null;
        }

        $content = $segments
            ->map(fn (string $segment) => '<span class="text-xs text-gray-500 dark:text-gray-400">' . e($segment) . '</span>')
            ->implode('<span class="mx-1 text-gray-300 dark:text-gray-600">|</span>');

        return new HtmlString($content);
    }

    public function getTreeRecordIcon(?Model $record = null): ?string
    {
        if (! $record) {
            return null;
        }

        $hasChildren = $record->relationLoaded('children')
            ? $record->children->isNotEmpty()
            : $record->children()->exists();

        return $hasChildren ? 'heroicon-o-folder' : 'heroicon-o-document-text';
    }

    protected function hasDeleteAction(): bool
    {
        return true;
    }

    protected function hasEditAction(): bool
    {
        return true;
    }

    protected function hasViewAction(): bool
    {
        return true;
    }
        
    // 设置顶部小部件
    protected function getHeaderWidgets(): array
    {
        return [];
    }

    // 设置底部小部件
    protected function getFooterWidgets(): array
    {
        return [];
    }

    // 设置节点默认折叠状态
    public function getNodeCollapsedState(?\Illuminate\Database\Eloquent\Model $record = null): bool
    {
        return false; // Start with all nodes collapsed
    }

    // CUSTOMIZE ICON OF EACH RECORD, CAN DELETE
    // public function getTreeRecordIcon(?\Illuminate\Database\Eloquent\Model $record = null): ?string
    // {
    //     return null;
    // }
}
