document.addEventListener("DOMContentLoaded", function () { // memastikan kode di dalamnya baru dijalankan setelah seluruh struktur HTML halaman selesai dimuat oleh browser, sehingga elemen notifikasinya pasti sudah ada.
    const flashPesan = document.getElementById("flash-pesan"); // Mencari elemen HTML yang memiliki id="flash-pesan" (kotak notifikasi).

    if (flashPesan) {
        setTimeout(function () { // Menunggu selama 3000 milidetik (3 detik) agar pengguna sempat membaca isi pesannya terlebih dahulu.
            flashPesan.style.opacity = "0"; // Setelah 3 detik, transparansi elemen diubah menjadi 0 (transparan penuh). Jika di CSS sudah diberi properti transition: opacity 0.5s, elemen akan terlihat memudar perlahan.
            setTimeout(function () {
                flashPesan.remove(); // Menunggu tambahan 500 milidetik (0,5 detik) sampai animasi memudarnya selesai, lalu menghapus elemen tersebut sepenuhnya dari struktur HTML (remove()) agar tidak memakan ruang kosong atau menghalangi klik di halaman.
            }, 500);
        }, 3000);
    }
});

// fungsi modal konfirmasi form
var formTarget;

function konfirmasiForm(event, form) {
    event.preventDefault(); // mencegah perilaku bawaan browser yang langsung me-reload atau mengirim data form ke server.
    formTarget = form; // menyimpan referensi form yang sedang diproses ke dalam variabel formTarget
    
    document.getElementById("dialog-konfirmasi").style.display = "flex"; // Memunculkan elemen kotak dialog/modal konfirmasi yang sebelumnya tersembunyi
    return false; // Pengaman tambahan agar pengiriman form benar-benar tertahan.
}

function lanjutSubmit() {
    if (formTarget) {
        formTarget.submit(); // form tersebut langsung dikirim secara manual lewat JavaScript
    }
}

function tutupModal() {
    document.getElementById("dialog-konfirmasi").style.display = "none"; //  Menyembunyikan kembali modal konfirmasi.
    formTarget = null; // Mengosongkan kembali variabel penyimpan form agar bersih dan tidak salah kirim di aksi berikutnya.
}
