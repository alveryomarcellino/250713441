<?php
// Pengguna menulis (CREATE) atau mengubah (UPDATE) ulasan untuk reservasi yang sudah selesai.
require  __DIR__ . "/../../includes/init.php";
wajib_login();

global $koneksi;

if ($_SESSION["role"] != "user") {
    header("Location: " . BASE_URL . "/admin/ulasan.php");
    exit;
}

$id = isset($_REQUEST["id"]) ? (int)$_REQUEST["id"] : 0; // id reservasi
$id_user = (int)$_SESSION["id_user"];

$query = "SELECT r.*, h.nama_homestay, ul.id_ulasan, ul.rating, ul.komentar
          FROM reservasi r
          JOIN homestay h ON h.id_homestay = r.id_homestay
          LEFT JOIN ulasan ul ON ul.id_reservasi = r.id_reservasi
          WHERE r.id_reservasi='$id' AND r.id_user='$id_user'";
$result = mysqli_query($koneksi, $query);
if (mysqli_num_rows($result) == 0) {
    set_pesan("Reservasi tidak ditemukan.", "error");
    header("Location: reservasi.php");
    exit;
}
$r = mysqli_fetch_assoc($result);

if (!boleh_ulasan($r["status"], $r["tgl_checkout"])) {
    set_pesan("Ulasan baru bisa ditulis setelah masa menginap selesai (reservasi dikonfirmasi dan check-out sudah lewat).", "error");
    header("Location: reservasi.php");
    exit;
}

$sudah_ada = ($r["id_ulasan"] != null);
$rating = $sudah_ada ? (int)$r["rating"] : 5;
$komentar = $sudah_ada ? $r["komentar"] : "";
$error = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $rating = (int)$_POST["rating"];
    $komentar = trim($_POST["komentar"]);

    if ($rating < 1 || $rating > 5) {
        $error[] = "Rating harus antara 1 sampai 5.";
    }
    if (strlen($komentar) > 500) {
        $error[] = "Komentar maksimal 500 karakter.";
    }

    if (count($error) == 0) {
        if ($sudah_ada) {
            $query = "UPDATE ulasan SET rating='$rating', komentar='$komentar' WHERE id_reservasi='$id'";
            mysqli_query($koneksi, $query);
            set_pesan("Ulasan berhasil diperbarui.");
        } else {
            $query = "INSERT INTO ulasan SET id_reservasi='$id', rating='$rating', komentar='$komentar'";
            mysqli_query($koneksi, $query);
            if (mysqli_affected_rows($koneksi) == 1) {
                set_pesan("Terima kasih! Ulasan berhasil tersimpan.");
            } else {
                set_pesan("Ulasan gagal disimpan.", "error");
            }
        }
        header("Location: reservasi.php");
        exit;
    }
}

$judul = $sudah_ada ? "Ubah Ulasan" : "Tulis Ulasan";
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="id" lang="id">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title><?php echo $judul ?> - BoBook</title>
    <link rel="stylesheet" type="text/css" href="<?php echo BASE_URL; ?>/assets/css/nav.css?v=<?php echo time(); ?>" />
    <link rel="stylesheet" type="text/css" href="<?php echo BASE_URL; ?>/assets/css/ulasan.css?v=<?php echo time(); ?>" />
    <script type="text/javascript" src="<?php echo BASE_URL; ?>/assets/js/script.js?v=<?php echo time(); ?>"></script>
</head>

