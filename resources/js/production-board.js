document.addEventListener('DOMContentLoaded', () => {
    const board = document.querySelector('.dashboard-stages');
    if (!board) return;
    const stages = ['Menunggu Bahan', 'Produksi Sablon', 'Selesai Sablon', 'Siap Diambil', 'Selesai'];
    let dragged = null;
    let pointerDrag = null;
    let busy = false;
    let suppressCardClickUntil = 0;
    const feedback = document.getElementById('production-feedback');
    const clear = () => board.querySelectorAll('.drop-ready, .dragging').forEach(el => el.classList.remove('drop-ready', 'dragging'));
    const nextStage = card => stages[stages.indexOf(card.dataset.current) + 1];
    const columnAt = (x, y) => document.elementFromPoint(x, y)?.closest('[data-stage]');
    const markDropTarget = column => {
        board.querySelectorAll('.drop-ready').forEach(el => el.classList.remove('drop-ready'));
        if (dragged && column?.dataset.stage === nextStage(dragged)) column.classList.add('drop-ready');
    };
    const submitDrop = column => {
        if (dragged && column?.dataset.stage === nextStage(dragged)) {
            dragged.querySelector('[data-production-form]')?.requestSubmit();
        }
    };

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
        if (column.dataset.stage === nextStage(dragged)) {
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            markDropTarget(column);
        }
    });
    board.addEventListener('drop', e => {
        const column = e.target.closest('[data-stage]');
        if (dragged && column && column.dataset.stage === nextStage(dragged)) {
            e.preventDefault();
            submitDrop(column);
        }
        clear();
        dragged = null;
    });
    board.addEventListener('dragend', () => { clear(); dragged = null; });

    // Native HTML drag-and-drop is not available on many touch browsers. Use
    // Pointer Events for touch/pen while leaving mouse drag and tap actions intact.
    board.addEventListener('pointerdown', e => {
        if (e.pointerType === 'mouse' || busy || e.target.closest('button, form')) return;
        const card = e.target.closest('[data-production-card]');
        if (!card) return;
        pointerDrag = { card, pointerId: e.pointerId, startX: e.clientX, startY: e.clientY, active: false };
    });
    document.addEventListener('pointermove', e => {
        if (!pointerDrag || e.pointerId !== pointerDrag.pointerId) return;
        if (!pointerDrag.active && Math.hypot(e.clientX - pointerDrag.startX, e.clientY - pointerDrag.startY) < 8) return;
        pointerDrag.active = true;
        dragged = pointerDrag.card;
        dragged.classList.add('dragging');
        markDropTarget(columnAt(e.clientX, e.clientY));
        e.preventDefault();
    }, { passive: false });
    document.addEventListener('pointerup', e => {
        if (!pointerDrag || e.pointerId !== pointerDrag.pointerId) return;
        const wasDragging = pointerDrag.active;
        const column = columnAt(e.clientX, e.clientY);
        if (wasDragging) {
            e.preventDefault();
            suppressCardClickUntil = Date.now() + 500;
            submitDrop(column);
        }
        pointerDrag = null;
        clear();
        dragged = null;
    });
    document.addEventListener('pointercancel', e => {
        if (!pointerDrag || e.pointerId !== pointerDrag.pointerId) return;
        pointerDrag = null;
        clear();
        dragged = null;
    });
    board.addEventListener('click', e => {
        if (Date.now() > suppressCardClickUntil || !e.target.closest('[data-production-card]')) return;
        e.preventDefault();
        e.stopPropagation();
    }, true);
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
