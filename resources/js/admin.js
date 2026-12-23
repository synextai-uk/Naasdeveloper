document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.getAttribute('data-password-toggle'));
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.setAttribute('aria-pressed', show ? 'true' : 'false');
            button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    });

    const sidebar = document.querySelector('[data-admin-sidebar]');
    const overlay = document.querySelector('[data-admin-overlay]');
    const closeSidebar = () => {
        sidebar?.classList.remove('is-open');
        overlay?.classList.remove('is-open');
    };
    document.querySelector('[data-admin-menu]')?.addEventListener('click', () => {
        sidebar?.classList.toggle('is-open');
        overlay?.classList.toggle('is-open');
    });
    overlay?.addEventListener('click', closeSidebar);

    const userMenu = document.querySelector('[data-user-menu]');
    const userToggle = document.querySelector('[data-user-toggle]');
    const userDropdown = document.querySelector('[data-user-dropdown]');
    const closeUserMenu = () => {
        userDropdown?.classList.add('hidden');
        userToggle?.setAttribute('aria-expanded', 'false');
    };
    userToggle?.addEventListener('click', (event) => {
        event.stopPropagation();
        const open = userDropdown?.classList.contains('hidden');
        userDropdown?.classList.toggle('hidden', !open);
        userToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('click', (event) => {
        if (!userMenu?.contains(event.target)) closeUserMenu();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeUserMenu();
            closeSidebar();
        }
    });

    document.querySelectorAll('[data-editor]').forEach((editor) => {
        const tabs = editor.querySelectorAll('[data-tab]');
        const panels = editor.querySelectorAll('[data-panel]');
        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const id = tab.getAttribute('data-tab');
                tabs.forEach((t) => t.classList.toggle('is-active', t === tab));
                panels.forEach((panel) => panel.classList.toggle('hidden', panel.getAttribute('data-panel') !== id));
            });
        });
    });

    document.querySelectorAll('[data-char-count]').forEach((input) => {
        const target = document.querySelector(`[data-char-for="${input.id}"]`);
        const update = () => {
            if (target) target.textContent = `${input.value.length} characters`;
        };
        input.addEventListener('input', update);
        update();
    });

    const faqList = document.querySelector('[data-faq-list]');
    document.querySelector('[data-faq-add]')?.addEventListener('click', () => {
        if (!faqList) return;
        const index = faqList.querySelectorAll('[data-faq-row]').length;
        const row = document.createElement('div');
        row.className = 'admin-card space-y-3';
        row.setAttribute('data-faq-row', '');
        row.innerHTML = `
            <label class="admin-label">Question</label>
            <input class="admin-input" name="faqs[${index}][question]">
            <label class="admin-label">Answer</label>
            <textarea class="admin-input min-h-24" name="faqs[${index}][answer]"></textarea>
            <button type="button" class="text-sm text-red-700" data-faq-remove>Remove</button>
        `;
        faqList.appendChild(row);
    });
    document.addEventListener('click', (event) => {
        const btn = event.target.closest('[data-faq-remove]');
        if (btn) btn.closest('[data-faq-row]')?.remove();
    });

    const socialList = document.querySelector('[data-social-list]');
    document.querySelector('[data-social-add]')?.addEventListener('click', () => {
        if (!socialList) return;
        const index = socialList.querySelectorAll('[data-social-row]').length;
        const row = document.createElement('div');
        row.className = 'grid gap-3 sm:grid-cols-[1fr_2fr_auto]';
        row.setAttribute('data-social-row', '');
        row.innerHTML = `
            <input class="admin-input" name="social[${index}][label]" placeholder="Label">
            <input class="admin-input" name="social[${index}][url]" placeholder="https://">
            <button type="button" class="admin-btn-ghost" data-social-remove>Remove</button>
        `;
        socialList.appendChild(row);
    });
    document.addEventListener('click', (event) => {
        const btn = event.target.closest('[data-social-remove]');
        if (btn) btn.closest('[data-social-row]')?.remove();
    });

    const form = document.querySelector('[data-unsaved-form]');
    if (form) {
        let dirty = false;
        form.addEventListener('input', () => { dirty = true; });
        form.addEventListener('submit', () => { dirty = false; });
        window.addEventListener('beforeunload', (event) => {
            if (!dirty) return;
            event.preventDefault();
            event.returnValue = '';
        });
    }
});
