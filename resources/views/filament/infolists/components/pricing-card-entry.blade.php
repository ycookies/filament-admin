@php
    use Illuminate\Support\Arr;

    $pricingPlans = collect(Arr::wrap($getState()))
        ->filter(fn ($plan) => filled($plan))
        ->map(function ($plan) {
            if (is_array($plan)) {
                return $plan;
            }

            return ['title' => (string) $plan];
        })
        ->values();

    $columns = $getGridColumns();
    $buttonText = $getButtonText() ?? '订购';
    $buttonAction = $getButtonAction();
    $buttonUrl = $getButtonUrl();
    $highlightBadge = $getHighlightBadge();

    $gridCols = match ($columns) {
        1 => 'grid-cols-1',
        2 => 'grid-cols-1 md:grid-cols-2',
        3 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-3',
        4 => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4',
        default => 'grid-cols-1 md:grid-cols-2 lg:grid-cols-4',
    };

    $containerClasses = Arr::toCssClasses([
        'fi-pricing-card-entry',
        'grid',
        $gridCols,
        'gap-6',
    ]);
@endphp

<x-dynamic-component
    :component="$getEntryWrapperView()"
    :entry="$entry"
>
    @if ($pricingPlans->isNotEmpty())
        <div {{ $getExtraAttributeBag()->class($containerClasses) }}>
            @foreach ($pricingPlans as $plan)
                    @php
                        $title = $plan['title'] ?? '计划';
                        $price = $plan['price'] ?? $plan['amount'] ?? 0;
                        $currency = $plan['currency'] ?? '¥';
                        $seats = $plan['seats'] ?? $plan['seat_capacity'] ?? null;
                        $features = collect($plan['features'] ?? [])->map(function ($feature) {
                            if (is_string($feature)) {
                                return ['name' => $feature, 'included' => true];
                            }
                            if (is_array($feature)) {
                                return [
                                    'name' => $feature['name'] ?? $feature['label'] ?? '',
                                    'included' => $feature['included'] ?? $feature['enabled'] ?? true,
                                ];
                            }
                            return ['name' => '', 'included' => false];
                        })->filter(fn ($f) => !empty($f['name']));
                        $isHighlighted = $plan['highlighted'] ?? $plan['recommended'] ?? false;
                        $badge = $plan['badge'] ?? $highlightBadge;
                        $extraText = $plan['extra_text'] ?? $plan['description'] ?? null;
                        $buttonLabel = $plan['button_text'] ?? $plan['button_label'] ?? $buttonText;
                        $buttonActionPlan = $plan['button_action'] ?? $buttonAction;
                        $buttonUrlPlan = $plan['button_url'] ?? $plan['url'] ?? $buttonUrl;
                        $buttonColor = $plan['button_color'] ?? ($isHighlighted ? 'success' : 'gray');

                        $cardClasses = Arr::toCssClasses([
                            'fi-pricing-card',
                            'relative',
                            'flex',
                            'flex-col',
                            'rounded-xl',
                            'border',
                            'p-6',
                            'shadow-sm',
                            'transition-all',
                            'hover:shadow-md',
                            $isHighlighted ? 'ring-2 ring-success-500 dark:ring-success-400' : null,
                            'bg-white dark:bg-gray-800',
                            'border-gray-200 dark:border-gray-700',
                        ]);
                    @endphp

                    <div {{ $getExtraAttributeBag()->class($cardClasses) }}>
                        @if ($isHighlighted && $badge)
                            @php
                                $badgeContainerClasses = Arr::toCssClasses([
                                    'fi-pricing-card-badge-container',
                                    'absolute',
                                    '-right-2',
                                    '-top-2',
                                ]);

                                $badgeClasses = Arr::toCssClasses([
                                    'fi-pricing-card-badge',
                                    'inline-flex',
                                    'items-center',
                                    'rounded-full',
                                    'bg-success-500',
                                    'px-2.5',
                                    'py-0.5',
                                    'text-xs',
                                    'font-medium',
                                    'text-white',
                                ]);

                                $badgeIconClasses = Arr::toCssClasses([
                                    'fi-pricing-card-badge-icon',
                                    'mr-1',
                                    'h-3',
                                    'w-3',
                                ]);
                            @endphp
                            <div {{ $getExtraAttributeBag()->class($badgeContainerClasses) }}>
                                <span {{ $getExtraAttributeBag()->class($badgeClasses) }}>
                                    <svg {{ $getExtraAttributeBag()->class($badgeIconClasses) }} fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    {{ $badge }}
                                </span>
                            </div>
                        @endif

                        <div class="flex-1">
                            @php
                                $titleClasses = Arr::toCssClasses([
                                    'fi-pricing-card-title',
                                    'text-lg',
                                    'font-semibold',
                                    'text-gray-900 dark:text-gray-100',
                                ]);

                                $priceClasses = Arr::toCssClasses([
                                    'fi-pricing-card-price',
                                    'text-3xl',
                                    'font-bold',
                                    'text-gray-900 dark:text-gray-100',
                                ]);

                                $seatsClasses = Arr::toCssClasses([
                                    'fi-pricing-card-seats',
                                    'mt-2',
                                    'text-sm',
                                    'text-gray-600 dark:text-gray-400',
                                ]);
                            @endphp
                            <h3 {{ $getExtraAttributeBag()->class($titleClasses) }}>
                                {{ $title }}
                            </h3>

                            <div class="mt-4">
                                <div class="flex items-baseline">
                                    <span {{ $getExtraAttributeBag()->class($priceClasses) }}>
                                        {{ $currency }}{{ number_format($price, 0) }}
                                    </span>
                                </div>

                                @if ($seats)
                                    <p {{ $getExtraAttributeBag()->class($seatsClasses) }}>
                                        {{ $seats }}人坐席
                                    </p>
                                @endif
                            </div>

                            @if ($features->isNotEmpty())
                                @php
                                    $featureListClasses = Arr::toCssClasses([
                                        'fi-pricing-card-features',
                                        'mt-6',
                                        'space-y-3',
                                    ]);

                                    $featureItemClasses = Arr::toCssClasses([
                                        'fi-pricing-card-feature',
                                        'flex',
                                        'items-start',
                                    ]);

                                    $featureTextClasses = Arr::toCssClasses([
                                        'fi-pricing-card-feature-text',
                                        'text-sm',
                                        'text-gray-700 dark:text-gray-300',
                                    ]);

                                    $iconCheckClasses = Arr::toCssClasses([
                                        'fi-pricing-card-icon-check',
                                        'mr-2',
                                        'h-5',
                                        'w-5',
                                        'flex-shrink-0',
                                        'text-success-500',
                                    ]);

                                    $iconCrossClasses = Arr::toCssClasses([
                                        'fi-pricing-card-icon-cross',
                                        'mr-2',
                                        'h-5',
                                        'w-5',
                                        'flex-shrink-0',
                                        'text-danger-500',
                                    ]);
                                @endphp
                                <ul {{ $getExtraAttributeBag()->class($featureListClasses) }}>
                                    @foreach ($features as $feature)
                                        <li {{ $getExtraAttributeBag()->class($featureItemClasses) }}>
                                            @if ($feature['included'])
                                                <svg {{ $getExtraAttributeBag()->class($iconCheckClasses) }} fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                                </svg>
                                            @else
                                                <svg {{ $getExtraAttributeBag()->class($iconCrossClasses) }} fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                                                </svg>
                                            @endif
                                            <span {{ $getExtraAttributeBag()->class($featureTextClasses) }}>
                                                {{ $feature['name'] }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            @if ($extraText)
                                @php
                                    $extraTextClasses = Arr::toCssClasses([
                                        'fi-pricing-card-extra-text',
                                        'mt-4',
                                        'text-sm',
                                        'text-gray-600 dark:text-gray-400',
                                    ]);
                                @endphp
                                <p {{ $getExtraAttributeBag()->class($extraTextClasses) }}>
                                    {{ $extraText }}
                                </p>
                            @endif
                        </div>

                        <div class="mt-6">
                            @php
                                $buttonClasses = Arr::toCssClasses([
                                    'fi-pricing-card-button',
                                    'block',
                                    'w-full',
                                    'rounded-lg',
                                    'px-4',
                                    'py-2',
                                    'text-center',
                                    'text-sm',
                                    'font-medium',
                                    'transition-colors',
                                    $isHighlighted
                                        ? 'bg-success-600 text-white hover:bg-success-700 dark:bg-success-500 dark:hover:bg-success-600'
                                        : 'bg-gray-100 text-gray-900 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-100 dark:hover:bg-gray-600',
                                ]);
                            @endphp
                            @if ($buttonUrlPlan)
                                <a
                                    href="{{ $buttonUrlPlan }}"
                                    {{ $getExtraAttributeBag()->class($buttonClasses) }}
                                >
                                    {{ $buttonLabel }}
                                </a>
                            @elseif ($buttonActionPlan)
                                <button
                                    type="button"
                                    wire:click="{{ $buttonActionPlan }}"
                                    {{ $getExtraAttributeBag()->class($buttonClasses) }}
                                >
                                    {{ $buttonLabel }}
                                </button>
                            @else
                                <button
                                    type="button"
                                    {{ $getExtraAttributeBag()->class($buttonClasses) }}
                                >
                                    {{ $buttonLabel }}
                                </button>
                            @endif
                        </div>
                    </div>
            @endforeach
        </div>
    @endif
</x-dynamic-component>

