<?php
require  __DIR__ . "/../includes/init.php";
wajib_admin();
global $koneksi;


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int)$_POST["id"];
    mysqli_query($koneksi, "DELETE FROM ulasan WHERE id_ulasan='$id'");
    if (mysqli_affected_rows($koneksi) == 1) {
        set_pesan("Ulasan dihapus.");
    } else {
        set_pesan("Ulasan tidak ditemukan.", "error");
    }
}
header("Location: ulasan.php");
exit;
