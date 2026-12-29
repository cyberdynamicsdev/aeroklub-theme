import Alpine from 'alpinejs';

/**
 * Alpine.js — lekka interaktywność (m.in. filtr kadry po roku bez przeładowania).
 * Rejestrujemy globalnie, żeby komponenty Blade mogły używać atrybutów x-data itd.
 */
window.Alpine = Alpine;

/**
 * Powiększanie zdjęć w albumie (single-album.blade.php).
 */
Alpine.data('lightbox', (photos) => ({
  photos,
  index: 0,
  touchX: 0,
  get photo() {
    return this.photos[this.index] ?? { url: '', alt: '', caption: '' };
  },
  open(index) {
    this.index = index;
    this.$refs.dialog.showModal();
  },
  close() {
    this.$refs.dialog.close();
  },
  move(step) {
    this.index = (this.index + step + this.photos.length) % this.photos.length;
  },
  swipe(x) {
    if (Math.abs(x - this.touchX) > 50) this.move(x < this.touchX ? 1 : -1);
  },
}));

Alpine.start();
