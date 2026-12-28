// Pencarian cepat pada tabel admin
document.querySelector('[data-cari]')?.addEventListener('input', (e) => {
    const kata = e.target.value.toLowerCase();
    document.querySelectorAll('tbody tr').forEach((baris) => {
        baris.hidden = !baris.textContent.toLowerCase().includes(kata);
    });
});

// Pratinjau foto sebelum disimpan
const foto = document.getElementById('foto');
foto?.addEventListener('change', () => {
    if (!foto.files[0]) return;
    let gambar = document.querySelector('.pratinjau');
    if (!gambar) {
        gambar = document.createElement('img');
        gambar.className = 'pratinjau';
        foto.after(gambar);
    }
    gambar.src = URL.createObjectURL(foto.files[0]);
});