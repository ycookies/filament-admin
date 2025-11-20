@php
    use Filament\Support\Enums\GridDirection;
    use Illuminate\View\ComponentAttributeBag;

    $fieldWrapperView = $getFieldWrapperView();
    $extraInputAttributeBag = $getExtraInputAttributeBag();
    $gridDirection = $getGridDirection() ?? GridDirection::Column;
    $id = $getId();
    $isDisabled = $isDisabled();
    $statePath = $getStatePath();
    $wireModelAttribute = $applyStateBindingModifiers('wire:model');
    $iconOptions = $getIconOptions();
    $iconSize = $getIconSize();
    $gridColumns = $getGridColumns() ?? 4;
    $state = $getState() ?? [];
@endphp

@once
<style>
    .fi-image-checkbox-container {
        display: grid;
        gap: 1rem;
    }
    
    .fi-image-checkbox-card {
        position: relative;
        cursor: pointer;
        border: 2px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 1rem;
        background: white;
        transition: all 0.2s;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 120px;
    }
    
    .dark .fi-image-checkbox-card {
        background: #1f2937;
        border-color: #374151;
    }
    
    .fi-image-checkbox-card:hover {
        border-color: #3b82f6;
    }
    
    .dark .fi-image-checkbox-card:hover {
        border-color: #60a5fa;
    }
    
    .fi-image-checkbox-card.selected {
        border-color: #3b82f6;
        border-width: 2px;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }
    
    .dark .fi-image-checkbox-card.selected {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.2);
    }
    
    .fi-image-checkbox-card input[type="checkbox"] {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }
    
    .fi-image-checkbox-card.disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    
    .fi-image-checkbox-icon {
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .fi-image-checkbox-icon img,
    .fi-image-checkbox-icon svg {
        width: 3rem;
        height: 3rem;
    }
    
    .fi-image-checkbox-label {
        font-size: 0.875rem;
        font-weight: 500;
        text-align: center;
        color: #111827;
    }
    
    .dark .fi-image-checkbox-label {
        color: #f9fafb;
    }
    
    .fi-image-checkbox-badge {
        position: absolute;
        top: 0.5rem;
        left: 0.5rem;
        background: #6b7280;
        color: white;
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem;
        font-weight: 500;
        z-index: 2;
    }
    
    .dark .fi-image-checkbox-badge {
        background: #4b5563;
    }
    
    .fi-image-checkbox-checkmark {
        position: absolute;
        top: 0.5rem;
        right: 0.5rem;
        width: 1.5rem;
        height: 1.5rem;
        background: #3b82f6;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 3;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    .dark .fi-image-checkbox-checkmark {
        background: #60a5fa;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }
    
    .fi-image-checkbox-checkmark svg {
        width: 1rem;
        height: 1rem;
        color: white;
    }
    
    .fi-image-checkbox-card:not(.selected) .fi-image-checkbox-checkmark {
        display: none;
    }
</style>
@endonce

<x-dynamic-component :component="$fieldWrapperView" :field="$field">
    <div
        class="fi-image-checkbox-container"
        style="grid-template-columns: repeat({{ $gridColumns }}, minmax(0, 1fr));"
    >
        @foreach ($getOptions() as $value => $label)
            @php
                $inputAttributes = $extraInputAttributeBag
                    ->merge([
                        'disabled' => $isDisabled || $isOptionDisabled($value, $label),
                        'id' => $id . '-' . $value,
                        'name' => $id,
                        'value' => $value,
                        $wireModelAttribute => $statePath,
                    ], escape: false);
                
                $icon = $getIconForOption($value);
                $badge = $getBadgeForOption($value);
                $optionConfig = $iconOptions[$value] ?? [];
                $isChecked = in_array($value, $state);
            @endphp

            <label 
                class="fi-image-checkbox-card @if(!$isDisabled && !$isOptionDisabled($value, $label)) cursor-pointer @endif @if($isChecked) selected @endif @if($isDisabled || $isOptionDisabled($value, $label)) disabled @endif"
                x-data="{ 
                    statePath: @js($statePath),
                    value: @js($value),
                    isSelected: @js($isChecked)
                }"
                x-effect="
                    const state = $wire.get(statePath);
                    isSelected = Array.isArray(state) && state.includes(value);
                "
                x-bind:class="{ 'selected': isSelected }"
            >
                <input
                    type="checkbox"
                    {{ $inputAttributes }}
                />

                @if($badge)
                    <span class="fi-image-checkbox-badge">{{ $badge }}</span>
                @endif

                {{-- Checkmark icon --}}
                <div class="fi-image-checkbox-checkmark" x-show="isSelected">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </div>

                <div class="fi-image-checkbox-icon">
                    @if($icon)
                        @if(str_starts_with($icon, '<svg') || str_starts_with($icon, '<img') || str_starts_with($icon, 'http') || str_ends_with($icon, '.svg') || str_ends_with($icon, '.png') || str_ends_with($icon, '.jpg'))
                            @if(str_starts_with($icon, 'http') || str_ends_with($icon, '.svg') || str_ends_with($icon, '.png') || str_ends_with($icon, '.jpg'))
                                <img src="{{ $icon }}" alt="{{ $label }}" />
                            @else
                                {!! $icon !!}
                            @endif
                        @else
                            {{-- Assume it's a Heroicon name --}}
                            @php
                                $iconName = str_replace('heroicon-', '', $icon);
                            @endphp
                            <x-filament::icon
                                icon="{{ $icon }}"
                                class="{{ $iconSize }}"
                            />
                        @endif
                    @endif
                </div>

                <div class="fi-image-checkbox-label">
                    {{ $label }}
                </div>
            </label>
        @endforeach
    </div>
</x-dynamic-component>

