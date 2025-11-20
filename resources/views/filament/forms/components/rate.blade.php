@php
    $fieldWrapperView = $getFieldWrapperView();
    $id = $getId();
    $isDisabled = $isDisabled();
    $statePath = $getStatePath();
    $wireModelAttribute = $applyStateBindingModifiers('wire:model');
    $count = $getCount();
    $activeIcon = $getActiveIcon();
    $inactiveIcon = $getInactiveIcon();
    $allowClear = $canClear();
    $iconSize = $getIconSize();
    $activeColor = $getActiveColor();
    $inactiveColor = $getInactiveColor();
    $currentValue = $getState() ?? 0;
    $isIconName = !empty($activeIcon) && (str_starts_with($activeIcon, 'heroicon-') || str_starts_with($activeIcon, 'heroicons-'));
@endphp

@once
<style>
    .fi-rate-container {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-wrap: wrap;
    }
    
    .fi-rate-item {
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        user-select: none;
    }
    
    .fi-rate-item:not(.disabled):hover {
        transform: scale(1.1);
    }
    
    .fi-rate-item.disabled {
        cursor: not-allowed;
        opacity: 0.5;
    }
    
    .fi-rate-item.active {
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
    }
    
    .dark .fi-rate-item.active {
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }
    
    .fi-rate-clear {
        margin-left: 0.5rem;
        cursor: pointer;
        font-size: 0.875rem;
        color: #6b7280;
        transition: color 0.2s;
        user-select: none;
    }
    
    .fi-rate-clear:hover {
        color: #ef4444;
    }
    
    .dark .fi-rate-clear {
        color: #9ca3af;
    }
    
    .dark .fi-rate-clear:hover {
        color: #f87171;
    }
    
    .fi-rate-item-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endonce

<x-dynamic-component :component="$fieldWrapperView" :field="$field">
    <div
        class="fi-rate-container"
        x-data="{
            statePath: @js($statePath),
            value: $wire.$entangle('{{ $statePath }}', true),
            count: @js($count),
            activeIcon: @js($activeIcon),
            inactiveIcon: @js($inactiveIcon),
            isDisabled: @js($isDisabled),
            allowClear: @js($allowClear),
            isIconName: @js($isIconName),
            iconSize: @js($iconSize),
            activeColor: @js($activeColor),
            inactiveColor: @js($inactiveColor),
            setRating(rating) {
                if (this.isDisabled) return;
                
                // If clicking the same rating and clear is allowed, reset to 0
                if (this.allowClear && this.value === rating) {
                    this.value = 0;
                } else {
                    this.value = rating;
                }
            },
            clearRating() {
                if (this.isDisabled || !this.allowClear) return;
                this.value = 0;
            },
            getIcon(index) {
                return index <= this.value ? this.activeIcon : this.inactiveIcon;
            },
            isActive(index) {
                return index <= this.value;
            }
        }"
    >
        @for($i = 1; $i <= $count; $i++)
            <span
                class="fi-rate-item @if($isDisabled) disabled @endif"
                :class="{ 'active': isActive({{ $i }}), 'disabled': isDisabled }"
                @click="setRating({{ $i }})"
            >
                <span 
                    class="fi-rate-item-icon"
                    :class="[
                        iconSize,
                        isActive({{ $i }}) ? activeColor : inactiveColor
                    ]"
                >
                    @if($isIconName)
                        <span x-show="isActive({{ $i }})">
                            <x-filament::icon icon="{{ $activeIcon }}" :class="$iconSize" />
                        </span>
                        <span x-show="!isActive({{ $i }})">
                            <x-filament::icon icon="{{ $inactiveIcon }}" :class="$iconSize" />
                        </span>
                    @else
                        <span x-text="getIcon({{ $i }})"></span>
                    @endif
                </span>
            </span>
        @endfor
        
        @if($allowClear)
            <span 
                class="fi-rate-clear"
                @click="clearRating()"
                x-show="value > 0 && !isDisabled"
            >
                清除
            </span>
        @endif
        
    </div>
</x-dynamic-component>

