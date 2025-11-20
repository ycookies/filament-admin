<?php

namespace App\Filament\Infolists\Components;

use Closure;
use Filament\Infolists\Components\Entry;

class SwiperEntry extends Entry
{
    protected bool | Closure $isLabelHidden = true;
    protected string $view = 'filament.infolists.components.swiper-entry';

    /**
     * @var array<string, mixed> | Closure
     */
    protected array | Closure $swiperOptions = [
        'loop'          => true,
        'slidesPerView' => 1,
        'spaceBetween'  => 16,
        'pagination'    => true,
        'navigation'    => true,
    ];

    /**
     * Pass custom Swiper.js options. Use `false` to disable pagination or navigation.
     */
    public function options(array | Closure $options): static
    {
        $this->swiperOptions = $options;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function getSwiperOptions(): array
    {
        $options = $this->evaluate($this->swiperOptions);

        if (! is_array($options)) {
            return [];
        }

        return $options;
    }
}