document.addEventListener('DOMContentLoaded', () => {
    // Konfirmasi hapus data
    document.querySelectorAll('.btn-confirm-delete').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            const label = btn.getAttribute('data-label') || 'data ini';
            if (!confirm(`Yakin ingin menghapus ${label}? Tindakan ini tidak dapat dibatalkan.`)) {
                e.preventDefault();
            }
        });
    });

    // Auto-dismiss flash alerts setelah 5 detik
    document.querySelectorAll('.alert-auto-dismiss').forEach((el) => {
        setTimeout(() => {
            el.classList.remove('show');
            setTimeout(() => el.remove(), 300);
        }, 5000);
    });

    // Hot Comics horizontal carousel controls
    const hotTrack = document.getElementById('hotComicsTrack');
    const prevBtn = document.querySelector('[data-hot-prev]');
    const nextBtn = document.querySelector('[data-hot-next]');
    if (hotTrack && prevBtn && nextBtn) {
        const updateButtons = () => {
            const maxScroll = Math.max(0, hotTrack.scrollWidth - hotTrack.clientWidth - 2);
            prevBtn.disabled = hotTrack.scrollLeft <= 2;
            nextBtn.disabled = hotTrack.scrollLeft >= maxScroll;
        };

        const step = () => Math.max(220, Math.floor(hotTrack.clientWidth * 0.75));

        prevBtn.addEventListener('click', () => {
            hotTrack.scrollBy({ left: -step(), behavior: 'smooth' });
        });
        nextBtn.addEventListener('click', () => {
            hotTrack.scrollBy({ left: step(), behavior: 'smooth' });
        });

        hotTrack.addEventListener('scroll', updateButtons, { passive: true });
        window.addEventListener('resize', updateButtons);
        updateButtons();
    }

    // Chrome-style Auto-Expanding Left Rail (Pin & Mobile Drawer)
    const rail = document.getElementById('kvRail');
    const pinBtn = document.getElementById('kvRailPin');
    const mobileToggle = document.getElementById('kvRailMobileToggle');
    const backdrop = document.getElementById('kvRailBackdrop');

    if (rail && pinBtn) {
        const savedPinned = localStorage.getItem('kv_rail_pinned') === '1';
        if (savedPinned) {
            document.body.classList.add('kv-rail-pinned');
            pinBtn.innerHTML = '<i class="bi bi-pin-fill"></i>';
        }

        pinBtn.addEventListener('click', () => {
            const pinned = document.body.classList.toggle('kv-rail-pinned');
            localStorage.setItem('kv_rail_pinned', pinned ? '1' : '0');
            pinBtn.innerHTML = pinned ? '<i class="bi bi-pin-fill"></i>' : '<i class="bi bi-pin-angle"></i>';
        });
    }

    if (rail && mobileToggle && backdrop) {
        const closeDrawer = () => {
            rail.classList.remove('is-open');
            backdrop.classList.remove('is-open');
        };
        mobileToggle.addEventListener('click', () => {
            rail.classList.toggle('is-open');
            backdrop.classList.toggle('is-open');
        });
        backdrop.addEventListener('click', closeDrawer);
    }

    // Catalog Grid / List View Switcher
    const viewButtons = document.querySelectorAll('[data-catalog-view]');
    const gridContainer = document.getElementById('catalogGridView');
    const listContainer = document.getElementById('catalogListView');
    if (viewButtons.length && gridContainer && listContainer) {
        const applyView = (mode) => {
            const isList = mode === 'list';
            gridContainer.classList.toggle('d-none', isList);
            listContainer.classList.toggle('d-none', !isList);
            viewButtons.forEach((b) => {
                b.classList.toggle('active', b.getAttribute('data-catalog-view') === mode);
            });
            localStorage.setItem('kv_catalog_view', mode);
        };

        const savedView = localStorage.getItem('kv_catalog_view') || 'grid';
        applyView(savedView);

        viewButtons.forEach((btn) => {
            btn.addEventListener('click', () => applyView(btn.getAttribute('data-catalog-view')));
        });
    }
});
