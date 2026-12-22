// PEMROGRAMAN WEB - JavaScript DOM dan Event Listener: membuka atau menutup menu navigasi.
const t = document.getElementById('toggle'), m = document.getElementById('menu'); if (t && m) t.addEventListener('click', () => m.classList.toggle('show'));

// PEMROGRAMAN WEB - JavaScript DOM: fallback otomatis jika gambar wisata gagal dimuat.
const applyImageFallback = (img) => {
    const fallback = img.getAttribute('data-fallback');
    if (!fallback || img.dataset.fallbackApplied === '1') return;
    img.dataset.fallbackApplied = '1';
    img.removeAttribute('referrerpolicy');
    img.src = fallback;
};

document.querySelectorAll('img[data-fallback]').forEach((img) => {
    img.addEventListener('error', () => applyImageFallback(img), { once: true });
    if (img.complete && img.naturalWidth === 0) {
        applyImageFallback(img);
    }
});