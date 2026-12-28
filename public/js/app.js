document.documentElement.classList.add('js');

const navbar = document.querySelector('.navbar');
window.addEventListener('scroll', () => navbar?.classList.toggle('turun', scrollY > 10));

document.querySelector('.hamburger')?.addEventListener('click', () => {
    document.querySelector('.menu').classList.toggle('buka');
});

// Tutup dropdown saat klik di luar
document.addEventListener('click', (e) => {
    document.querySelectorAll('details[open]').forEach((d) => {
        if (!d.contains(e.target)) d.open = false;
    });
});

// Judul produk yang pernah diklik tetap berwarna biru
let dilihat = [];
try { dilihat = JSON.parse(sessionStorage.getItem('dilihat')) || []; } catch {}

document.querySelectorAll('.card-link').forEach((link) => {
    if (dilihat.includes(link.dataset.id)) link.classList.add('dipilih');

    link.addEventListener('click', () => {
        link.classList.add('dipilih');
        try { sessionStorage.setItem('dilihat', JSON.stringify([...dilihat, link.dataset.id])); } catch {}
    });
});

// Kartu muncul saat digulir
const pengamat = new IntersectionObserver((daftar) => daftar.forEach((item) => {
    if (item.isIntersecting) {
        item.target.classList.add('muncul');
        pengamat.unobserve(item.target);
    }
}));
document.querySelectorAll('.card').forEach((card) => pengamat.observe(card));

// Tombol lihat password
document.querySelectorAll('[data-lihat]').forEach((tombol) => {
    tombol.addEventListener('click', () => {
        const input = document.getElementById(tombol.dataset.lihat);
        input.type = input.type === 'password' ? 'text' : 'password';
    });
});