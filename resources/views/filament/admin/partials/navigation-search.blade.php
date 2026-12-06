<div
    x-data="{
        search: '',

        filterNavigation() {
            const term = this.search.trim().toLocaleLowerCase()
            const navigation = this.$root.closest('nav')

            navigation.querySelectorAll('.fi-sidebar-group').forEach((group) => {
                const groupLabel = group.querySelector('.fi-sidebar-group-label')?.textContent ?? ''
                const groupMatches = term !== '' && groupLabel.toLocaleLowerCase().includes(term)
                let hasVisibleItem = false

                group.querySelectorAll('.fi-sidebar-item').forEach((item) => {
                    const itemLabel = item.querySelector('.fi-sidebar-item-label')?.textContent ?? ''
                    const isVisible = term === '' || groupMatches || itemLabel.toLocaleLowerCase().includes(term)

                    item.hidden = ! isVisible
                    hasVisibleItem = hasVisibleItem || isVisible
                })

                group.hidden = term !== '' && ! hasVisibleItem
            })
        },
    }"
    x-init="$watch('search', () => filterNavigation())"
    x-show="$store.sidebar.isOpen"
    class="fi-global-search-ctn"
>
    <div class="fi-global-search">
        <div x-id="['input']" class="fi-global-search-field">
            <label x-bind:for="$id('input')" class="fi-sr-only">
                Search modules
            </label>

            <x-filament::input.wrapper
                prefix-icon="heroicon-o-magnifying-glass"
                inline-prefix
            >
                <x-filament::input
                    x-bind:id="$id('input')"
                    x-model="search"
                    autocomplete="off"
                    placeholder="Search modules..."
                    type="search"
                />
            </x-filament::input.wrapper>
        </div>
    </div>
</div>
