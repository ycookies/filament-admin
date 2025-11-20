<?php

namespace App\Support;

use App\Models\AdminMenu;
use Filament\Facades\Filament;
use Filament\Navigation\NavigationBuilder;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Illuminate\Support\Facades\Cache;

class AdminMenuNavigationGenerator
{
    protected ?string $panelId = null;

    protected ?int $cacheSeconds = null;

    public static function make(): self
    {
        return new self;
    }

    public function panel(?string $panelId): self
    {
        $this->panelId = $panelId;

        return $this;
    }

    public function cacheTime(?int $seconds): self
    {
        $this->cacheSeconds = $seconds;

        return $this;
    }

    public function toClosure(): \Closure
    {
        return fn (NavigationBuilder $builder): NavigationBuilder => $this($builder);
    }

    /**
     * Allows the instance to be passed directly to ->navigation().
     */
    public function __invoke(NavigationBuilder $builder): NavigationBuilder
    {
        $elements = $this->build();

        if (empty($elements)) {
            return $builder;
        }

        $groups = array_filter($elements, fn ($element) => $element instanceof NavigationGroup);
        $items  = array_filter($elements, fn ($element) => $element instanceof NavigationItem);

        if ($groups) {
            $builder->groups($groups);
        }

        if ($items) {
            $builder->items($items);
        }

        return $builder;
    }

    /**
     * Build the navigation element list.
     *
     * @return array<NavigationGroup|NavigationItem>
     */
    public function build(): array
    {
        $panelId = $this->panelId
            ?? Filament::getCurrentPanel()?->getId()
            ?? Filament::getDefaultPanel()?->getId();

        if (! $panelId) {
            return [];
        }

        $cacheSeconds = $this->cacheSeconds ?? (int) config('admin-menu.cache_seconds', 0);

        $menuData = $cacheSeconds <= 0
            ? AdminMenu::navigationDataForPanel($panelId)
            : Cache::remember(
                $this->cacheKey($panelId),
                now()->addSeconds($cacheSeconds),
                fn () => AdminMenu::navigationDataForPanel($panelId),
            );

        return AdminMenu::navigationElementsFromData($menuData);
    }

    public static function flush(?string $panelId = null): void
    {
        $panelId ??= Filament::getCurrentPanel()?->getId()
            ?? Filament::getDefaultPanel()?->getId();

        if (! $panelId) {
            return;
        }

        Cache::forget((new self)->cacheKey($panelId));
    }

    protected function cacheKey(string $panelId): string
    {
        return "admin-menu:navigation:{$panelId}";
    }
}

