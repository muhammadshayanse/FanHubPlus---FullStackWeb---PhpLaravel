@props([
    'name',
    'label',
    'options' => [],
    'selected' => '',
])

<div class="fh-select-wrap" data-options="{{ json_encode($options) }}" data-selected="{{ (string) $selected }}" x-data="{
        open: false,
        value: $el.dataset.selected,
        options: JSON.parse($el.dataset.options),
        closeTimer: null,
        get selectedLabel() { return this.options.find(option => String(option.value) === this.value)?.label ?? this.options[0]?.label ?? ''; },
        openMenu() { clearTimeout(this.closeTimer); this.open = true; },
        closeMenu() { this.closeTimer = setTimeout(() => this.open = false, 180); },
        choose(option) {
            this.value = String(option.value);
            this.open = false;
            this.$nextTick(() => document.getElementById('filter-form')?.requestSubmit());
        }
    }" @mouseenter="openMenu()" @mouseleave="closeMenu()" @click.outside="open = false" @keydown.escape="open = false">
    <input type="hidden" name="{{ $name }}" :value="value">
    <button type="button" class="fh-explore-select fh-custom-select" @click="open = true"
            :aria-expanded="open" aria-haspopup="listbox" aria-label="{{ $label }}">
        <span x-text="selectedLabel"></span>
        <span class="fh-custom-select__arrow" :class="{ 'is-open': open }" aria-hidden="true"></span>
    </button>
    <div class="fh-select-menu" x-cloak x-show="open"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 -translate-y-1 scale-95"
         role="listbox" aria-label="{{ $label }}">
        <template x-for="option in options" :key="String(option.value)">
            <button type="button" role="option" class="fh-select-option"
                    :aria-selected="value === String(option.value)"
                    :class="{ 'is-selected': value === String(option.value) }"
                    @click="choose(option)" x-text="option.label"></button>
        </template>
    </div>
</div>
