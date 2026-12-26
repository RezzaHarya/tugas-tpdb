document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.orders-country-card').forEach((panel) => {
        const tabs = [...panel.querySelectorAll('[data-order-filter]')];
        const cards = [...panel.querySelectorAll('[data-order-stage]')];
        const empty = panel.querySelector('.orders-filter-empty');

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const filter = tab.dataset.orderFilter;
                let visible = 0;

                tabs.forEach((item) => {
                    const active = item === tab;
                    item.classList.toggle('is-active', active);
                    item.setAttribute('aria-selected', String(active));
                });

                cards.forEach((card) => {
                    const show = filter === 'all' || card.dataset.orderStage === filter;
                    card.hidden = !show;
                    if (show) visible += 1;
                });

                if (empty) empty.hidden = visible > 0;
            });
        });
    });
});
