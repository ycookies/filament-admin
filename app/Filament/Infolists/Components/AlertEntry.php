<?php

namespace App\Filament\Infolists\Components;

use Closure;
use Filament\Infolists\Components\Entry;

class AlertEntry extends Entry
{
    protected bool | Closure $isLabelHidden = true;

    protected string $view = 'filament.infolists.components.alert-entry';

    protected string | Closure | null $style = 'info';

    protected bool | Closure $dismissible = false;

    protected bool | Closure $softColor = false;

    /**
     * @var array<int, string> | Closure
     */
    protected array | Closure $extraAlertClasses = [];

    public function style(string | Closure | null $style): static
    {
        $this->style = $style;

        return $this;
    }

    public function dismissible(bool | Closure $condition = true): static
    {
        $this->dismissible = $condition;

        return $this;
    }

    public function softColor(bool | Closure $condition = true): static
    {
        $this->softColor = $condition;

        return $this;
    }

    /**
     * @param  array<int, string> | Closure  $classes
     */
    public function alertClasses(array | Closure $classes): static
    {
        $this->extraAlertClasses = $classes;

        return $this;
    }

    public function getDefaultStyle(): ?string
    {
        $style = $this->evaluate($this->style);

        return is_string($style) ? $style : null;
    }

    public function getIsDismissible(): bool
    {
        return (bool) $this->evaluate($this->dismissible);
    }

    public function getUseSoftColor(): bool
    {
        return (bool) $this->evaluate($this->softColor);
    }

    /**
     * @return array<int, string>
     */
    public function getExtraAlertClasses(): array
    {
        $classes = $this->evaluate($this->extraAlertClasses);

        if (! is_array($classes)) {
            return [];
        }

        return array_values(array_filter(array_map(static fn ($value) => is_string($value) ? $value : null, $classes)));
    }
}


