<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class AdminApiDocsWidget extends Widget
{
    protected static bool $isDiscovered = false;
    
    protected string $view = 'filament.widgets.admin-api-docs-widget';
    
    protected int | string | array $columnSpan = [
        'default' => 1,
        'sm'      => 1,
        'md'      => 1,
        'lg'      => 1,
    ];
}

