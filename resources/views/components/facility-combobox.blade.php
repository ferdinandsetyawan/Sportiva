@props([
    'facilities',
    'name' => 'facility_id',
    'id' => 'facility_id',
    'selected' => '',
    'placeholder' => '',
    'allLabel' => null,
    'emptyLabel' => '',
    'invalid' => false,
    'describedBy' => '',
    'dispatchEvent' => null,
])

@php
    $options = $facilities->map(function ($facility) {
        return [
            'id' => (string) $facility->id,
            'name' => $facility->name,
            'location' => $facility->location,
            'label' => $facility->name . ' (' . $facility->location . ')',
        ];
    })->values()->all();
@endphp

<div
    class="relative"
    data-selected="{{ (string) $selected }}"
    data-all-label="{{ $allLabel ?? '' }}"
    data-dispatch-event="{{ $dispatchEvent ?? '' }}"
    @click.outside="closeDropdown()"
    @reset-facility-combobox.window="resetSelection()"
    x-data="{
        open: false,
        isFiltering: false,
        options: [],
        selectedId: '',
        query: '',
        highlightedIndex: -1,
        allLabel: '',
        dispatchEvent: '',
        init() {
            const dataNode = this.$refs.optionsData;
            try {
                this.options = dataNode ? JSON.parse(dataNode.textContent || '[]') : [];
            } catch {
                this.options = [];
            }
            this.allLabel = this.$root.dataset.allLabel || '';
            this.dispatchEvent = this.$root.dataset.dispatchEvent || '';
            this.selectedId = this.$root.dataset.selected || '';
            this.syncQueryFromSelected();
        },
        syncQueryFromSelected() {
            if (this.selectedId === '') {
                this.query = '';
                return;
            }
            const found = this.options.find((opt) => opt.id === this.selectedId);
            this.query = found ? found.label : '';
        },
        get showAllOption() {
            if (!this.allLabel) return false;
            if (!this.isFiltering || this.query.trim() === '') return true;
            return this.allLabel.toLowerCase().includes(this.query.trim().toLowerCase());
        },
        get filteredOptions() {
            if (!this.isFiltering || this.query.trim() === '') {
                return this.options;
            }
            const term = this.query.trim().toLowerCase();
            return this.options.filter((opt) =>
                opt.name.toLowerCase().includes(term) ||
                opt.location.toLowerCase().includes(term) ||
                opt.label.toLowerCase().includes(term)
            );
        },
        get selectableItems() {
            const items = [];
            if (this.showAllOption) {
                items.push({ id: '', label: this.allLabel });
            }
            return items.concat(this.filteredOptions);
        },
        openDropdown() {
            this.open = true;
            this.isFiltering = false;
            this.highlightedIndex = -1;
        },
        closeDropdown() {
            this.open = false;
            this.isFiltering = false;
            this.highlightedIndex = -1;
            this.syncQueryFromSelected();
        },
        onInput() {
            this.open = true;
            this.isFiltering = true;
            this.highlightedIndex = 0;
            if (this.query.trim() === '' && this.selectedId !== '') {
                this.selectOption('', '', false);
            }
        },
        selectOption(id, label, shouldClose = true) {
            this.selectedId = id;
            this.query = id === '' ? '' : label;
            this.isFiltering = false;
            this.highlightedIndex = -1;
            if (shouldClose) {
                this.open = false;
            }
            if (this.dispatchEvent) {
                this.$dispatch(this.dispatchEvent, { value: id });
            }
        },
        clearSelection() {
            this.selectOption('', '', false);
            this.open = true;
            this.$nextTick(() => this.$refs.searchInput?.focus());
        },
        resetSelection() {
            this.selectedId = '';
            this.query = '';
            this.isFiltering = false;
            this.open = false;
            this.highlightedIndex = -1;
        },
        moveHighlight(step) {
            if (!this.open) {
                this.openDropdown();
                return;
            }
            const items = this.selectableItems;
            if (items.length === 0) return;
            this.highlightedIndex = (this.highlightedIndex + step + items.length) % items.length;
            this.$nextTick(() => {
                const el = this.$refs.listbox?.querySelector(`[data-option-index='${this.highlightedIndex}']`);
                if (el) el.scrollIntoView({ block: 'nearest' });
            });
        },
        selectHighlighted() {
            if (!this.open) return;
            const items = this.selectableItems;
            if (this.highlightedIndex >= 0 && this.highlightedIndex < items.length) {
                const item = items[this.highlightedIndex];
                this.selectOption(item.id, item.label, true);
            } else if (items.length === 1) {
                this.selectOption(items[0].id, items[0].label, true);
            }
        }
    }"
