<?php

namespace App\Filament\Forms\Components;

use Closure;
use Filament\Forms\Components\CheckboxList;

class ImageCheckbox extends CheckboxList
{
    /**
     * @var view-string
     */
    protected string $view = 'filament.forms.components.image-checkbox';

    /**
     * Options with icons/images
     * Format: ['value' => ['label' => 'Label', 'icon' => 'icon-path', 'badge' => 'BETA']]
     */
    protected array $iconOptions = [];

    /**
     * Icon size
     */
    protected string $iconSize = 'w-12 h-12';

    /**
     * Grid columns
     */
    protected int | Closure | null $gridColumns = null;

    /**
     * Set options with icons
     * 
     * @param array $options Format: ['value' => ['label' => 'Label', 'icon' => 'icon-path', 'badge' => 'BETA']]
     */
    public function iconOptions(array $options): static
    {
        $this->iconOptions = $options;
        
        // Extract labels for the parent options
        $labels = [];
        foreach ($options as $value => $config) {
            $labels[$value] = $config['label'] ?? $config;
        }
        
        $this->options($labels);
        
        return $this;
    }

    /**
     * Get icon options
     */
    public function getIconOptions(): array
    {
        return $this->iconOptions;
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
     * Set grid columns
     */
    public function gridColumns(int | Closure | null $columns): static
    {
        $this->gridColumns = $columns;
        
        return $this;
    }

    /**
     * Get grid columns
     */
    public function getGridColumns(): ?int
    {
        return $this->evaluate($this->gridColumns);
    }

    /**
     * Get icon for a specific option value
     */
    public function getIconForOption($value): ?string
    {
        return $this->iconOptions[$value]['icon'] ?? null;
    }

    /**
     * Get badge for a specific option value
     */
    public function getBadgeForOption($value): ?string
    {
        return $this->iconOptions[$value]['badge'] ?? null;
    }
}

