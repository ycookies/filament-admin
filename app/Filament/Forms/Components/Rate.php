<?php

namespace App\Filament\Forms\Components;

use Closure;
use Filament\Forms\Components\Field;

class Rate extends Field
{
    /**
     * @var view-string
     */
    protected string $view = 'filament.forms.components.rate';

    /**
     * Number of rating items (stars/characters)
     */
    protected int | Closure $count = 5;

    /**
     * Active/selected icon/character
     */
    protected string | Closure | null $activeIcon = null;

    /**
     * Inactive/unselected icon/character
     */
    protected string | Closure | null $inactiveIcon = null;

    /**
     * Whether to allow clearing the rating
     */
    protected bool | Closure $allowClear = true;

    /**
     * Icon size
     */
    protected string $iconSize = 'text-2xl';

    /**
     * Active color
     */
    protected string $activeColor = 'text-yellow-400';

    /**
     * Inactive color
     */
    protected string $inactiveColor = 'text-gray-300';

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->default(0);
    }

    /**
     * Set the number of rating items
     */
    public function count(int | Closure $count): static
    {
        $this->count = $count;

        return $this;
    }

    /**
     * Get the number of rating items
     */
    public function getCount(): int
    {
        return $this->evaluate($this->count);
    }

    /**
     * Set the active icon/character
     */
    public function activeIcon(string | Closure | null $icon): static
    {
        $this->activeIcon = $icon;

        return $this;
    }

    /**
     * Get the active icon/character
     */
    public function getActiveIcon(): string
    {
        $icon = $this->evaluate($this->activeIcon);
        
        return $icon ?? '★';
    }

    /**
     * Set the inactive icon/character
     */
    public function inactiveIcon(string | Closure | null $icon): static
    {
        $this->inactiveIcon = $icon;

        return $this;
    }

    /**
     * Get the inactive icon/character
     */
    public function getInactiveIcon(): string
    {
        $icon = $this->evaluate($this->inactiveIcon);
        
        return $icon ?? '☆';
    }

    /**
     * Set whether to allow clearing
     */
    public function allowClear(bool | Closure $allow = true): static
    {
        $this->allowClear = $allow;

        return $this;
    }

    /**
     * Get whether clearing is allowed
     */
    public function canClear(): bool
    {
        return $this->evaluate($this->allowClear);
    }

    /**
     * Set icon size
     */
    public function iconSize(string $size): static
    {
        $this->iconSize = $size;

        return $this;
    }

    /**
     * Get icon size
     */
    public function getIconSize(): string
    {
        return $this->iconSize;
    }

    /**
     * Set active color
     */
    public function activeColor(string $color): static
    {
        $this->activeColor = $color;

        return $this;
    }

    /**
     * Get active color
     */
    public function getActiveColor(): string
    {
        return $this->activeColor;
    }

    /**
     * Set inactive color
     */
    public function inactiveColor(string $color): static
    {
        $this->inactiveColor = $color;

        return $this;
    }

    /**
     * Get inactive color
     */
    public function getInactiveColor(): string
    {
        return $this->inactiveColor;
    }

    /**
     * Use stars (default)
     */
    public function stars(): static
    {
        return $this->activeIcon('★')->inactiveIcon('☆');
    }

    /**
     * Use heart icons
     */
    public function hearts(): static
    {
        return $this->activeIcon('❤️')->inactiveIcon('🤍');
    }

    /**
     * Use thumbs up
     */
    public function thumbsUp(): static
    {
        return $this->activeIcon('👍')->inactiveIcon('👍');
    }

    /**
     * Use emojis
     */
    public function emojis(string $active, string $inactive): static
    {
        return $this->activeIcon($active)->inactiveIcon($inactive);
    }

    /**
     * Use letters
     */
    public function letters(string $startLetter = 'A'): static
    {
        $active = strtoupper($startLetter);
        $inactive = strtolower($startLetter);
        
        return $this->activeIcon($active)->inactiveIcon($inactive);
    }

    /**
     * Use numbers
     */
    public function numbers(): static
    {
        return $this->activeIcon('1')->inactiveIcon('0');
    }

    /**
     * Use custom icon name (Heroicon)
     */
    public function icon(string $iconName): static
    {
        return $this->activeIcon($iconName)->inactiveIcon($iconName);
    }
}

