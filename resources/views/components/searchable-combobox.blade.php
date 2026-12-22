@props([
    'options' => [],
    'name',
    'id',
    'selected' => '',
    'placeholder' => '',
    'allLabel' => null,
    'emptyLabel' => '',
    'clearLabel' => '',
    'freeText' => false,
    'dispatchEvent' => null,
])

<div
    class="relative"
    data-selected="{{ (string) $selected }}"
    data-all-label="{{ $allLabel ?? '' }}"
    data-dispatch-event="{{ $dispatchEvent ?? '' }}"
    data-free-text="{{ $freeText ? '1' : '0' }}"
    @click.outside="closeDropdown()"
    @reset-searchable-combobox.window="resetSelection()"
    x-data="{
        open: false,
        isFiltering: false,
        freeText: false,
        options: [],
        selectedValue: '',
        query: '',
        highlightedIndex: -1,
        allLabel: '',
        dispatchEvent: '',
        debounceTimer: null,
        init() {
            const dataNode = this.$refs.optionsData;
            try {
                this.options = dataNode ? JSON.parse(dataNode.textContent || '[]') : [];
            } catch {
                this.options = [];
            }
            this.allLabel = this.$root.dataset.allLabel || '';
            this.dispatchEvent = this.$root.dataset.dispatchEvent || '';
            this.freeText = this.$root.dataset.freeText === '1';
            const initial = this.$root.dataset.selected || '';
            this.selectedValue = initial;
            if (this.freeText) {
                this.query = initial;
            } else {
                this.syncQueryFromSelected();
            }
        },
        syncQueryFromSelected() {
            if (this.selectedValue === '') {
                this.query = '';
                return;
            }
            const found = this.options.find((opt) => opt.value === this.selectedValue);
            this.query = found ? found.label : this.selectedValue;
        },
        emitChange(value) {
            if (this.dispatchEvent) {
                this.$dispatch(this.dispatchEvent, { value });
            }
        },
        get showAllOption() {
            if (this.freeText || !this.allLabel) return false;
            if (!this.isFiltering || this.query.trim() === '') return true;
            return this.allLabel.toLowerCase().includes(this.query.trim().toLowerCase());
        },
        get filteredOptions() {
            const term = this.query.trim().toLowerCase();
            if ((!this.freeText && !this.isFiltering) || term === '') {
                return this.options;
            }
            return this.options.filter((opt) => {
                const labelMatch = (opt.label || '').toLowerCase().includes(term);
                const metaMatch = (opt.meta || '').toLowerCase().includes(term);
                return labelMatch || metaMatch;
            });
        },
        get selectableItems() {
            const items = [];
            if (this.showAllOption) {
                items.push({ value: '', label: this.allLabel });
            }
            return items.concat(this.filteredOptions);
        },
        openDropdown() {
            this.open = true;
            this.isFiltering = this.freeText;
            this.highlightedIndex = -1;
        },
        closeDropdown() {
            this.open = false;
            this.isFiltering = false;
            this.highlightedIndex = -1;
            if (!this.freeText) {
                this.syncQueryFromSelected();
            }
        },
        onInput() {
            this.open = true;
            this.isFiltering = true;
            this.highlightedIndex = this.freeText ? -1 : 0;

            if (this.freeText) {
                this.selectedValue = this.query;
                clearTimeout(this.debounceTimer);
                this.debounceTimer = setTimeout(() => {
                    this.emitChange(this.query);
                }, 250);
                return;
            }

            if (this.query.trim() === '' && this.selectedValue !== '') {
                this.selectOption('', '', false);
            }
        },
        selectOption(value, label, shouldClose = true) {
            clearTimeout(this.debounceTimer);
            this.selectedValue = value;
            this.query = value === '' ? '' : label;
            this.isFiltering = false;
            this.highlightedIndex = -1;
            if (shouldClose) {
                this.open = false;
            }
            this.emitChange(value);
        },
        clearSelection() {
            clearTimeout(this.debounceTimer);
            this.selectedValue = '';
            this.query = '';
            this.isFiltering = false;
            this.highlightedIndex = -1;
            this.open = true;
            this.emitChange('');
            this.$nextTick(() => this.$refs.searchInput?.focus());
        },
        resetSelection() {
            clearTimeout(this.debounceTimer);
            this.selectedValue = '';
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
                this.selectOption(item.value, item.label, true);
            } else if (this.freeText) {
                clearTimeout(this.debounceTimer);
                this.open = false;
                this.emitChange(this.query);
            } else if (items.length === 1) {
                this.selectOption(items[0].value, items[0].label, true);
            }
        }
    }"
>
    <script type="application/json" x-ref="optionsData">@json($options)</script>

    <input type="hidden" name="{{ $name }}" :value="freeText ? query : selectedValue">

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
            x-show="selectedValue !== '' || query !== ''"
            x-cloak
            @click="clearSelection()"
            aria-label="{{ $clearLabel }}"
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
        @if ($allLabel && ! $freeText)
            <button
                type="button"
                role="option"
                x-show="showAllOption"
                data-option-index="0"
                :aria-selected="(selectedValue === '').toString()"
                @mousedown.prevent="selectOption('', '', true)"
                :class="(highlightedIndex === 0 || selectedValue === '') ? 'bg-[var(--accent-tint-bg)] text-[var(--accent-tint-ink)] font-semibold' : 'hover:bg-[var(--surface-subtle)]'"
                class="w-full text-left px-3 py-2.5 text-sm transition"
            >
                {{ $allLabel }}
            </button>
        @endif

        <template x-for="(option, idx) in filteredOptions" :key="option.value + '-' + idx">
            <button
                type="button"
                role="option"
                :data-option-index="showAllOption ? idx + 1 : idx"
                :aria-selected="(selectedValue === option.value).toString()"
                @mousedown.prevent="selectOption(option.value, option.label, true)"
                :class="(highlightedIndex === (showAllOption ? idx + 1 : idx) || (!freeText && selectedValue === option.value))
                    ? 'bg-[var(--accent-tint-bg)] text-[var(--accent-tint-ink)] font-semibold'
                    : 'hover:bg-[var(--surface-subtle)]'"
                class="w-full text-left px-3 py-2.5 text-sm transition flex items-center justify-between gap-2"
            >
                <span class="truncate" x-text="option.label"></span>
                <span class="text-xs sp-muted shrink-0" x-show="option.meta" x-text="option.meta"></span>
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
