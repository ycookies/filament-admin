<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;
use Filament\Support\Facades\FilamentIcon;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsIconAlias;
use Filament\Widgets\Widget;
use Filament\Widgets\WidgetConfiguration;
use Illuminate\Contracts\Support\Htmlable;
use App\Filament\Widgets\AdminApiDocsWidget;
use App\Filament\Widgets\SellerApiDocsWidget;
use App\Filament\Widgets\MemberApiDocsWidget;

class OpenapiDocs extends Page
{
    // protected string $view = 'filament.pages.openapi-docs';

    protected static ?string $navigationLabel                         = '开放接口文档';
    protected static \BackedEnum|string|null $navigationIcon          = 'heroicon-o-document-text';
    protected static \BackedEnum|string|null $activeNavigationIcon    = 'heroicon-s-document-text';
    protected static ?int $navigationSort                             = 10;
    protected static ?string $modelLabel                              = '开放接口文档';
    protected static ?string $pluralModelLabel                        = '开放接口文档';

    public static function getNavigationGroup(): ?string
    { 
        return '开发工具';
    }
    
    public function getTitle(): string
    {
        return '开放接口文档';
    }

    public function getDescription(): string
    {
        return '自动生成开放接口文档';
    }

    public function getWidgets(): array
    {
        return [
            AdminApiDocsWidget::class,
            SellerApiDocsWidget::class,
            MemberApiDocsWidget::class,
        ];
    }

    public function getVisibleWidgets(): array
    {
        return $this->filterVisibleWidgets($this->getWidgets());
    }
    /**
     * @return int | array<string, ?int>
     */
    public function getColumns(): int | array
    {
        return 4;
    }
    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                ...(method_exists($this, 'getFiltersForm') ? [$this->getFiltersFormContentComponent()] : []),
                $this->getWidgetsContentComponent(),
            ]);
    }

    public function getFiltersFormContentComponent(): Component
    {
        return EmbeddedSchema::make('filtersForm');
    }

    public function getWidgetsContentComponent(): Component
    {
        return Grid::make([
            'default' => 1,
            'sm'      => 2,
            'md'      => 3,
            'lg'      => 3,
        ])
            ->schema(fn (): array => $this->getWidgetsSchemaComponents($this->getWidgets()));
    }
}
