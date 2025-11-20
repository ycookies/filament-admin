<?php

namespace App\Filament\Resources\AdminMenus\Pages;

use App\Filament\Resources\AdminMenus\AdminMenuResource;
use App\Models\AdminMenu;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListAdminMenus extends ListRecords
{
    protected static string $resource = AdminMenuResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            Action::make('sync')
                ->label('同步 Filament 菜单')
                ->icon('heroicon-o-arrow-path')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('同步 Filament 菜单')
                ->modalDescription('这将同步所有 Filament 资源、页面和导航组到菜单数据库。已存在的菜单将被更新。')
                ->action(function () {
                    $this->syncFilamentMenus();
                }),
        ];
    }

    protected function syncFilamentMenus(): void
    {
        $syncedCount = 0;
        $groupMap    = [];
        $order       = 1;

        // 定义导航组
        $groups = ['后台管理', '内容管理', '开发工具'];
        foreach ($groups as $groupTitle) {
            $groupMenu = AdminMenu::firstOrCreate(
                ['title' => $groupTitle, 'parent_id' => 0],
                [
                    'order'     => $order++,
                    'icon'      => null,
                    'uri'       => '#',
                    'extension' => 'filament',
                    'show'      => 1,
                ]
            );
            $groupMap[$groupTitle] = $groupMenu->id;
        }

        // 获取所有资源类
        $resourceNamespace = 'App\\Filament\\Resources\\';
        $resourcePath      = app_path('Filament/Resources');
        $resources         = $this->getClassesInDirectory($resourcePath, $resourceNamespace);
        
        foreach ($resources as $resource) {
            if (class_exists($resource) && is_subclass_of($resource, \Filament\Resources\Resource::class)) {
                if (!method_exists($resource, 'shouldRegisterNavigation') || $resource::shouldRegisterNavigation()) {
                    $this->syncResource($resource, $groupMap, $order++);
                    $syncedCount++;
                }
            }
        }

        // 获取所有页面类
        $pageNamespace = 'App\\Filament\\Pages\\';
        $pagePath      = app_path('Filament/Pages');
        $pages         = $this->getClassesInDirectory($pagePath, $pageNamespace);
        
        foreach ($pages as $page) {
            if (class_exists($page) && is_subclass_of($page, \Filament\Pages\Page::class)) {
                if (method_exists($page, 'shouldRegisterNavigation') && !$page::shouldRegisterNavigation()) {
                    continue;
                }
                $this->syncPage($page, $groupMap, $order++);
                $syncedCount++;
            }
        }

        Notification::make()
            ->title('同步完成')
            ->body("成功同步 {$syncedCount} 个菜单项")
            ->success()
            ->send();
    }

    protected function getClassesInDirectory(string $path, string $namespace): array
    {
        $classes = [];
        
        if (!is_dir($path)) {
            return $classes;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path, \RecursiveDirectoryIterator::SKIP_DOTS)
        );

        $basePath = realpath($path);
        
        foreach ($iterator as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $filePath     = $file->getRealPath();
                $relativePath = str_replace([$basePath . DIRECTORY_SEPARATOR, '.php'], '', $filePath);
                $relativePath = str_replace(DIRECTORY_SEPARATOR, '\\', $relativePath);
                $className    = $namespace . $relativePath;
                
                try {
                    if (class_exists($className)) {
                        $classes[] = $className;
                    }
                } catch (\Throwable $e) {
                    // 忽略无法加载的类
                    continue;
                }
            }
        }

        return $classes;
    }

    protected function syncResource(string $resource, array $groupMap, int $order): void
    {
        $label = $resource::getNavigationLabel() ?? $resource::getModelLabel() ?? class_basename($resource);
        $icon  = $this->getResourceIcon($resource);
        $group = $resource::getNavigationGroup();
        $sort  = $resource::getNavigationSort() ?? $order;
        $slug  = $resource::getSlug();
        
        $parentId = 0;
        if ($group && isset($groupMap[$group])) {
            $parentId = $groupMap[$group];
        }

        $uri = $slug ? "admin/{$slug}" : '#';

        AdminMenu::updateOrCreate(
            [
                'title' => $label,
                'uri'   => $uri,
            ],
            [
                'parent_id' => $parentId,
                'order'     => $sort,
                'icon'      => $icon,
                'uri'       => $uri,
                'extension' => 'filament',
                'show'      => 1,
            ]
        );
    }

    protected function syncPage(string $page, array $groupMap, int $order): void
    {
        $label = $page::getNavigationLabel() ?? $page::getTitle() ?? class_basename($page);
        $icon  = $this->getPageIcon($page);
        $group = $page::getNavigationGroup();
        $sort  = $page::getNavigationSort() ?? $order;
        $slug  = $page::getSlug();
        
        $parentId = 0;
        if ($group && isset($groupMap[$group])) {
            $parentId = $groupMap[$group];
        }

        $uri = $slug ? "admin/{$slug}" : '#';

        AdminMenu::updateOrCreate(
            [
                'title' => $label,
                'uri'   => $uri,
            ],
            [
                'parent_id' => $parentId,
                'order'     => $sort,
                'icon'      => $icon,
                'uri'       => $uri,
                'extension' => 'filament',
                'show'      => 1,
            ]
        );
    }

    protected function getResourceIcon(string $resource): ?string
    {
        if (!property_exists($resource, 'navigationIcon')) {
            return null;
        }
        
        $icon = $resource::$navigationIcon ?? null;
        
        if ($icon instanceof \BackedEnum) {
            $value = $icon->value;
            // 确保是完整的 heroicon 格式
            if (!str_starts_with($value, 'heroicon-')) {
                $value = 'heroicon-' . $value;
            }
            return $value;
        }
        
        if (is_string($icon)) {
            // 确保是完整的 heroicon 格式
            if (!str_starts_with($icon, 'heroicon-')) {
                $icon = 'heroicon-' . $icon;
            }
            return $icon;
        }
        
        return null;
    }

    protected function getPageIcon(string $page): ?string
    {
        if (!property_exists($page, 'navigationIcon')) {
            return null;
        }
        
        $icon = $page::$navigationIcon ?? null;
        
        if ($icon instanceof \BackedEnum) {
            $value = $icon->value;
            // 确保是完整的 heroicon 格式
            if (!str_starts_with($value, 'heroicon-')) {
                $value = 'heroicon-' . $value;
            }
            return $value;
        }
        
        if (is_string($icon)) {
            // 确保是完整的 heroicon 格式
            if (!str_starts_with($icon, 'heroicon-')) {
                $icon = 'heroicon-' . $icon;
            }
            return $icon;
        }
        
        return null;
    }
}
