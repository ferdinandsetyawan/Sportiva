import './bootstrap';

import Alpine from 'alpinejs';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
window.Swal = Swal;

function readCssVar(name) {
    return getComputedStyle(document.documentElement).getPropertyValue(name).trim();
}

function prefersReducedMotion() {
    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

function applyTheme(theme) {
    const isDark = theme === 'dark';
    document.documentElement.classList.toggle('dark', isDark);
    document.documentElement.dataset.theme = theme;

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        const label = button.querySelector('[data-theme-label]');
        if (label) {
            label.textContent = isDark ? button.dataset.labelLight : button.dataset.labelDark;
        }
    });
}

function initThemeToggle() {
    const current = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
    applyTheme(current);

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const next = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
            try {
                localStorage.setItem('sportiva-theme', next);
            } catch {
                // Storage can be blocked in private browsing; apply in-memory without failing.
            }
            applyTheme(next);
        });
    });
}

function announceLive(message) {
    const region = document.getElementById('sportiva-live-region');
    if (!region) {
        return;
    }
    region.textContent = '';
    requestAnimationFrame(() => {
        region.textContent = message;
    });
}

function initFlashToasts() {
    const dataNode = document.getElementById('sportiva-toast-data');
    if (!dataNode) {
        return;
    }

    let items = [];
    try {
        items = JSON.parse(dataNode.textContent || '[]');
    } catch {
        return;
    }

    if (!Array.isArray(items) || items.length === 0) {
        return;
    }

    const first = items[0];
    announceLive(first.message);

    const noAnim = prefersReducedMotion()
        ? { showClass: { popup: '' }, hideClass: { popup: '' } }
        : {};

    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: first.type,
        title: first.message,
        showConfirmButton: false,
        showCloseButton: true,
        timer: 4200,
        background: readCssVar('--surface-card'),
        color: readCssVar('--ink-primary'),
        customClass: {
            popup: 'sp-swal-toast',
        },
        ...noAnim,
    });
}

function initConfirmForms() {
    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.dataset.confirmTitle) {
            return;
        }

        if (form.dataset.confirmed === 'true') {
            return;
        }

        event.preventDefault();
        const trigger = document.activeElement instanceof HTMLElement ? document.activeElement : null;

        const noAnim = prefersReducedMotion()
            ? { showClass: { popup: '' }, hideClass: { popup: '' } }
            : {};

        Swal.fire({
            title: form.dataset.confirmTitle,
            text: form.dataset.confirmText || '',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: form.dataset.confirmButton || 'Confirm',
            cancelButtonText: form.dataset.cancelButton || 'Cancel',
            confirmButtonColor: readCssVar('--danger'),
            cancelButtonColor: readCssVar('--border-control'),
            background: readCssVar('--surface-card'),
            color: readCssVar('--ink-primary'),
            focusCancel: true,
            ...noAnim,
        }).then((result) => {
            if (result.isConfirmed) {
                form.dataset.confirmed = 'true';
                form.submit();
            } else if (trigger) {
                trigger.focus();
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle();
    initFlashToasts();
    initConfirmForms();
});

Alpine.start();
