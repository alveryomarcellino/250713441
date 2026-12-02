<?php
require __DIR__ . "/../includes/init.php";
session_start();
session_unset(); // menghapus semua variabel session
session_destroy(); // menghapus session sampai ke penyimpanan

session_start();
set_pesan("Logout Berhasil !");
header("Location: login.php"); // direct ke login page
exit;
