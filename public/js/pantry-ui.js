function initPantryFilters() {
    const searchInput = document.querySelector('#pantry-search');
    const filterButtons = Array.from(document.querySelectorAll('.filter-chip'));
    const cards = Array.from(document.querySelectorAll('.products-grid .product-card'));
    const countElement = document.querySelector('#pantry-visible-count');
    const emptyFilterNotice = document.querySelector('#pantry-empty-filter');

    if (cards.length === 0 || (!searchInput && filterButtons.length === 0)) {
        return;
    }

    let activeLocation = 'all';

    function applyFilters() {
        const query = (searchInput?.value ?? '').trim().toLowerCase();
        let visibleCount = 0;

        cards.forEach((card) => {
            const name = (card.dataset.name ?? '').toLowerCase();
            const category = (card.dataset.category ?? '').toLowerCase();
            const location = (card.dataset.location ?? '').toLowerCase();

            const matchesLocation = activeLocation === 'all' || location === activeLocation;
            const matchesQuery = query === '' || name.includes(query) || category.includes(query);
            const isVisible = matchesLocation && matchesQuery;

            card.hidden = !isVisible;
            if (isVisible) {
                visibleCount += 1;
            }
        });

        if (countElement) {
            countElement.textContent = `Showing ${visibleCount} of ${cards.length} items`;
        }

        if (emptyFilterNotice) {
            emptyFilterNotice.hidden = visibleCount > 0;
        }
    }

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => {
            activeLocation = (button.dataset.locationFilter ?? 'all').toLowerCase();

            filterButtons.forEach((chip) => {
                const isSelected = chip === button;
                chip.classList.toggle('is-active', isSelected);
                chip.setAttribute('aria-pressed', String(isSelected));
            });

            applyFilters();
        });
    });

    searchInput?.addEventListener('input', applyFilters);
    applyFilters();
}

function initConfirmForms() {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.dataset.confirm || 'Are you sure?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });
}

initPantryFilters();
initConfirmForms();
