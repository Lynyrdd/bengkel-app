document.addEventListener('DOMContentLoaded', () => {
    const root = document.documentElement;
    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const nextTheme = root.classList.contains('dark') ? 'light' : 'dark';
            root.classList.toggle('dark', nextTheme === 'dark');
            localStorage.setItem('motox-theme', nextTheme);
        });
    });
});
