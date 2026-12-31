<?php
session_start();
require_once 'koneksi.php';

if (!isset($koneksi) && isset($conn)) {
    $koneksi = $conn;
}
if (!isset($koneksi) && isset($mysqli)) {
    $koneksi = $mysqli;
}
if (!isset($koneksi) || !($koneksi instanceof mysqli)) {
    die("Koneksi database tidak ditemukan. Periksa koneksi.php");
}

$koneksi->set_charset("utf8mb4");

function aman($nilai) {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = "";
$edit_pembayaran = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )) {
        die("Permintaan tidak valid.");
    }

    $aksi = $_POST['aksi'] ?? '';

    try {

        // TAMBAH DATA PEMBAYARAN
        if ($aksi === 'create') {

            $id_pembayaran = trim($_POST['id_pembayaran'] ?? '');
            $id_pesanan = trim($_POST['id_pesanan'] ?? '');
            $tanggal_bayar = trim($_POST['tanggal_bayar'] ?? '');
            $metode_bayar = trim($_POST['metode_bayar'] ?? '');
            $jumlah_bayar = trim($_POST['jumlah_bayar'] ?? '');

            if ($id_pembayaran === '' || $id_pesanan === '' || $tanggal_bayar === '' || $metode_bayar === '' || $jumlah_bayar === '') {

                $message = "Semua field wajib diisi!";

            } elseif (
                mb_strlen($id_pembayaran) > 5 ||
                mb_strlen($id_pesanan) > 5 ||
                mb_strlen($metode_bayar) > 20
            ) {

                $message = "Panjang data melebihi batas kolom!";

            } elseif (!is_numeric($jumlah_bayar) || (float)$jumlah_bayar <= 0) {

                $message = "Jumlah bayar harus berupa angka lebih dari 0!";

            } else {

                $cek = $koneksi->prepare(
                    "SELECT id_pembayaran FROM tbl_pembayaran_1011
                    WHERE id_pembayaran = ?"
                );

                $cek->bind_param("s", $id_pembayaran);
                $cek->execute();
                $cek->store_result();

                if ($cek->num_rows > 0) {

                    $message = "ID Pembayaran sudah terdaftar!";
                    $cek->close();

                } else {

                    $cek->close();

                    $jumlah_decimal = (float)$jumlah_bayar;

                    $stmt = $koneksi->prepare(
                        "INSERT INTO tbl_pembayaran_1011
                        (id_pembayaran, id_pesanan, tanggal_bayar, metode_bayar, jumlah_bayar)
                        VALUES (?, ?, ?, ?, ?)"
                    );

                    $stmt->bind_param(
                        "ssssd",
                        $id_pembayaran,
                        $id_pesanan,
                        $tanggal_bayar,
                        $metode_bayar,
                        $jumlah_decimal
                    );

                    $stmt->execute();
                    $stmt->close();

                    header("Location: pembayaran.php?success=1");
                    exit();
                }
            }
        }

        // UPDATE DATA PEMBAYARAN
        if ($aksi === 'update') {

            $id_pembayaran = trim($_POST['id_pembayaran'] ?? '');
            $id_pesanan = trim($_POST['id_pesanan'] ?? '');
            $tanggal_bayar = trim($_POST['tanggal_bayar'] ?? '');
            $metode_bayar = trim($_POST['metode_bayar'] ?? '');
            $jumlah_bayar = trim($_POST['jumlah_bayar'] ?? '');

            if ($id_pembayaran === '' || $id_pesanan === '' || $tanggal_bayar === '' || $metode_bayar === '' || $jumlah_bayar === '') {

                $message = "Semua field wajib diisi!";

            } elseif (
                mb_strlen($id_pembayaran) > 5 ||
                mb_strlen($id_pesanan) > 5 ||
                mb_strlen($metode_bayar) > 20
            ) {

                $message = "Panjang data melebihi batas kolom!";

            } elseif (!is_numeric($jumlah_bayar) || (float)$jumlah_bayar <= 0) {

                $message = "Jumlah bayar harus berupa angka lebih dari 0!";

            } else {

                $jumlah_decimal = (float)$jumlah_bayar;

                $stmt = $koneksi->prepare(
                    "UPDATE tbl_pembayaran_1011
                    SET id_pesanan = ?, tanggal_bayar = ?, metode_bayar = ?, jumlah_bayar = ?
                    WHERE id_pembayaran = ?"
                );

                $stmt->bind_param(
                    "sssds",
                    $id_pesanan,
                    $tanggal_bayar,
                    $metode_bayar,
                    $jumlah_decimal,
                    $id_pembayaran
                );

                $stmt->execute();
                $stmt->close();

                header("Location: pembayaran.php?success=2");
                exit();
            }
        }

        // HAPUS DATA PEMBAYARAN
        if ($aksi === 'delete') {

            $id_pembayaran = trim($_POST['id_pembayaran'] ?? '');

            $stmt = $koneksi->prepare(
                "DELETE FROM tbl_pembayaran_1011
                WHERE id_pembayaran = ?"
            );

            $stmt->bind_param("s", $id_pembayaran);
            $stmt->execute();
            $stmt->close();

            header("Location: pembayaran.php?success=3");
            exit();
        }

    } catch (mysqli_sql_exception $e) {

        if ($e->getCode() == 1452) {

            $message = "ID Pesanan yang dipilih tidak valid!";

        } elseif ($e->getCode() == 1062) {

            $message = "ID Pembayaran sudah terdaftar!";

        } else {

            error_log($e->getMessage());
            $message = "Operasi database gagal. Periksa koneksi dan struktur tabel.";
        }
    }
}

