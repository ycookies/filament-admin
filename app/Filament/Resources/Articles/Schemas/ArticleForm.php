<?php

namespace App\Filament\Resources\Articles\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use App\Filament\Infolists\Components\AlertEntry;
class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                AlertEntry::make('alerts')
                        ->dismissible()        // default dismissible flag
                        ->softColor()          // use the pastel palette unless alert overrides it
                        ->alertClasses(['shadow-lg']) // extra Tailwind/utility classes for every alert
                        ->state(fn ($record) => [
                            [
                                'style' => 'success',
                                'title' => '操作成功',
                                'message' => '新插件已经成功安装。',
                                'links' => [
                                    ['label' => '查看详情', 'url' => '#'],
                                ],
                            ],
                            [
                                'style' => 'warning',
                                'dismissible' => true,      // overrides the default
                                'html' => '<p>检测到 <strong>2</strong> 个待处理任务，请尽快处理。</p>',
                                'actions' => [
                                    ['label' => '立即处理', 'url' => url('/tasks'), 'target' => '_blank'],
                                ],
                            ],
                        ]),
                TextInput::make('title')->label('Title')->required(), // ->inlineLabel()
                TextInput::make('title_as')->label('Title AS')->required(),
                Textarea::make('contents')->label('Contents')->required(),
                TextInput::make('writer')->label('Writer')->required(),
                TextInput::make('keywords')->label('Keywords')->required(),
                TextInput::make('seotitle')->label('SEO Title')->required(),
                TextInput::make('description')->label('Description')->required(),
                Toggle::make('status')->label('Status')->required(),
                Toggle::make('is_file')->label('Is File')->required(),
                Toggle::make('is_sale')->label('Is Sale')->required(),
                TextInput::make('sale_price')->label('Sale Price')->required(),
                TextInput::make('sale_price_vip')->label('VIP Price')->required(),
                Toggle::make('is_top')->label('Is Top')->required(),
                Toggle::make('is_hot')->label('Is Hot')->required(),
                Toggle::make('is_new')->label('Is New')->required(),
            ]);
    }
}
