<?php
// Menampilkan foto bukti pembayaran HANYA untuk pemiliknya dan admin.
// (Foto disimpan di uploads/bukti/ yang tidak bisa dibuka langsung lewat alamat file.)
require __DIR__ . "/../../includes/init.php";
wajib_login();

global $koneksi;

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0; // id reservasi
$id_user = (int)$_SESSION["id_user"]; // ambil id_user dari session

$syarat = "p.id_reservasi='$id'";
if ($_SESSION["role"] != "admin") {
    $syarat .= " AND r.id_user='$id_user'"; // ketika role bukan admin ada syarat hanya user yang bisa membuka bukti bayar
}
$query = "SELECT p.bukti_transfer FROM pembayaran p
          JOIN reservasi r ON r.id_reservasi = p.id_reservasi
          WHERE $syarat";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 0) {
    http_response_code(404);
    echo "Bukti pembayaran tidak ditemukan.";
    exit;
}
$row = mysqli_fetch_assoc($result);

$nama = basename($row["bukti_transfer"]); // Mengambil nama filenya saja. 
// Fungsi basename() mencegah serangan Directory Traversal (upaya mengakses folder lain menggunakan karakter seperti ../).
$path = __DIR__ . "/../../uploads/bukti/" . $nama;
if (!is_file($path)) { // memastikan file ada
    http_response_code(404);
    echo "File bukti pembayaran tidak ditemukan.";
    exit;
}

$ekstensi = strtolower(pathinfo($nama, PATHINFO_EXTENSION)); // mengambil ekstensi file (misalnya jpg atau png) dan mengubahnya menjadi huruf kecil semua.
header("Content-Type: " . ($ekstensi == "png" ? "image/png" : "image/jpeg")); // memberi tahu browser bahwa respons yang dikirim adalah gambar (image/png atau image/jpeg), bukan halaman HTML biasa.
header("Content-Length: " . filesize($path)); // menginformasikan ukuran file dalam byte agar browser dapat memuat gambar dengan tepat.
header("X-Content-Type-Options: nosniff"); // header keamanan untuk mencegah browser menebak-nebak tipe file secara otomatis (mencegah eksekusi skrip berbahaya jika ada file yang menyamar sebagai gambar).
readfile($path); // Membaca isi file gambar dari folder privat server dan mengirimkannya langsung ke browser untuk ditampilkan.
