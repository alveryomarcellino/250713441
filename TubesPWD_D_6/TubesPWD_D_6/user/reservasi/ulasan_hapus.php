<?php
// DELETE ulasan milik sendiri.
require __DIR__ . "/../../includes/init.php";
wajib_login();

global $koneksi;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int)$_POST["id"]; // id reservasi
    $id_user = (int)$_SESSION["id_user"];

    $query = "DELETE FROM ulasan WHERE id_reservasi='$id'
              AND id_reservasi IN (SELECT id_reservasi FROM reservasi WHERE id_user='$id_user')";
    mysqli_query($koneksi, $query);

    if (mysqli_affected_rows($koneksi) == 1) {
        set_pesan("Ulasan dihapus.");
    } else {
        set_pesan("Ulasan tidak ditemukan.", "error");
    }
}
header("Location: reservasi.php");
exit;
