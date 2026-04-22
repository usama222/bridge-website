document.addEventListener('DOMContentLoaded', () => {
    const body = document.body;

    // ── Modals ──────────────────────────────────────────────
    const modals = {
        signup: document.getElementById('signup-modal'),
        login:  document.getElementById('login-modal'),
    };

    const openModal = (name) => {
        Object.values(modals).forEach(m => m?.classList.remove('active'));
        if (modals[name]) {
            modals[name].classList.add('active');
            body.style.overflow = 'hidden';
        }
    };

    const closeModals = () => {
        Object.values(modals).forEach(m => m?.classList.remove('active'));
        body.style.overflow = '';
    };

    document.querySelectorAll('[data-modal-target]').forEach(btn =>
        btn.addEventListener('click', () => openModal(btn.dataset.modalTarget))
    );
    document.querySelectorAll('[data-modal-close]').forEach(btn =>
        btn.addEventListener('click', closeModals)
    );
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModals(); });

    // ── Auto-open modal from session ────────────────────────
    const initialModal = body.dataset.openModal;
    if (initialModal && modals[initialModal]) openModal(initialModal);

    // ── Country toggle ──────────────────────────────────────
    const countrySelect = document.getElementById('company-country');
    const otherField    = document.querySelector('.other-country-field');
    const syncCountry   = () => otherField?.classList.toggle('hidden', countrySelect?.value !== 'Other');
    countrySelect?.addEventListener('change', syncCountry);
    syncCountry();

    // ── Hamburger menu ──────────────────────────────────────
    const hamburger = document.getElementById('hamburger');
    const mobileNav = document.getElementById('mobile-nav');
    hamburger?.addEventListener('click', () => mobileNav?.classList.toggle('open'));
    mobileNav?.querySelectorAll('a').forEach(a => a.addEventListener('click', () => mobileNav.classList.remove('open')));

    // ── Counter animation ───────────────────────────────────
    const animateCounter = (el) => {
        const target = parseInt(el.dataset.target, 10);
        const duration = 1800;
        const step = target / (duration / 16);
        let current = 0;
        const tick = () => {
            current = Math.min(current + step, target);
            el.textContent = Math.floor(current).toLocaleString();
            if (current < target) requestAnimationFrame(tick);
        };
        tick();
    };

    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                counterObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.4 });

    document.querySelectorAll('.stat-num[data-target]').forEach(el => counterObserver.observe(el));

    // ── Flash auto-dismiss ──────────────────────────────────
    setTimeout(() => document.querySelectorAll('.flash').forEach(el => el.remove()), 5000);
});
