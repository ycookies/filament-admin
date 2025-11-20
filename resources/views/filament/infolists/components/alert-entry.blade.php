@php
    use Illuminate\Contracts\Support\Htmlable;
    use Illuminate\Support\Arr;
    $rawAlerts = Arr::wrap($getState());

    $alerts = collect($rawAlerts)
        ->filter(fn ($alert) => filled($alert))
        ->map(function ($alert) {
            if (is_string($alert)) {
                return ['message' => $alert];
            }

            if (is_array($alert)) {
                return $alert;
            }

            if ($alert instanceof Htmlable) {
                return ['html' => $alert->toHtml()];
            }

            return ['message' => (string) $alert];
        })
        ->values();

    $defaultStyle = $getDefaultStyle() ?? 'info';
    $isDismissible = $getIsDismissible();
    $useSoftColor = $getUseSoftColor();
    $baseExtraClasses = $getExtraAlertClasses();

    $solidStyleMap = [
        'primary' => 'bg-primary-600/20 text-primary-900 border border-primary-500/40 dark:bg-primary-500/20 dark:text-primary-100 dark:border-primary-400/40',
        'secondary' => 'bg-gray-500/10 text-gray-800 border border-gray-500/30 dark:bg-gray-700/40 dark:text-gray-100 dark:border-gray-600/40',
        'success' => 'bg-success-500/15 text-success-800 border border-success-500/30 dark:bg-success-400/20 dark:text-success-100 dark:border-success-300/30',
        'danger' => 'bg-danger-500/15 text-danger-800 border border-danger-500/30 dark:bg-danger-500/20 dark:text-danger-100 dark:border-danger-400/30',
        'warning' => 'bg-warning-500/15 text-warning-900 border border-warning-500/40 dark:bg-warning-400/20 dark:text-warning-100 dark:border-warning-300/30',
        'info' => 'bg-info-500/15 text-info-900 border border-info-500/30 dark:bg-info-500/20 dark:text-info-100 dark:border-info-300/30',
        'light' => 'bg-white text-gray-900 border border-gray-200 dark:bg-gray-900 dark:text-gray-100 dark:border-gray-800',
        'dark' => 'bg-gray-900 text-gray-100 border border-gray-900 dark:bg-black dark:border-gray-800',
    ];

    $softStyleMap = [
        'primary' => 'bg-primary-500/10 text-primary-800 border border-primary-500/20 dark:bg-primary-500/20 dark:text-primary-100 dark:border-primary-400/30',
        'secondary' => 'bg-gray-500/10 text-gray-700 border border-gray-500/20 dark:bg-gray-700/40 dark:text-gray-100 dark:border-gray-600/30',
        'success' => 'bg-success-500/10 text-success-700 border border-success-500/20 dark:bg-success-500/20 dark:text-success-100 dark:border-success-400/30',
        'danger' => 'bg-danger-500/10 text-danger-700 border border-danger-500/20 dark:bg-danger-500/20 dark:text-danger-100 dark:border-danger-400/30',
        'warning' => 'bg-warning-500/10 text-warning-800 border border-warning-500/20 dark:bg-warning-500/20 dark:text-warning-100 dark:border-warning-300/30',
        'info' => 'bg-info-500/10 text-info-800 border border-info-500/20 dark:bg-info-500/20 dark:text-info-100 dark:border-info-300/30',
        'light' => 'bg-gray-50 text-gray-800 border border-gray-200 dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700',
        'dark' => 'bg-gray-800 text-gray-100 border border-gray-800 dark:bg-black dark:border-gray-900',
    ];
@endphp

<x-dynamic-component
    :component="$getEntryWrapperView()"
    :entry="$entry"
>
    @if ($alerts->isNotEmpty())
        <div class="space-y-3">
            @foreach ($alerts as $alert)
                @php
                    $styleKey = strtolower($alert['style'] ?? $defaultStyle);

                    if (! array_key_exists($styleKey, $solidStyleMap)) {
                        $styleKey = array_key_exists($defaultStyle, $solidStyleMap) ? $defaultStyle : 'info';
                    }

                    $title = $alert['title'] ?? $alert['heading'] ?? null;
                    $message = $alert['message'] ?? $alert['body'] ?? null;
                    $html = $alert['html'] ?? null;
                    $dismissible = (bool) ($alert['dismissible'] ?? $isDismissible);
                    $links = collect($alert['actions'] ?? $alert['links'] ?? [])
                        ->filter(fn ($link) => is_array($link) && filled($link['label'] ?? null))
                        ->values();
                    $extraClasses = array_merge(
                        $baseExtraClasses,
                        Arr::wrap($alert['class'] ?? $alert['classes'] ?? [])
                    );

                    $backgroundClasses = $useSoftColor ? ($softStyleMap[$styleKey] ?? $softStyleMap['info']) : ($solidStyleMap[$styleKey] ?? $solidStyleMap['info']);

                    $baseClasses = Arr::toCssClasses([
                        'fi-alert-entry',
                        'alert',
                        'alert-' . $styleKey,
                        $backgroundClasses,
                        $dismissible ? 'alert-dismissible relative pr-12' : null,
                        'rounded-xl px-4 py-3 leading-relaxed shadow-sm transition',
                    ]);

                    $extraClassesString = Arr::toCssClasses($extraClasses);
                    $cssClasses = trim($baseClasses . ' ' . $extraClassesString);
                @endphp

                <div
                    @if ($dismissible)
                        x-data="{ open: true }"
                        x-show="open"
                        x-transition.opacity
                    @endif
                    {{ $getExtraAttributeBag()->class($cssClasses) }}
                    role="alert"
                >
                    @if ($dismissible)
                        <button
                            type="button"
                            class="close absolute inset-y-0 right-3 flex items-center text-lg leading-none text-inherit opacity-60 transition hover:opacity-100 focus:outline-none"
                            aria-label="{{ __('Close alert') }}"
                            @click="open = false"
                        >
                            <span aria-hidden="true">&times;</span>
                        </button>
                    @endif

                    @if ($title)
                        <h4 class="alert-heading text-base font-semibold">
                            {{ $title }}
                        </h4>
                    @endif

                    @if ($html)
                        {!! $html !!}
                    @elseif ($message)
                        <p class="{{ $title ? 'mt-2' : '' }} mb-0">
                            {{ $message }}
                        </p>
                    @endif

                    @if ($links->isNotEmpty())
                        <div class="mt-3 flex flex-wrap gap-x-3 gap-y-2 text-sm font-medium">
                            @foreach ($links as $link)
                                @php
                                    $href = $link['url'] ?? $link['href'] ?? '#';
                                @endphp
                                <a
                                    href="{{ $href }}"
                                    @if (! empty($link['target'])) target="{{ $link['target'] }}" @endif
                                    @if (! empty($link['rel'])) rel="{{ $link['rel'] }}" @endif
                                    class="alert-link underline decoration-dashed underline-offset-2"
                                >
                                    {{ $link['label'] }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</x-dynamic-component>


