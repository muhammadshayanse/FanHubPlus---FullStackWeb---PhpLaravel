@props(['align' => 'right', 'width' => '48', 'contentClasses' => 'py-1 bg-gray-800 border border-gray-700'])

@php
$alignmentClasses = match ($align) {
    'left' => 'ltr:origin-top-left rtl:origin-top-right start-0',
    'top' => 'origin-top',
    default => 'ltr:origin-top-right rtl:origin-top-left end-0',
};

$width = match ($width) {
    '48' => 'w-48',
    default => $width,
};
@endphp

<div class="relative" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false"
     @keydown.escape.stop.prevent="if (open) { open = false; $nextTick(() => $refs.trigger.querySelector('button,a,[tabindex]')?.focus()) }">
    <div x-ref="trigger" @click="open = ! open" @keydown.arrow-down.prevent="open = true; $nextTick(() => $refs.panel.querySelector('a,button,[tabindex]:not([tabindex=\'-1\'])')?.focus())">
        {{ $trigger }}
    </div>

    <div x-ref="panel" x-show="open"
            @keydown.arrow-down.prevent.stop="const items=[...$refs.panel.querySelectorAll('a[href],button:not([disabled]),[tabindex]:not([tabindex=\'-1\'])')].filter(el=>el.getClientRects().length); const index=items.indexOf(document.activeElement); items[(index+1)%items.length]?.focus()"
            @keydown.arrow-up.prevent.stop="const items=[...$refs.panel.querySelectorAll('a[href],button:not([disabled]),[tabindex]:not([tabindex=\'-1\'])')].filter(el=>el.getClientRects().length); const index=items.indexOf(document.activeElement); items[(index-1+items.length)%items.length]?.focus()"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-75"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="absolute z-50 mt-2 {{ $width }} max-w-[calc(100vw-2rem)] rounded-xl shadow-2xl {{ $alignmentClasses }}"
            style="display: none;"
            @click="open = false">
        <div class="rounded-md ring-1 ring-black ring-opacity-5 {{ $contentClasses }}">
            {{ $content }}
        </div>
    </div>
</div>
