<?php
// Admin melihat semua ulasan dan dapat menghapus ulasan yang tidak pantas.
require __DIR__ . "/../includes/init.php";
wajib_admin();

global $koneksi;

$query = "SELECT ul.*, r.kode_reservasi, h.nama_homestay, u.nama_lengkap
          FROM ulasan ul
          JOIN reservasi r ON r.id_reservasi = ul.id_reservasi
          JOIN homestay h ON h.id_homestay = r.id_homestay
          JOIN users u ON u.id_user = r.id_user
          ORDER BY ul.created_at DESC";
$result = mysqli_query($koneksi, $query);

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="id" lang="id">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Ulasan - BoBook</title>
    <link rel="stylesheet" type="text/css" href="<?php echo BASE_URL; ?>/assets/css/nav.css?v=<?php echo time(); ?>" />
    <link rel="stylesheet" type="text/css" href="<?php echo BASE_URL; ?>/assets/css/admin/ulasan.css?v=<?php echo time(); ?>" />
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
                <?php if (sudah_login() && $_SESSION['role'] == 'admin') { ?>
                    <li><a href="<?php echo BASE_URL; ?>/admin/dashboard.php">Dashboard</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/admin/homestay.php">Kelola Homestay</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/admin/reservasi.php">Reservasi</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/admin/ulasan.php">Ulasan</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/admin/pengguna.php">Pengguna</a></li>
                <?php } ?>

                <!-- kalo udah login -->
                <?php if (sudah_login()) { ?>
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
                <?php } ?>
            </ul>
        </div>
    </div>

    <h2>Data ulasan</h2>
    <?php if (mysqli_num_rows($result) == 0) { ?>
        <p>Belum ada ulasan.</p>
    <?php } else { ?>
        <div class="tabel-bungkus">
            <table>
                <tr>
                    <th>Tanggal</th>
                    <th>Homestay</th>
                    <th>Tamu</th>
                    <th>Rating</th>
                    <th>Komentar</th>
                    <th>Aksi</th>
                </tr>
                <?php while ($u = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo tanggal_indo($u["created_at"]); ?></td>
                        <td><?php echo e($u["nama_homestay"]); ?><br /><span class="kecil"><?php echo e($u["kode_reservasi"]); ?></span></td>
                        <td><?php echo e($u["nama_lengkap"]); ?></td>
                        <td><span class="bintang"><?php echo bintang($u["rating"]); ?></span></td>
                        <td><?php echo nl2br(e($u["komentar"])); ?></td>
                        <td>
                            <form class="inline" method="post" action="ulasan_hapus.php" onsubmit="return konfirmasiForm(event, this);">
                                <input type="hidden" name="id" value="<?php echo e($u["id_ulasan"]); ?>" />
                                <button type="submit" class="tombol-kecil tombol-bahaya">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            </table>
        </div>
    <?php } ?>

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