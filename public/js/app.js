// 1. Biarkan efek loading tombol login berada di dalam DOMContentLoaded
document.addEventListener('DOMContentLoaded', function () {
    const loginForm = document.getElementById('loginForm');
    const loginBtn = document.getElementById('loginBtn');

    if (loginForm) {
        loginForm.addEventListener('submit', function () {
            loginBtn.innerText = 'Memverifikasi...';
            loginBtn.style.opacity = '0.7';
            loginBtn.style.pointerEvents = 'none';
        });
    }
}); // <-- Batas akhir DOMContentLoaded aman di sini

// 2. KELUARKAN KEDUA FUNGSI INI KE AREA GLOBAL BIAR BISA DIKLIK OLEH TOMBOL HTML CO-WORKER LU!
function openModal(id) { 
    document.getElementById(id).classList.add('show'); 
}

function closeModal(id) { 
    document.getElementById(id).classList.remove('show'); 
}

// 1. Fungsi openEdit yang sekarang menerima data object bersih
function openEdit(id, nama, username, email) {
    document.getElementById('editNama').value = nama;
    document.getElementById('editUsername').value = username;
    document.getElementById('editEmail').value = email ? email : '';

    // Set rute update form secara dinamis
    document.getElementById('editForm').action = `/admin/petugas/${id}`;

    openModal('editModal');
}

// 2. KODINGAN PENYELAMAT: Otomatis jalankan fungsi pas tombol edit di-klik
document.addEventListener('DOMContentLoaded', function () {
    // Cari semua tombol yang punya class .btn-edit-petugas
    document.querySelectorAll('.btn-edit-petugas').forEach(button => {
        button.addEventListener('click', function () {
            // Ambil data dari atribut HTML data-* tadi
            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama');
            const username = this.getAttribute('data-username');
            const email = this.getAttribute('data-email');
            
            // Lempar ke fungsi openEdit dengan aman tanpa takut eror syntax koma!
            openEdit(id, nama, username, email);
        });
    });
});