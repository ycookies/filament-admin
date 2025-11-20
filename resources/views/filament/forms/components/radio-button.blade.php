@php
    use Filament\Support\Enums\GridDirection;
    use Illuminate\View\ComponentAttributeBag;

    $fieldWrapperView = $getFieldWrapperView();
    $extraInputAttributeBag = $getExtraInputAttributeBag();
    $id = $getId();
    $isDisabled = $isDisabled();
    $statePath = $getStatePath();
    $wireModelAttribute = $applyStateBindingModifiers('wire:model');
    $selectedColor = $getSelectedColor();
    $selectedTextColor = $getSelectedTextColor();
    $unselectedColor = $getUnselectedColor();
    $unselectedTextColor = $getUnselectedTextColor();
    $borderColor = $getBorderColor();
@endphp

@once
<style>
    .fi-radio-button-group {
        display: flex;
        border: 1px solid {{ $borderColor }};
        border-radius: 0.375rem;
        overflow: hidden;
        background: {{ $unselectedColor }};
    }
    
    .dark .fi-radio-button-group {
        border-color: #4b5563;
        background: #1f2937;
    }
    
    .fi-radio-button-item {
        position: relative;
        cursor: pointer;
        padding: 0.5rem 1rem;
        border-right: 1px solid {{ $borderColor }};
        background: {{ $unselectedColor }};
        color: {{ $unselectedTextColor }};
        transition: all 0.2s;
        user-select: none;
        white-space: nowrap;
        font-size: 0.875rem;
        font-weight: 500;
        flex: 1;
        text-align: center;
        box-sizing: border-box;
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 0;
        overflow: hidden;
    }
    
    .dark .fi-radio-button-item {
        border-right-color: #4b5563;
        background: #1f2937;
        color: #d1d5db;
    }
    
    .fi-radio-button-item:last-child {
        border-right: none;
    }
    
    .fi-radio-button-item:not(.disabled):not(.selected):hover {
        background: {{ $unselectedColor === '#ffffff' ? '#f9fafb' : 'rgba(59, 130, 246, 0.1)' }};
    }
    
    .dark .fi-radio-button-item:not(.disabled):not(.selected):hover {
        background: #374151;
    }
    
    .dark .fi-radio-button-item:not(.selected) {
        background: #1f2937;
        color: #d1d5db;
        border-right-color: #4b5563;
    }
    
    .fi-radio-button-item.selected {
        z-index: 1;
    }
    
    .fi-radio-button-item.disabled {
        cursor: not-allowed;
        opacity: 0.5;
    }
    
    .fi-radio-button-item input[type="radio"] {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }
</style>
@endonce

<x-dynamic-component :component="$fieldWrapperView" :field="$field">
    <div class="fi-radio-button-group">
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
                
                $isSelected = $getState() == $value;
            @endphp

            <label
                class="fi-radio-button-item @if($isSelected) selected @endif @if($isDisabled || $isOptionDisabled($value, $label)) disabled @endif"
                x-data="{ 
                    isSelected: @js($isSelected),
                    selectedColor: @js($selectedColor),
                    selectedTextColor: @js($selectedTextColor),
                    unselectedColor: @js($unselectedColor),
                    unselectedTextColor: @js($unselectedTextColor)
                }"
                x-effect="isSelected = $wire.get(@js($statePath)) === @js($value)"
                x-bind:class="{ 'selected': isSelected }"
                x-bind:style="
                    isSelected ? 
                        `background: ${selectedColor} !important; color: ${selectedTextColor} !important; border-right-color: ${selectedColor} !important;` : 
                        ''
                "
            >
                <input
                    type="radio"
                    {{ $inputAttributes }}
                />
                <span style="display: block; width: 100%;">{{ $label }}</span>
            </label>
        @endforeach
    </div>
</x-dynamic-component>

