<div
    x-data="{
        search: '',
        jumpTo: '',

        get items() {
            return Array.from(
                document.querySelectorAll('.fi-fo-repeater-item')
            );
        },

        get filteredItems() {
            const search = this.search.toLowerCase().trim();

            return this.items
                .map((item, index) => {
                    const header = item.querySelector(
                        '.fi-fo-repeater-item-header-label'
                    );

                    const label = header?.innerText?.trim()
                        ?? `Item #${index + 1}`;

                    return {
                        item,
                        index: index + 1,
                        label,
                        text: item.innerText.toLowerCase(),
                    };
                })
                .filter(item => {
                    if (!search) {
                        return true;
                    }

                    return item.text.includes(search);
                });
        },

        jump(index) {
            index = Number(index);

            if (!index || index < 1) {
                return;
            }

            const item = this.items[index - 1];

            if (!item) {
                return;
            }

            // Open collapsed repeater item.
            const alpine = Alpine.$data(item);

            if (alpine) {
                alpine.isCollapsed = false;
            }

            // Scroll to item.
            item.scrollIntoView({
                behavior: 'smooth',
                block: 'center',
            });

            // Highlight item.
            item.classList.add('stock-entry-item-highlight');

            setTimeout(() => {
                item.classList.remove('stock-entry-item-highlight');
            }, 1500);
        },

        jumpFirstMatch() {
            const first = this.filteredItems[0];

            if (first) {
                this.jump(first.index);
            }
        },
    }"
    class="mb-5"
>
    {{-- Navigation --}}
    <div class="flex flex-col gap-4 lg:flex-row lg:items-end">

        {{-- Search Product / SKU --}}
        <div class="min-w-0 flex-1">
            <label class="fi-fo-field-wrp-label">
                Search Product / SKU
            </label>

            <div class="relative">
                <input
                    type="text"
                    x-model="search"
                    placeholder="Search product name or SKU..."
                    class="fi-input w-full"
                    @keydown.enter.prevent="jumpFirstMatch()"
                >

                <div
                    x-show="search.trim() !== ''"
                    x-cloak
                    class="absolute inset-y-0 right-3 flex items-center text-xs text-gray-500"
                >
                    <span x-text="filteredItems.length"></span>
                    <span class="ml-1">found</span>
                </div>
            </div>
        </div>

        {{-- Jump to Item --}}
        <div class="flex items-end gap-2">

            <div>
                <label class="fi-fo-field-wrp-label">
                    Jump to Item
                </label>

                <input
                    type="number"
                    min="1"
                    x-model="jumpTo"
                    placeholder="27"
                    class="fi-input w-28"
                    @keydown.enter.prevent="jump(jumpTo)"
                >
            </div>

            <button
                type="button"
                class="fi-btn fi-btn-color-gray"
                @click="jump(jumpTo)"
            >
                <x-filament::icon
                    icon="heroicon-o-arrow-right"
                    class="h-5 w-5"
                />

                <span>Go</span>
            </button>

        </div>
    </div>

    {{-- Search Results --}}
    <div
        x-show="search.trim() !== ''"
        x-cloak
        class="mt-4"
    >

        {{-- Result Count --}}
        <div class="mb-2 text-sm text-gray-500 dark:text-gray-400">
            <span x-text="filteredItems.length"></span>
            matching item(s)
        </div>

        {{-- Results --}}
        <div class="flex flex-wrap gap-2">

            <template
                x-for="result in filteredItems.slice(0, 20)"
                :key="result.index"
            >
                <button
                    type="button"
                    class="group inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-2 text-left text-sm shadow-sm transition hover:border-primary-500 hover:bg-primary-50 dark:border-gray-700 dark:bg-gray-900 dark:hover:border-primary-500 dark:hover:bg-primary-950"
                    @click="jump(result.index)"
                >

                    {{-- Item Number --}}
                    <span
                        class="flex h-6 min-w-6 items-center justify-center rounded-md bg-gray-100 px-1.5 text-xs font-semibold text-gray-600 group-hover:bg-primary-100 group-hover:text-primary-700 dark:bg-gray-800 dark:text-gray-300 dark:group-hover:bg-primary-900 dark:group-hover:text-primary-300"
                        x-text="'#' + result.index"
                    ></span>

                    {{-- Product / SKU --}}
                    <span
                        class="max-w-xs truncate font-medium text-gray-700 group-hover:text-primary-700 dark:text-gray-200 dark:group-hover:text-primary-300"
                        x-text="result.label"
                    ></span>

                </button>
            </template>

        </div>

        {{-- More Results --}}
        <div
            x-show="filteredItems.length > 20"
            class="mt-2 text-xs text-gray-500 dark:text-gray-400"
        >
            Showing first 20 results.
        </div>

        {{-- No Results --}}
        <div
            x-show="filteredItems.length === 0"
            class="rounded-lg border border-dashed border-gray-300 px-4 py-3 text-sm text-gray-500 dark:border-gray-700 dark:text-gray-400"
        >
            No matching product or SKU found.
        </div>

    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }

        .stock-entry-item-highlight {
            outline: 2px solid var(--primary-500);
            outline-offset: 4px;
            border-radius: 0.75rem;
            transition: outline 0.2s ease;
        }
    </style>
</div>