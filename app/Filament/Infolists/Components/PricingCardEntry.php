<?php

namespace App\Filament\Infolists\Components;

use Closure;
use Filament\Infolists\Components\Entry;

class PricingCardEntry extends Entry
{
    protected bool | Closure $isLabelHidden = true;

    protected string $view = 'filament.infolists.components.pricing-card-entry';

    /**
     * @var string | Closure | null
     */
    protected string | Closure | null $buttonText = '订购';

    /**
     * @var string | Closure | null
     */
    protected string | Closure | null $buttonAction = null;

    /**
     * @var string | Closure | null
     */
    protected string | Closure | null $buttonUrl = null;

    /**
     * @var string | Closure | null
     */
    protected string | Closure | null $highlightBadge = null;

    /**
     * @var int | Closure
     */
    protected int | Closure $gridColumns = 4;

    public function buttonText(string | Closure | null $text): static
    {
        $this->buttonText = $text;

        return $this;
    }

    public function buttonAction(string | Closure | null $action): static
    {
        $this->buttonAction = $action;

        return $this;
    }

    public function buttonUrl(string | Closure | null $url): static
    {
        $this->buttonUrl = $url;

        return $this;
    }

    public function highlightBadge(string | Closure | null $badge): static
    {
        $this->highlightBadge = $badge;

        return $this;
    }

    public function gridColumns(int | Closure $columns): static
    {
        $this->gridColumns = $columns;

        return $this;
    }

    public function getButtonText(): ?string
    {
        return $this->evaluate($this->buttonText);
    }

    public function getButtonAction(): ?string
    {
        return $this->evaluate($this->buttonAction);
    }

    public function getButtonUrl(): ?string
    {
        return $this->evaluate($this->buttonUrl);
    }

    public function getHighlightBadge(): ?string
    {
        return $this->evaluate($this->highlightBadge);
    }

    public function getGridColumns(): int
    {
        return (int) $this->evaluate($this->gridColumns);
    }
}