<body>
    <?php tampil_pesan() ?>
    <div id="nav">
        <div class="head-nav">
            <div class="logo">
                <a href="<?php echo BASE_URL; ?>/index.php">
                    <img src="<?php echo BASE_URL; ?>/assets/img/logo.png" alt="Logo BoBook" />
                </a>
            </div>
            <ul class="menu-navigasi">
                <li><a href="<?php echo BASE_URL; ?>/index.php">Beranda</a></li>
                <li><a href="<?php echo BASE_URL; ?>/index.php">HomeStay</a></li>
                <?php if (sudah_login() && $_SESSION['role'] == 'user') { ?>
                    <li><a href="<?php echo BASE_URL; ?>/user/reservasi/reservasi.php">Reservasi Saya</a></li>
                <?php } ?>
                <?php if (sudah_login() && $_SESSION['role'] == 'admin') { ?>
                    <li><a href="<?php echo BASE_URL; ?>/admin/dashboard.php">Dashboard</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/admin/homestay.php">Kelola Homestay</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/admin/reservasi.php">Reservasi</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/admin/ulasan.php">Ulasan</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/admin/pengguna.php">Pengguna</a></li>
                <?php } ?>

                <li>
                    <a class="profil-link" href="<?php echo BASE_URL; ?>/user/profil.php">
                        <?php if (!empty($_SESSION['foto'])) { ?>
                            <img class="avatar" src="<?php echo url_foto("profil", $_SESSION['foto']) ?>" alt="Foto profil" />
                        <?php } else { ?>
                            <span class="avatar avatar-huruf"><?php echo e(strtoupper($_SESSION['nama'][0])); ?></span>
                        <?php } ?>
                        <span><?php echo e($_SESSION['nama']); ?></span>
                    </a>
                </li>
                <li><a class="logout-link" href="<?php echo BASE_URL; ?>/auth/logout.php">Keluar</a></li>
            </ul>
        </div>
    </div>

    <div class="form-kotak">
        <h2><?php echo e($judul); ?></h2>
        <p><strong><?php echo e($r["nama_homestay"]); ?></strong><br />
            <span class="kecil">Menginap <?php echo tanggal_indo($r["tgl_checkin"]); ?> s/d <?php echo tanggal_indo($r["tgl_checkout"]); ?> (<?php echo e($r["kode_reservasi"]); ?>)</span>
        </p>
        <?php foreach ($error as $pesan) { ?>
            <div class="pesan pesan-error"><?php echo e($pesan); ?></div>
        <?php } ?>
        <form method="post" action="ulasan.php">
            <input type="hidden" name="id" value="<?php echo e($id); ?>" />

            <label>Rating</label>
            <div class="rating-pilih">
                <?php for ($i = 5; $i >= 1; $i--) { ?>
                    <label><input type="radio" name="rating" value="<?php echo $i; ?>" <?php echo $rating == $i ? ' checked="checked"' : ""; ?> /> <?php echo $i; ?> <span class="bintang">&#9733;</span></label>
                <?php } ?>
            </div>

            <label for="komentar">Komentar (opsional, maks. 500 karakter)</label>
            <textarea id="komentar" name="komentar" rows="5" cols="40"><?php echo e($komentar); ?></textarea>

            <div class="aksi">
                <button type="submit">Simpan ulasan</button>
                <a class="tombol tombol-garis" href="reservasi.php">Batal</a>
            </div>
        </form>
        <?php if ($sudah_ada) { ?>
            <form class="inline" method="post" action="ulasan_hapus.php" onsubmit="return konfirmasiForm(event, this);" style="margin-top: 12px;">
                <input type="hidden" name="id" value="<?php echo e($id); ?>" />
                <button type="submit" class="tombol-kecil tombol-bahaya">Hapus ulasan</button>
            </form>
        <?php } ?>
    </div>

    <div id="dialog-konfirmasi" class="dialog-overlay" style="display: none;">
        <div class="dialog-kotak">
            <p id="dialog-teks">Apakah Anda yakin?</p>
            <div class="dialog-aksi">
                <button type="button" class="tombol-kecil tombol-bahaya" onclick="lanjutSubmit()">Ya, Hapus</button>
                <button type="button" class="tombol-kecil tombol-garis" onclick="tutupModal()">Batal</button>
            </div>
        </div>
    </div>
</body>