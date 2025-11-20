@php
    use Illuminate\Support\Arr;
    use Illuminate\Support\Js;

    $slides = collect(Arr::wrap($getState()))
        ->filter(fn ($slide) => filled($slide))
        ->map(function ($slide) {
            if (is_array($slide)) {
                return $slide;
            }

            return ['image' => $slide];
        })
        ->values();

    $baseOptions = [
        'loop' => true,
        'slidesPerView' => 1,
        'spaceBetween' => 16,
    ];

    $swiperOptions = array_replace_recursive($baseOptions, $getSwiperOptions());

    $paginationConfig = $swiperOptions['pagination'] ?? true;
    unset($swiperOptions['pagination']);

    $navigationConfig = $swiperOptions['navigation'] ?? true;
    unset($swiperOptions['navigation']);

    $showPagination = $paginationConfig !== false;
    $paginationOptions = is_array($paginationConfig) ? $paginationConfig : [];

    $showNavigation = $navigationConfig !== false;
    $navigationOptions = is_array($navigationConfig) ? $navigationConfig : [];

    $swiperOptions['pagination'] = $paginationOptions;
    $swiperOptions['navigation'] = $navigationOptions;
@endphp

<x-dynamic-component
    :component="$getEntryWrapperView()"
    :entry="$entry"
>
    @if ($slides->isNotEmpty())
        @once
            @push('styles')
                <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
            @endpush

            @push('scripts')
                <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
            @endpush
            <script>
                document.addEventListener('alpine:init', () => {
                    Alpine.data('filamentSwiper', ({ options, showPagination, showNavigation }) => ({
                        swiper: null,
                        options,
                        showPagination,
                        showNavigation,
                        init() {
                            this.$nextTick(() => this.mount());
                        },
                        mount() {
                            const boot = () => {
                                if (typeof Swiper === 'undefined') {
                                    requestAnimationFrame(boot);
                                    return;
                                }

                                const config = {
                                    ...(this.options ?? {}),
                                };

                                if (this.showPagination && this.$refs.pagination) {
                                    config.pagination = {
                                        el: this.$refs.pagination,
                                        clickable: true,
                                        ...((this.options ?? {}).pagination ?? {}),
                                    };
                                }

                                if (this.showNavigation && this.$refs.prev && this.$refs.next) {
                                    config.navigation = {
                                        prevEl: this.$refs.prev,
                                        nextEl: this.$refs.next,
                                        ...((this.options ?? {}).navigation ?? {}),
                                    };
                                }

                                this.swiper?.destroy(true, true);

                                this.swiper = new Swiper(this.$refs.container, config);
                            };

                            boot();
                        },
                        destroy() {
                            this.swiper?.destroy(true, true);
                            this.swiper = null;
                        },
                    }));
                });
            </script>
        @endonce

        <div
            wire:ignore
            x-data="filamentSwiper({
                options: {{ Js::from($swiperOptions) }},
                showPagination: {{ $showPagination ? 'true' : 'false' }},
                showNavigation: {{ $showNavigation ? 'true' : 'false' }},
            })"
            x-init="init()"
            {{ $getExtraAttributeBag()->class(['fi-swiper-entry']) }}
        >
            <div
                class="swiper"
                x-ref="container"
            >
                <div class="swiper-wrapper">
                    @foreach ($slides as $slide)
                        <div class="swiper-slide">
                            @php
                                $image = $slide['image'] ?? null;
                                $title = $slide['title'] ?? null;
                                $description = $slide['description'] ?? null;
                                $url = $slide['url'] ?? null;
                            @endphp

                            @if ($image)
                                <div class="overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-900">
                                    @if ($url)
                                        <a href="{{ $url }}" target="{{ $slide['target'] ?? '_self' }}" rel="{{ $slide['rel'] ?? 'noopener noreferrer' }}">
                                            <img
                                                src="{{ $image }}"
                                                alt="{{ $slide['alt'] ?? $title ?? '' }}"
                                                class="h-56 w-full object-cover sm:h-64"
                                            />
                                        </a>
                                    @else
                                        <img
                                            src="{{ $image }}"
                                            alt="{{ $slide['alt'] ?? $title ?? '' }}"
                                            class="h-56 w-full object-cover sm:h-64"
                                        />
                                    @endif
                                </div>
                            @elseif(isset($slide['html']))
                                {!! $slide['html'] !!}
                            @endif

                            @if ($title || $description)
                                <div class="mt-3 space-y-1 px-1 text-sm">
                                    @if ($title)
                                        <div class="font-medium text-gray-900 dark:text-gray-100">
                                            {{ $title }}
                                        </div>
                                    @endif

                                    @if ($description)
                                        <div class="text-gray-500 dark:text-gray-400">
                                            {{ $description }}
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if ($showNavigation)
                    <div class="swiper-button-prev" x-ref="prev"></div>
                    <div class="swiper-button-next" x-ref="next"></div>
                @endif

                @if ($showPagination)
                    <div class="swiper-pagination" x-ref="pagination"></div>
                @endif
            </div>
        </div>
@endif
</x-dynamic-component>
