/**
 * Mode terang/gelap.
 *
 * Class .dark sudah dipasang oleh skrip inline di <head> (layouts/app)
 * SEBELUM CSS dirender, sehingga tidak ada kedip (flash). Store ini hanya
 * mengurus toggle dan menjaga class tetap benar setelah wire:navigate.
 */
const KEY = 'theme';
const media = window.matchMedia('(prefers-color-scheme: dark)');

function preferred() {
    const saved = localStorage.getItem(KEY);
    return saved ? saved === 'dark' : media.matches;
}

function apply(dark) {
    document.documentElement.classList.toggle('dark', dark);
}

const theme = {
    dark: preferred(),

    toggle() {
        this.dark = !this.dark;
        localStorage.setItem(KEY, this.dark ? 'dark' : 'light');
        apply(this.dark);
    },
};

// Ikuti pengaturan sistem selama pengguna belum memilih manual.
media.addEventListener('change', (e) => {
    if (localStorage.getItem(KEY)) return;
    theme.dark = e.matches;
    apply(e.matches);
});

// wire:navigate mengganti isi halaman; pastikan class tetap konsisten.
document.addEventListener('livewire:navigated', () => apply(preferred()));

export default theme;
