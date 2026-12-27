// Loaded in <head> without defer, so the saved theme applies before anything is drawn.
const root = document.documentElement;

root.dataset.theme = localStorage.getItem('theme') ?? 'light';

document.addEventListener('click', (event) => {
    if (! event.target.closest('[data-theme-toggle]')) return;

    root.dataset.theme = root.dataset.theme === 'dark' ? 'light' : 'dark';
    localStorage.setItem('theme', root.dataset.theme);
});
