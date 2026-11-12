@props([
    'name',
    'show' => false,
    'maxWidth' => '2xl',
    'variant' => 'default',
    'ariaLabelledby' => null,
])

@php
$maxWidth = [
    'sm' => 'sm:max-w-sm',
    'md' => 'sm:max-w-md',
    'lg' => 'sm:max-w-lg',
    'xl' => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
][$maxWidth];
@endphp

<div
    x-data="{
        show: @js($show),
        returnFocus: null,
        focusables() {
            // All focusable element types...
            let selector = 'a[href], button:not([disabled]), input:not([type=\'hidden\']):not([disabled]), textarea:not([disabled]), select:not([disabled]), details, [tabindex]:not([tabindex=\'-1\'])'
            return [...$el.querySelectorAll(selector)]
                // All non-disabled elements...
                .filter(el => !el.hasAttribute('disabled') && el.getClientRects().length > 0)
        },
        firstFocusable() { return this.focusables()[0] },
        lastFocusable() { return this.focusables().slice(-1)[0] },
        nextFocusable() { return this.focusables()[this.nextFocusableIndex()] || this.firstFocusable() },
        prevFocusable() { return this.focusables()[this.prevFocusableIndex()] || this.lastFocusable() },
        nextFocusableIndex() { const items=this.focusables(); return (items.indexOf(document.activeElement) + 1) % items.length },
        prevFocusableIndex() { const items=this.focusables(); return (items.indexOf(document.activeElement) - 1 + items.length) % items.length },
    }"
    x-init="if(show){document.body.classList.add('overflow-y-hidden'); {{ $attributes->has('focusable') ? '$nextTick(() => firstFocusable()?.focus())' : '' }}}; $watch('show', value => {
        if (value) {
            returnFocus = document.activeElement;
            document.body.classList.add('overflow-y-hidden');
            {{ $attributes->has('focusable') ? 'setTimeout(() => firstFocusable().focus(), 100)' : '' }}
        } else {
            document.body.classList.remove('overflow-y-hidden');
            setTimeout(() => { if (returnFocus instanceof HTMLElement && returnFocus.isConnected) returnFocus.focus({ preventScroll: true }); }, 210);
        }
    })"
    x-on:open-modal.window="$event.detail == '{{ $name }}' ? show = true : null"
    x-on:close-modal.window="$event.detail == '{{ $name }}' ? show = false : null"
    x-on:close.stop="show = false"
    x-on:keydown.escape.window="if (show) { show = false; $event.stopPropagation() }"
    x-on:keydown.tab.prevent="$event.shiftKey || nextFocusable().focus()"
    x-on:keydown.shift.tab.prevent="prevFocusable().focus()"
    x-show="show"
    class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto px-4 py-6 sm:px-0"
    style="display: {{ $show ? 'block' : 'none' }};"
>
    <div
        x-show="show"
        class="fixed inset-0 transform transition-all"
        x-on:click="show = false"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
    >
        <div class="absolute inset-0 {{ $variant === 'fanhub' ? 'bg-black/80 backdrop-blur-sm' : 'bg-gray-500 opacity-75' }}"></div>
    </div>

    <div
        x-show="show"
        class="my-auto w-full overflow-hidden rounded-lg shadow-xl transform transition-all {{ $variant === 'fanhub' ? 'fh-modal-panel' : 'bg-white text-gray-900' }} {{ $maxWidth }} sm:mx-auto"
        role="dialog"
        aria-modal="true"
        @if ($ariaLabelledby) aria-labelledby="{{ $ariaLabelledby }}" @endif
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
    >
        {{ $slot }}
    </div>
</div>
