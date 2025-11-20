<?php

namespace App\Filament\Forms\Components;

use Closure;
use Filament\Forms\Components\Radio;

class RadioButton extends Radio
{
    /**
     * @var view-string
     */
    protected string $view = 'filament.forms.components.radio-button';

    /**
     * Selected background color
     */
    protected string $selectedColor = '#3b82f6';

    /**
     * Selected text color
     */
    protected string $selectedTextColor = '#ffffff';

    /**
     * Unselected background color
     */
    protected string $unselectedColor = '#ffffff';

    /**
     * Unselected text color
     */
    protected string $unselectedTextColor = '#374151';

    /**
     * Border color
     */
    protected string $borderColor = '#e5e7eb';

    /**
     * Set selected background color
     */
    public function selectedColor(string $color): static
    {
        $this->selectedColor = $color;

        return $this;
    }

    /**
     * Get selected background color
     */
    public function getSelectedColor(): string
    {
        return $this->selectedColor;
    }

    /**
     * Set selected text color
     */
    public function selectedTextColor(string $color): static
    {
        $this->selectedTextColor = $color;

        return $this;
    }

    /**
     * Get selected text color
     */
    public function getSelectedTextColor(): string
    {
        return $this->selectedTextColor;
    }

    /**
     * Set unselected background color
     */
    public function unselectedColor(string $color): static
    {
        $this->unselectedColor = $color;

        return $this;
    }

    /**
     * Get unselected background color
     */
    public function getUnselectedColor(): string
    {
        return $this->unselectedColor;
    }

    /**
     * Set unselected text color
     */
    public function unselectedTextColor(string $color): static
    {
        $this->unselectedTextColor = $color;

        return $this;
    }

    /**
     * Get unselected text color
     */
    public function getUnselectedTextColor(): string
    {
        return $this->unselectedTextColor;
    }

    /**
     * Set border color
     */
    public function borderColor(string $color): static
    {
        $this->borderColor = $color;

        return $this;
    }

    /**
     * Get border color
     */
    public function getBorderColor(): string
    {
        return $this->borderColor;
    }
}