>
    <script type="application/json" x-ref="optionsData">@json($options)</script>

    <input type="hidden" name="{{ $name }}" :value="selectedId">

    <div class="relative">
        <input
            id="{{ $id }}"
            type="text"
            x-ref="searchInput"
            x-model="query"
            autocomplete="off"
            role="combobox"
            aria-autocomplete="list"
            :aria-expanded="open.toString()"
            aria-controls="{{ $id }}-listbox"
            aria-invalid="{{ $invalid ? 'true' : 'false' }}"
            @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
            placeholder="{{ $placeholder }}"
            @focus="openDropdown()"
            @click="openDropdown()"
            @input="onInput()"
            @keydown.escape.prevent="closeDropdown()"
            @keydown.arrow-down.prevent="moveHighlight(1)"
            @keydown.arrow-up.prevent="moveHighlight(-1)"
            @keydown.enter.prevent="selectHighlighted()"
            class="sp-input pr-10"
        >

        <button
            type="button"
            x-show="selectedId !== '' || query !== ''"
            x-cloak
            @click="clearSelection()"
            aria-label="{{ __('schedules.filters.clear_facility') }}"
            class="absolute inset-y-0 right-0 flex items-center px-3 text-base sp-muted hover:text-[var(--ink-primary)]"
        >
            <span aria-hidden="true">&times;</span>
        </button>
    </div>

    <div
        id="{{ $id }}-listbox"
        x-ref="listbox"
        x-show="open"
        x-cloak
        role="listbox"
        class="absolute left-0 right-0 z-30 mt-1 max-h-36 overflow-y-auto rounded-md border sp-divider bg-[var(--surface-card)] shadow-lg divide-y sp-divider"
    >
        @if ($allLabel)
            <button
                type="button"
                role="option"
                x-show="showAllOption"
                data-option-index="0"
                :aria-selected="(selectedId === '').toString()"
                @mousedown.prevent="selectOption('', '', true)"
                :class="(highlightedIndex === 0 || selectedId === '') ? 'bg-[var(--accent-tint-bg)] text-[var(--accent-tint-ink)] font-semibold' : 'hover:bg-[var(--surface-subtle)]'"
                class="w-full text-left px-3 py-2.5 text-sm transition"
            >
                {{ $allLabel }}
            </button>
        @endif

        <template x-for="(option, idx) in filteredOptions" :key="option.id">
            <button
                type="button"
                role="option"
                :data-option-index="showAllOption ? idx + 1 : idx"
                :aria-selected="(selectedId === option.id).toString()"
                @mousedown.prevent="selectOption(option.id, option.label, true)"
                :class="(highlightedIndex === (showAllOption ? idx + 1 : idx) || selectedId === option.id)
                    ? 'bg-[var(--accent-tint-bg)] text-[var(--accent-tint-ink)] font-semibold'
                    : 'hover:bg-[var(--surface-subtle)]'"
                class="w-full text-left px-3 py-2.5 text-sm transition flex items-center justify-between gap-2"
            >
                <span class="truncate" x-text="option.name"></span>
                <span class="text-xs sp-muted shrink-0" x-text="option.location"></span>
            </button>
        </template>

        <div
            x-show="selectableItems.length === 0"
            class="px-3 py-2.5 text-sm sp-muted"
        >
            {{ $emptyLabel }}
        </div>
    </div>
</div>
