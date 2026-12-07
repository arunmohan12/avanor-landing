
document.addEventListener('DOMContentLoaded', () => {

    const searchInput = document.getElementById('property-search');
    const developerFilter = document.getElementById('developer-filter');
    const locationFilter = document.getElementById('location-filter');
    const typeFilter = document.getElementById('type-filter');
    const sortFilter = document.getElementById('sort-filter');
    const resetButton = document.getElementById('reset-filters');
    const emptyResetButton = document.getElementById('empty-reset');

    const grid = document.getElementById('property-grid');
    const noResults = document.getElementById('no-results');
    const resultsCount = document.getElementById('results-count');
    const totalCount = document.getElementById('total-count');

    if (!grid) return;

    const cards = Array.from(grid.querySelectorAll('.property-card'));

    // Keep the original order for the Featured sorting option.
    const originalOrder = [...cards];

    // Populate dropdown filters.
    function populateFilter(select, attribute) {

        const values = [...new Set(
            cards
                .map(card => card.dataset[attribute]?.trim())
                .filter(Boolean)
        )].sort((a, b) => a.localeCompare(b));

        values.forEach(value => {

            const option = document.createElement('option');

            option.value = value;
            option.textContent = value;

            select.appendChild(option);
        });
    }

    populateFilter(developerFilter, 'developer');
    populateFilter(locationFilter, 'location');
    populateFilter(typeFilter, 'type');

    // Apply search, filters and sorting.
    function filterProperties() {

        const search = searchInput.value.toLowerCase().trim();
        const developer = developerFilter.value;
        const location = locationFilter.value;
        const type = typeFilter.value;

        let visibleCards = [];

        cards.forEach(card => {

            const name = card.dataset.name || '';
            const cardDeveloper = card.dataset.developer || '';
            const cardLocation = card.dataset.location || '';
            const cardType = card.dataset.type || '';
            const url = card.dataset.url || '';

            const searchableText = [
                name,
                cardDeveloper,
                cardLocation,
                cardType,
                url
            ].join(' ').toLowerCase();

            const matchesSearch = searchableText.includes(search);

            const matchesDeveloper =
                !developer || cardDeveloper === developer;

            const matchesLocation =
                !location || cardLocation === location;

            const matchesType =
                !type || cardType === type;

            const matches =
                matchesSearch &&
                matchesDeveloper &&
                matchesLocation &&
                matchesType;

            card.hidden = !matches;

            if (matches) {
                visibleCards.push(card);
            }
        });

        // Sorting.
        const sort = sortFilter.value;

        if (sort === 'az' || sort === 'za') {

            visibleCards.sort((a, b) => {

                const nameA = a.dataset.name || '';
                const nameB = b.dataset.name || '';

                return sort === 'az'
                    ? nameA.localeCompare(nameB)
                    : nameB.localeCompare(nameA);
            });

        } else {

            visibleCards = originalOrder.filter(card =>
                visibleCards.includes(card)
            );

        }

        // Append in the selected order.
        visibleCards.forEach(card => grid.appendChild(card));

        // Update results.
        const count = visibleCards.length;

        resultsCount.textContent =
            `${count} ${count === 1 ? 'property' : 'properties'}`;

        noResults.hidden = count !== 0;

        // Update reset button state.
        const hasFilters =
            search !== '' ||
            developer !== '' ||
            location !== '' ||
            type !== '' ||
            sort !== 'default';

        resetButton.classList.toggle('filters-active', hasFilters);
    }

    // Events.
    searchInput.addEventListener('input', filterProperties);

    developerFilter.addEventListener('change', filterProperties);
    locationFilter.addEventListener('change', filterProperties);
    typeFilter.addEventListener('change', filterProperties);
    sortFilter.addEventListener('change', filterProperties);

    // Reset all filters.
    function resetFilters() {

        searchInput.value = '';
        developerFilter.value = '';
        locationFilter.value = '';
        typeFilter.value = '';
        sortFilter.value = 'default';

        originalOrder.forEach(card => grid.appendChild(card));

        filterProperties();
    }

    resetButton.addEventListener('click', resetFilters);

    emptyResetButton?.addEventListener('click', resetFilters);

    // Copy property URL.
    document.querySelectorAll('.copy-property-btn').forEach(button => {

        button.addEventListener('click', async () => {

            const card = button.closest('.property-card');
            const url = card?.dataset.url;

            if (!url) return;

            const label = button.querySelector('span');
            const originalText = label.textContent;

            try {

                if (navigator.clipboard && window.isSecureContext) {
                    await navigator.clipboard.writeText(url);
                } else {
                    throw new Error('Clipboard API unavailable');
                }

                label.textContent = 'Copied ✓';
                button.classList.add('copied');

                setTimeout(() => {
                    label.textContent = originalText;
                    button.classList.remove('copied');
                }, 1800);

            } catch (error) {

                window.prompt('Copy property URL:', url);

            }
        });
    });

});