// AMBIL DATA UNTUK EDIT
if (isset($_GET['edit'])) {

    $id_pembayaran = trim($_GET['edit']);

    $stmt = $koneksi->prepare(
        "SELECT id_pembayaran, id_pesanan, tanggal_bayar, metode_bayar, jumlah_bayar
        FROM tbl_pembayaran_1011
        WHERE id_pembayaran = ?"
    );

    $stmt->bind_param("s", $id_pembayaran);
    $stmt->execute();

    $result_edit = $stmt->get_result();
    $edit_pembayaran = $result_edit->fetch_assoc();

    $stmt->close();

    if (!$edit_pembayaran) {
        $message = "Data pembayaran tidak ditemukan!";
    }
}

// AMBIL DAFTAR PESANAN UNTUK DROPDOWN
$result_pesanan = $koneksi->query(
    "SELECT o.id_pesanan, p.nama_pelanggan, o.tanggal_pesanan
    FROM tbl_pesanan_1011 o
    LEFT JOIN tbl_pelanggan_1011 p ON o.id_pelanggan = p.id_pelanggan
    ORDER BY o.id_pesanan ASC"
);

// TAMPILKAN SELURUH DATA PEMBAYARAN + JOIN PESANAN & PELANGGAN
$result = $koneksi->query(
    "SELECT b.id_pembayaran, b.id_pesanan, p.nama_pelanggan, b.tanggal_bayar, b.metode_bayar, b.jumlah_bayar
    FROM tbl_pembayaran_1011 b
    LEFT JOIN tbl_pesanan_1011 o ON b.id_pesanan = o.id_pesanan
    LEFT JOIN tbl_pelanggan_1011 p ON o.id_pelanggan = p.id_pelanggan
    ORDER BY b.id_pembayaran ASC"
);

$pesan_sukses = [
    '1' => 'Data pembayaran berhasil ditambahkan!',
    '2' => 'Data pembayaran berhasil diperbarui!',
    '3' => 'Data pembayaran berhasil dihapus!'
];

