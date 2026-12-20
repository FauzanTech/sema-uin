/**
 * Mode terang/gelap.
 *
 * Class .dark sudah dipasang oleh skrip inline di <head> (layouts/app)
 * SEBELUM CSS dirender, sehingga tidak ada kedip (flash). Store ini hanya
 * mengurus toggle dan menjaga class tetap benar setelah wire:navigate.
 */
const KEY = 'theme';

// Identitas visual utama adalah mode gelap; mode terang tetap tersedia lewat tombol.
function preferred() {
    const saved = localStorage.getItem(KEY);
    return saved ? saved === 'dark' : true;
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


// wire:navigate mengganti isi halaman; pastikan class tetap konsisten.
document.addEventListener('livewire:navigated', () => apply(preferred()));

export default theme;
