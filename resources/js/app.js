// Entry point JS untuk area aplikasi terautentikasi

function initCustomSelects() {
    const selects = document.querySelectorAll('select:not([data-native-select])');

    const closeAll = (exceptWrapper = null) => {
        document.querySelectorAll('.mx-select-wrapper').forEach((wrapper) => {
            if (wrapper === exceptWrapper) return;
            const panel = wrapper.querySelector('.mx-select-panel');
            const trigger = wrapper.querySelector('.mx-select-trigger');
            const chevron = wrapper.querySelector('.mx-select-chevron');
            panel?.classList.add('hidden');
            trigger?.setAttribute('aria-expanded', 'false');
            chevron?.classList.remove('rotate-180');
        });
    };

    selects.forEach((select) => {
        if (select.dataset.customized === '1') return;
        select.dataset.customized = '1';

        const wrapper = document.createElement('div');
        wrapper.className = select.classList.contains('flex-1')
            ? 'mx-select-wrapper relative flex-1 min-w-0 w-full'
            : 'mx-select-wrapper relative min-w-0 w-full sm:w-auto';
        if (select.classList.contains('w-full')) {
            wrapper.classList.add('w-full');
        }

        select.parentNode.insertBefore(wrapper, select);
        wrapper.appendChild(select);
        select.classList.add('sr-only');
        select.tabIndex = -1;

        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.className = 'mx-select-trigger w-full min-h-[44px] px-3.5 py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-left text-sm text-slate-900 dark:text-slate-100 flex items-center justify-between gap-2 hover:border-slate-400 dark:hover:border-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2 dark:focus:ring-offset-slate-800 transition-colors';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');

        const labelSpan = document.createElement('span');
        labelSpan.className = 'truncate';

        const chevron = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        chevron.setAttribute('viewBox', '0 0 24 24');
        chevron.setAttribute('fill', 'none');
        chevron.setAttribute('stroke', 'currentColor');
        chevron.setAttribute('stroke-width', '2');
        chevron.classList.add('mx-select-chevron', 'w-4', 'h-4', 'shrink-0', 'text-slate-400', 'transition-transform', 'duration-150');
        chevron.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>';

        trigger.appendChild(labelSpan);
        trigger.appendChild(chevron);

        const panel = document.createElement('div');
        panel.className = 'mx-select-panel hidden absolute left-0 right-0 sm:min-w-[240px] z-[250] mt-1.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-lg overflow-hidden';

        const remoteUrl = select.dataset.remoteUrl || '';
        let searchInput = null;
        if (select.options.length > 4 || remoteUrl !== '') {
            const searchWrap = document.createElement('div');
            searchWrap.className = 'p-2 border-b border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/60';
            searchInput = document.createElement('input');
            searchInput.type = 'text';
            searchInput.placeholder = remoteUrl ? 'Ketik untuk mencari...' : 'Cari pilihan...';
            searchInput.className = 'w-full min-h-[38px] px-3 rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-900 text-xs text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-600';
            searchWrap.appendChild(searchInput);
            panel.appendChild(searchWrap);
        }

        const list = document.createElement('ul');
        list.setAttribute('role', 'listbox');
        list.className = 'max-h-60 overflow-y-auto py-1 divide-y divide-slate-100 dark:divide-slate-700/40';
        panel.appendChild(list);

        const renderOptions = (filter = '') => {
            list.innerHTML = '';
            const q = filter.trim().toLowerCase();
            let visibleCount = 0;

            Array.from(select.options).forEach((opt) => {
                if (q && !opt.text.toLowerCase().includes(q)) return;
                visibleCount++;

                const li = document.createElement('li');
                const isSelected = opt.value === select.value;
                li.setAttribute('role', 'option');
                li.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                li.className = isSelected
                    ? 'px-3.5 py-2.5 text-sm flex items-center justify-between gap-2 cursor-pointer bg-blue-50 text-blue-800 dark:bg-blue-950/70 dark:text-blue-300 font-medium'
                    : 'px-3.5 py-2.5 text-sm flex items-center justify-between gap-2 cursor-pointer text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700/60';

                const textSpan = document.createElement('span');
                textSpan.className = 'truncate';
                textSpan.textContent = opt.text;
                li.title = opt.text;
                li.appendChild(textSpan);

                if (isSelected) {
                    const check = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
                    check.setAttribute('viewBox', '0 0 24 24');
                    check.setAttribute('fill', 'none');
                    check.setAttribute('stroke', 'currentColor');
                    check.setAttribute('stroke-width', '2.2');
                    check.classList.add('w-4', 'h-4', 'shrink-0');
                    check.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>';
                    li.appendChild(check);
                }

                li.addEventListener('click', () => {
                    select.value = opt.value;
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                    syncLabel();
                    closeAll();
                    trigger.focus();
                });

                list.appendChild(li);
            });

            if (visibleCount === 0) {
                const emptyLi = document.createElement('li');
                emptyLi.className = 'px-3.5 py-3 text-xs text-slate-500 dark:text-slate-400 text-center';
                emptyLi.textContent = 'Pilihan tidak ditemukan.';
                list.appendChild(emptyLi);
            }
        };

        const syncLabel = () => {
            const selectedOpt = select.options[select.selectedIndex];
            const text = selectedOpt ? selectedOpt.text : 'Pilih...';
            labelSpan.textContent = text;
            trigger.title = selectedOpt && selectedOpt.value !== '' ? text : '';
            if (selectedOpt && selectedOpt.value === '') {
                labelSpan.classList.add('text-slate-500', 'dark:text-slate-400');
            } else {
                labelSpan.classList.remove('text-slate-500', 'dark:text-slate-400');
            }
        };

        syncLabel();
        renderOptions();

        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = !panel.classList.contains('hidden');
            closeAll(wrapper);
            if (isOpen) {
                panel.classList.add('hidden');
                trigger.setAttribute('aria-expanded', 'false');
                chevron.classList.remove('rotate-180');
            } else {
                renderOptions('');
                if (searchInput) searchInput.value = '';
                panel.classList.remove('hidden');
                trigger.setAttribute('aria-expanded', 'true');
                chevron.classList.add('rotate-180');
                if (searchInput) {
                    setTimeout(() => searchInput.focus(), 10);
                }
            }
        });

        let debounceTimer = null;
        searchInput?.addEventListener('input', (e) => {
            const q = e.target.value;
            if (!remoteUrl) {
                renderOptions(q);
                return;
            }

            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(async () => {
                try {
                    const res = await fetch(`${remoteUrl}?q=${encodeURIComponent(q)}`, {
                        headers: { 'Accept': 'application/json' },
                    });
                    if (!res.ok) return;
                    const json = await res.json();
                    const currentVal = select.value;
                    const currentText = select.options[select.selectedIndex]?.text || '';
                    const placeholderOpt = select.options[0]?.value === '' ? select.options[0].text : null;

                    select.innerHTML = '';
                    if (placeholderOpt !== null) {
                        const ph = new Option(placeholderOpt, '');
                        select.add(ph);
                    }
                    const seen = new Set();
                    if (currentVal !== '') {
                        select.add(new Option(currentText, currentVal, true, true));
                        seen.add(currentVal);
                    }
                    (json.results || []).forEach((item) => {
                        if (seen.has(item.value)) return;
                        seen.add(item.value);
                        select.add(new Option(item.label, item.value));
                    });
                    renderOptions('');
                } catch (_) {
                    renderOptions(q);
                }
            }, 220);
        });

        searchInput?.addEventListener('click', (e) => e.stopPropagation());

        wrapper.appendChild(trigger);
        wrapper.appendChild(panel);
    });

    document.addEventListener('click', () => closeAll());
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAll();
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const root = document.documentElement;
    const themeButtons = document.querySelectorAll('[data-theme-toggle]');

    const applyTheme = (theme) => {
        if (theme === 'dark') {
            root.classList.add('dark');
        } else {
            root.classList.remove('dark');
        }
        localStorage.setItem('motox-theme', theme);
    };

    themeButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextTheme = root.classList.contains('dark') ? 'light' : 'dark';
            applyTheme(nextTheme);
        });
    });

    // Mobile navigation drawer
    const openDrawerBtn = document.querySelector('[data-drawer-open]');
    const closeDrawerBtns = document.querySelectorAll('[data-drawer-close]');
    const drawer = document.getElementById('mobile-drawer');
    const backdrop = document.getElementById('mobile-drawer-backdrop');

    const openDrawer = () => {
        if (!drawer || !backdrop) return;
        drawer.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
        openDrawerBtn?.setAttribute('aria-expanded', 'true');
        document.body.classList.add('overflow-hidden');
        drawer.querySelector('a, button')?.focus();
    };

    const closeDrawer = () => {
        if (!drawer || !backdrop) return;
        drawer.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
        openDrawerBtn?.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('overflow-hidden');
        openDrawerBtn?.focus();
    };

    openDrawerBtn?.addEventListener('click', openDrawer);
    closeDrawerBtns.forEach((btn) => btn.addEventListener('click', closeDrawer));
    backdrop?.addEventListener('click', closeDrawer);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && drawer && !drawer.classList.contains('-translate-x-full')) {
            closeDrawer();
        }
    });

    // Desktop sidebar collapse toggle
    const collapseBtn = document.querySelector('[data-sidebar-collapse]');
    const sidebar = document.getElementById('desktop-sidebar');

    if (collapseBtn && sidebar) {
        const savedCollapsed = localStorage.getItem('motox-sidebar-collapsed') === '1';
        if (savedCollapsed) {
            sidebar.classList.add('is-collapsed');
            collapseBtn.setAttribute('aria-expanded', 'false');
        }

        collapseBtn.addEventListener('click', () => {
            const isCollapsed = sidebar.classList.toggle('is-collapsed');
            collapseBtn.setAttribute('aria-expanded', isCollapsed ? 'false' : 'true');
            localStorage.setItem('motox-sidebar-collapsed', isCollapsed ? '1' : '0');
        });
    }

    initCustomSelects();

    // Tooltip untuk item sidebar saat diciutkan dan teks yang terpotong (.truncate)
    document.querySelectorAll('.sidebar-nav-item').forEach((link) => {
        const label = link.querySelector('.sidebar-label')?.textContent?.trim();
        if (label && !link.title) {
            link.title = label;
        }
    });

    const syncTruncateTitles = () => {
        document.querySelectorAll('.truncate').forEach((el) => {
            const text = el.textContent?.trim();
            if (!text) return;
            if (el.scrollWidth > el.clientWidth) {
                el.title = text;
            } else if (el.dataset.autoTitle === '1') {
                el.removeAttribute('title');
            }
            if (el.scrollWidth > el.clientWidth) {
                el.dataset.autoTitle = '1';
            }
        });
    };

    syncTruncateTitles();
    window.addEventListener('resize', syncTruncateTitles);

    // Custom Confirmation Modal
    const confirmModal = document.getElementById('confirm-modal');
    const confirmMessage = document.getElementById('confirm-modal-message');
    const confirmOkBtn = document.getElementById('confirm-modal-ok');
    const confirmCancelBtn = document.getElementById('confirm-modal-cancel');
    let pendingForm = null;
    let lastTriggerEl = null;

    const closeConfirmModal = () => {
        if (!confirmModal) return;
        confirmModal.classList.add('hidden');
        confirmModal.classList.remove('flex');
        pendingForm = null;
        lastTriggerEl?.focus();
    };

    if (confirmModal) {
        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (!(form instanceof HTMLFormElement)) return;
            const msg = form.dataset.confirm;
            if (!msg) return;

            e.preventDefault();
            pendingForm = form;
            lastTriggerEl = document.activeElement instanceof HTMLElement ? document.activeElement : null;
            if (confirmMessage) confirmMessage.textContent = msg;
            confirmModal.classList.remove('hidden');
            confirmModal.classList.add('flex');
            confirmCancelBtn?.focus();
        });

        confirmOkBtn?.addEventListener('click', () => {
            if (!pendingForm) return;
            const formToSubmit = pendingForm;
            delete formToSubmit.dataset.confirm;
            closeConfirmModal();
            formToSubmit.submit();
        });

        confirmCancelBtn?.addEventListener('click', closeConfirmModal);
        confirmModal.addEventListener('click', (e) => {
            if (e.target === confirmModal) closeConfirmModal();
        });
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !confirmModal.classList.contains('hidden')) {
                closeConfirmModal();
            }
        });
    }
});
