<?php

namespace App\Support;

use App\Models\AdminMenu;
use Filament\Facades\Filament;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Illuminate\Support\Facades\Cache;

class AdminMenuNavigation
{
    public function __construct(
        protected string $panelId,
    ) {
    }

    /**
     * @return array<NavigationGroup|NavigationItem>
     */
    public function build(): array
    {
        $ttl = (int) config('admin-menu.cache_seconds', 0);

        if ($ttl <= 0) {
            return $this->resolve();
        }

        return Cache::remember(
            $this->cacheKey(),
            now()->addSeconds($ttl),
            fn () => $this->resolve(),
        );
    }

    public static function forCurrentPanel(): self
    {
        $panel = Filament::getCurrentPanel()
            ?? Filament::getDefaultPanel();

        return new self($panel->getId());
    }

    protected function resolve(): array
    {
        return AdminMenu::query()
            ->forPanel($this->panelId)
            ->visible()
            ->where('parent_id', 0)
            ->orderBy('order', 'asc')
            ->with(['childrenRecursive' => fn ($query) => $query->ordered()->visible()])
            ->get()
            ->map(fn (AdminMenu $menu) => $menu->toNavigationElement())
            ->filter()
            ->values()
            ->all();
    }

    protected function cacheKey(): string
    {
        return "admin_menu:navigation:{$this->panelId}";
    }

    public static function flush(?string $panelId = null): void
    {
        if ($panelId === null) {
            $panel = Filament::getCurrentPanel()
                ?? Filament::getDefaultPanel();

            $panelId = $panel?->getId();
        }

        if (! $panelId) {
            return;
        }

        Cache::forget("admin_menu:navigation:{$panelId}");
    }
}

