import './bootstrap';
import { initCharts } from './charts';

document.addEventListener('DOMContentLoaded', () => {
    initCharts();

    // Mobile menu toggle
    document.querySelectorAll('[data-mobile-menu-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-mobile-menu-toggle');
            const target = document.getElementById(targetId);
            if (!target) return;
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            btn.setAttribute('aria-expanded', String(!expanded));
            target.classList.toggle('hidden');
        });
    });

    // Dropdowns
    const closeAllDropdowns = (except = null) => {
        document.querySelectorAll('[data-dropdown]').forEach((wrapper) => {
            if (wrapper === except) return;
            const panel = wrapper.querySelector('[data-dropdown-panel]');
            const toggle = wrapper.querySelector('[data-dropdown-toggle]');
            if (panel) panel.classList.add('hidden');
            if (toggle) toggle.setAttribute('aria-expanded', 'false');
        });
    };

    document.querySelectorAll('[data-dropdown]').forEach((wrapper) => {
        const toggle = wrapper.querySelector('[data-dropdown-toggle]');
        const panel = wrapper.querySelector('[data-dropdown-panel]');
        if (!toggle || !panel) return;

        toggle.addEventListener('click', (event) => {
            event.stopPropagation();
            const isHidden = panel.classList.contains('hidden');
            closeAllDropdowns(wrapper);
            panel.classList.toggle('hidden', !isHidden);
            toggle.setAttribute('aria-expanded', String(isHidden));
        });
    });

    document.addEventListener('click', () => closeAllDropdowns());

    // Confirm modals
    const closeAllModals = () => {
        document.querySelectorAll('[data-modal]').forEach((modal) => {
            modal.classList.add('hidden');
            modal.setAttribute('aria-hidden', 'true');
        });
    };

    document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const id = trigger.getAttribute('data-modal-open');
            const modal = document.getElementById(id);
            if (!modal) return;
            modal.classList.remove('hidden');
            modal.setAttribute('aria-hidden', 'false');
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => closeAllModals());
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeAllDropdowns();
            closeAllModals();
        }
    });

    // Dismissible alerts
    document.querySelectorAll('[data-dismiss-alert]').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.closest('[data-alert]')?.remove();
        });
    });
});
