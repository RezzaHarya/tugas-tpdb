document.addEventListener('DOMContentLoaded', () => {
    const board = document.querySelector('.dashboard-stages');
    if (!board) return;
    const stages = ['Menunggu Bahan', 'Produksi Sablon', 'Selesai Sablon', 'Siap Diambil', 'Selesai'];
    let dragged = null;
    let busy = false;
    const feedback = document.getElementById('production-feedback');
    const clear = () => board.querySelectorAll('.drop-ready, .dragging').forEach(el => el.classList.remove('drop-ready', 'dragging'));

    board.addEventListener('dragstart', e => {
        const card = e.target.closest('[data-production-card]');
        if (!card || busy || e.target.closest('a,button,form')) { e.preventDefault(); return; }
        dragged = card;
        e.dataTransfer.effectAllowed = 'move';
        e.dataTransfer.setData('text/plain', card.id);
        card.classList.add('dragging');
    });
    board.addEventListener('dragover', e => {
        const column = e.target.closest('[data-stage]');
        if (!dragged || !column) return;
        const next = stages[stages.indexOf(dragged.dataset.current) + 1];
        board.querySelectorAll('.drop-ready').forEach(el => el.classList.remove('drop-ready'));
        if (column.dataset.stage === next) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            column.classList.add('drop-ready');
        }
    });
    board.addEventListener('drop', e => {
        const column = e.target.closest('[data-stage]');
        if (dragged && column && column.dataset.stage === stages[stages.indexOf(dragged.dataset.current) + 1]) {
            e.preventDefault();
            dragged.querySelector('[data-production-form]').requestSubmit();
        }
        clear();
        dragged = null;
    });
    board.addEventListener('dragend', () => { clear(); dragged = null; });
    board.addEventListener('submit', async e => {
        const form = e.target.closest('[data-production-form]');
        if (!form) return;
        e.preventDefault();
        if (busy) return;
        busy = true;
        feedback.textContent = 'Memperbarui status…';
        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form)
            });
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'Status gagal diperbarui.');
            window.location.reload();
        } catch (error) {
            feedback.textContent = error.message || 'Gagal memperbarui status. Muat ulang halaman.';
            busy = false;
        }
    });
});