$success = $_GET['success'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pembayaran - BORDIR KREATIF</title>

    <link rel="stylesheet" href="style.css?v=5">

    <style>
        header {
            position: sticky !important;
            position: -webkit-sticky !important;
            top: 0 !important;
            z-index: 99999 !important;
            width: 100%;
            isolation: isolate;
        }

        .page-layout {
            display: grid;
            grid-template-columns: 240px minmax(0, 1fr);
            align-items: stretch;
            width: 100%;
            min-height: calc(100vh - 150px);
            position: relative;
        }

        .page-layout .sidebar {
            position: sticky !important;
            top: 150px !important;
            align-self: start;
            width: 240px;
            height: calc(100vh - 150px);
            overflow-y: auto;
            z-index: 100;
            margin: 0;
        }

        .page-layout .container {
            width: auto;
            min-width: 0;
            margin: 28px;
            padding: 28px;
            align-self: start;
        }

        .page-layout .container > table {
            width: 100%;
        }

        footer {
            position: relative;
            z-index: 1;
            clear: both;
        }

        @media screen and (max-width: 900px) {
            .page-layout {
                display: block;
            }

            .page-layout .sidebar {
                position: relative !important;
                top: auto !important;
                width: 100%;
                height: auto;
                overflow: visible;
            }

            .page-layout .container {
                width: auto;
                margin: 16px;
            }
        }

        @media screen and (max-width: 600px) {
            header {
                padding: 12px 10px;
            }

            header h1 {
                font-size: 19px;
            }

            .page-layout .container {
                margin: 12px;
                padding: 15px;
            }

            .page-layout .container > table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <header>

        <h1>BORDIR KREATIF</h1>

        <nav>
            <ul>
                <li><a href="index.php#home">Home</a></li>
                <li><a href="pelanggan.php">Data Pelanggan</a></li>
                <li><a href="kategori.php">Data Kategori</a></li>
                <li><a href="layanan.php">Data Layanan</a></li>
                <li><a href="pesanan.php">Data Pesanan</a></li>
                <li><a href="detailpesanan.php">Data Detail Pesanan</a></li>
                <li><a href="pembayaran.php">Data Pembayaran</a></li>
            </ul>
        </nav>

    </header>

    <!-- LAYOUT UTAMA -->
    <div class="page-layout">

        <!-- SIDEBAR -->
        <div class="sidebar">

            <h2>🧵 BORDIR KREATIF</h2>

            <a href="index.php">🏠 Dashboard</a>
            <a href="pelanggan.php">👤 Data Pelanggan</a>
            <a href="kategori.php">📂 Data Kategori</a>
            <a href="layanan.php">🧵 Data Layanan</a>
            <a href="pesanan.php">📋 Data Pesanan</a>
            <a href="detailpesanan.php">📑 Detail Pesanan</a>
            <a href="pembayaran.php" class="active">💳 Data Pembayaran</a>

        </div>

        <!-- KONTEN DATA PEMBAYARAN -->
        <div class="container">

            <h2>💳 Data Pembayaran</h2>

            <?php if ($message !== ''): ?>
                <div class="alert error">
                    <?= aman($message); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($pesan_sukses[$success])): ?>
                <div class="alert success">
                    <?= aman($pesan_sukses[$success]); ?>
                </div>
            <?php endif; ?>

            <!-- FORM TAMBAH DAN EDIT -->
            <form method="POST" action="pembayaran.php">

                <h3>
                    <?= $edit_pembayaran ? "✏️ Edit Data Pembayaran" : "➕ Tambah Data Pembayaran"; ?>
                </h3>

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= aman($_SESSION['csrf_token']); ?>"
                >

                <input
                    type="hidden"
                    name="aksi"
                    value="<?= $edit_pembayaran ? 'update' : 'create'; ?>"
                >

                <label>ID Pembayaran:</label>

                <input
                    type="text"
                    name="id_pembayaran"
                    maxlength="5"
                    placeholder="Contoh: B004"
                    value="<?= aman($edit_pembayaran['id_pembayaran'] ?? ''); ?>"
                    <?= $edit_pembayaran ? 'readonly' : ''; ?>
                    required
                >

                <label>Pesanan:</label>

                <select name="id_pesanan" required>
                    <option value="">-- Pilih Pesanan --</option>
                    <?php if ($result_pesanan && $result_pesanan->num_rows > 0): ?>
                        <?php while ($psn = $result_pesanan->fetch_assoc()): ?>
                            <option
                                value="<?= aman($psn['id_pesanan']); ?>"
                                <?= (isset($edit_pembayaran['id_pesanan']) && $edit_pembayaran['id_pesanan'] === $psn['id_pesanan']) ? 'selected' : ''; ?>
                            >
                                <?= aman($psn['id_pesanan'] . ' - ' . ($psn['nama_pelanggan'] ?? '-') . ' (' . $psn['tanggal_pesanan'] . ')'); ?>
                            </option>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </select>

                <label>Tanggal Bayar:</label>

                <input
                    type="date"
                    name="tanggal_bayar"
                    value="<?= aman($edit_pembayaran['tanggal_bayar'] ?? ''); ?>"
                    required
                >

                <label>Metode Bayar:</label>

                <select name="metode_bayar" required>
                    <option value="">-- Pilih Metode Bayar --</option>
                    <?php
                    $metode_list = ['Tunai', 'Transfer', 'QRIS'];
                    $metode_terpilih = $edit_pembayaran['metode_bayar'] ?? '';
                    foreach ($metode_list as $m):
                    ?>
                        <option value="<?= aman($m); ?>" <?= ($metode_terpilih === $m) ? 'selected' : ''; ?>>
                            <?= aman($m); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>Jumlah Bayar (Rp):</label>

                <input
                    type="number"
                    name="jumlah_bayar"
                    step="0.01"
                    min="0.01"
                    placeholder="Contoh: 50000"
                    value="<?= isset($edit_pembayaran['jumlah_bayar']) ? aman((float)$edit_pembayaran['jumlah_bayar']) : ''; ?>"
                    required
                >

                <button type="submit">
                    <?= $edit_pembayaran ? "💾 Update" : "✅ Tambah"; ?>
                </button>

                <?php if ($edit_pembayaran): ?>
                    <a href="pembayaran.php" class="btn-cancel">
                        Batal
                    </a>
                <?php endif; ?>

            </form>

            <!-- TABEL DATA PEMBAYARAN -->
            <h3>📋 Daftar Pembayaran</h3>

            <table>

                <thead>
                    <tr>
                        <th>ID Pembayaran</th>
                        <th>ID Pesanan</th>
                        <th>Tanggal Bayar</th>
                        <th>Metode Bayar</th>
                        <th>Jumlah Bayar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($result && $result->num_rows > 0): ?>

                        <?php while ($row = $result->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <?= aman($row['id_pembayaran']); ?>
                                </td>

                                <td>
                                    <?= aman($row['id_pesanan'] . ' (' . ($row['nama_pelanggan'] ?? '-') . ')'); ?>
                                </td>

                                <td>
                                    <?= aman($row['tanggal_bayar']); ?>
                                </td>

                                <td>
                                    <?= aman($row['metode_bayar']); ?>
                                </td>

                                <td>
                                    Rp <?= number_format((float)$row['jumlah_bayar'], 0, ',', '.'); ?>
                                </td>

                                <td>

                                    <a
                                        href="pembayaran.php?edit=<?= urlencode($row['id_pembayaran']); ?>"
                                        class="btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="pembayaran.php"
                                        style="display:inline;"
                                        onsubmit="return confirm('Yakin ingin menghapus data pembayaran ini?');"
                                    >

                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= aman($_SESSION['csrf_token']); ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="aksi"
                                            value="delete"
                                        >

                                        <input
                                            type="hidden"
                                            name="id_pembayaran"
                                            value="<?= aman($row['id_pembayaran']); ?>"
                                        >

                                        <button type="submit" class="btn-delete">
                                            Hapus
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" style="text-align:center;">
                                Belum ada data pembayaran.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

            <a href="index.php" class="btn-back">
                ⬅️ Kembali ke Dashboard
            </a>

        </div>

    </div>

    <!-- FOOTER -->
    <footer>

        <p>&copy; 2026 BORDIR KREATIF. All rights reserved.</p>

        <p class="social-links">
            <a href="https://www.instagram.com/tmyysbkti?igsh=bTAzcXpyeWphdDcz&amp;utm_source=qr"
               target="_blank" rel="noopener">Instagram</a>

            <a href="https://www.tiktok.com/@coconatsz?_r=1&amp;_t=ZS-973aaA2fRfL"
               target="_blank" rel="noopener">Tiktok</a>

            <a href="https://youtube.com/@timmysubekti-h5c?si=enLf6RyeAuHFX7HO"
               target="_blank" rel="noopener">Youtube</a>
        </p>

        <p>
            Contact:
            <a href="mailto:2559201011@umko.ac.id">
                2559201011@umko.ac.id
            </a>
        </p>

    </footer>

</body>
</html>