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
$edit_pesanan = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )) {
        die("Permintaan tidak valid.");
    }

    $aksi = $_POST['aksi'] ?? '';

    try {

        // TAMBAH DATA PESANAN
        if ($aksi === 'create') {

            $id_pesanan = trim($_POST['id_pesanan'] ?? '');
            $id_pelanggan = trim($_POST['id_pelanggan'] ?? '');
            $tanggal_pesanan = trim($_POST['tanggal_pesanan'] ?? '');
            $tanggal_selesai = trim($_POST['tanggal_selesai'] ?? '');

            if ($id_pesanan === '' || $id_pelanggan === '' || $tanggal_pesanan === '' || $tanggal_selesai === '') {

                $message = "Semua field wajib diisi!";

            } elseif (
                mb_strlen($id_pesanan) > 5 ||
                mb_strlen($id_pelanggan) > 5
            ) {

                $message = "Panjang data melebihi batas kolom!";

            } elseif ($tanggal_selesai < $tanggal_pesanan) {

                $message = "Tanggal selesai tidak boleh lebih awal dari tanggal pesanan!";

            } else {

                $cek = $koneksi->prepare(
                    "SELECT id_pesanan FROM tbl_pesanan_1011
                    WHERE id_pesanan = ?"
                );

                $cek->bind_param("s", $id_pesanan);
                $cek->execute();
                $cek->store_result();

                if ($cek->num_rows > 0) {

                    $message = "ID Pesanan sudah terdaftar!";
                    $cek->close();

                } else {

                    $cek->close();

                    $stmt = $koneksi->prepare(
                        "INSERT INTO tbl_pesanan_1011
                        (id_pesanan, id_pelanggan, tanggal_pesanan, tanggal_selesai)
                        VALUES (?, ?, ?, ?)"
                    );

                    $stmt->bind_param(
                        "ssss",
                        $id_pesanan,
                        $id_pelanggan,
                        $tanggal_pesanan,
                        $tanggal_selesai
                    );

                    $stmt->execute();
                    $stmt->close();

                    header("Location: pesanan.php?success=1");
                    exit();
                }
            }
        }

        // UPDATE DATA PESANAN
        if ($aksi === 'update') {

            $id_pesanan = trim($_POST['id_pesanan'] ?? '');
            $id_pelanggan = trim($_POST['id_pelanggan'] ?? '');
            $tanggal_pesanan = trim($_POST['tanggal_pesanan'] ?? '');
            $tanggal_selesai = trim($_POST['tanggal_selesai'] ?? '');

            if ($id_pesanan === '' || $id_pelanggan === '' || $tanggal_pesanan === '' || $tanggal_selesai === '') {

                $message = "Semua field wajib diisi!";

            } elseif (
                mb_strlen($id_pesanan) > 5 ||
                mb_strlen($id_pelanggan) > 5
            ) {

                $message = "Panjang data melebihi batas kolom!";

            } elseif ($tanggal_selesai < $tanggal_pesanan) {

                $message = "Tanggal selesai tidak boleh lebih awal dari tanggal pesanan!";

            } else {

                $stmt = $koneksi->prepare(
                    "UPDATE tbl_pesanan_1011
                    SET id_pelanggan = ?, tanggal_pesanan = ?, tanggal_selesai = ?
                    WHERE id_pesanan = ?"
                );

                $stmt->bind_param(
                    "ssss",
                    $id_pelanggan,
                    $tanggal_pesanan,
                    $tanggal_selesai,
                    $id_pesanan
                );

                $stmt->execute();
                $stmt->close();

                header("Location: pesanan.php?success=2");
                exit();
            }
        }

        // HAPUS DATA PESANAN
        if ($aksi === 'delete') {

            $id_pesanan = trim($_POST['id_pesanan'] ?? '');

            $stmt = $koneksi->prepare(
                "DELETE FROM tbl_pesanan_1011
                WHERE id_pesanan = ?"
            );

            $stmt->bind_param("s", $id_pesanan);
            $stmt->execute();
            $stmt->close();

            header("Location: pesanan.php?success=3");
            exit();
        }

    } catch (mysqli_sql_exception $e) {

        if ($e->getCode() == 1451) {

            $message = "Data tidak dapat dihapus karena masih memiliki data detail pesanan atau pembayaran.";

        } elseif ($e->getCode() == 1452) {

            $message = "Pelanggan yang dipilih tidak valid!";

        } elseif ($e->getCode() == 1062) {

            $message = "ID Pesanan sudah terdaftar!";

        } else {

            error_log($e->getMessage());
            $message = "Operasi database gagal. Periksa koneksi dan struktur tabel.";
        }
    }
}

// AMBIL DATA UNTUK EDIT
if (isset($_GET['edit'])) {

    $id_pesanan = trim($_GET['edit']);

    $stmt = $koneksi->prepare(
        "SELECT id_pesanan, id_pelanggan, tanggal_pesanan, tanggal_selesai
        FROM tbl_pesanan_1011
        WHERE id_pesanan = ?"
    );

    $stmt->bind_param("s", $id_pesanan);
    $stmt->execute();

    $result_edit = $stmt->get_result();
    $edit_pesanan = $result_edit->fetch_assoc();

    $stmt->close();

    if (!$edit_pesanan) {
        $message = "Data pesanan tidak ditemukan!";
    }
}

// AMBIL DAFTAR PELANGGAN UNTUK DROPDOWN
$result_pelanggan = $koneksi->query(
    "SELECT id_pelanggan, nama_pelanggan
    FROM tbl_pelanggan_1011
    ORDER BY id_pelanggan ASC"
);

// TAMPILKAN SELURUH DATA PESANAN + JOIN PELANGGAN
$result = $koneksi->query(
    "SELECT o.id_pesanan, o.id_pelanggan, p.nama_pelanggan, o.tanggal_pesanan, o.tanggal_selesai
    FROM tbl_pesanan_1011 o
    LEFT JOIN tbl_pelanggan_1011 p ON o.id_pelanggan = p.id_pelanggan
    ORDER BY o.id_pesanan ASC"
);

$pesan_sukses = [
    '1' => 'Data pesanan berhasil ditambahkan!',
    '2' => 'Data pesanan berhasil diperbarui!',
    '3' => 'Data pesanan berhasil dihapus!'
];

$success = $_GET['success'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pesanan - BORDIR KREATIF</title>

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
            <a href="pesanan.php" class="active">📋 Data Pesanan</a>
            <a href="detailpesanan.php">📑 Detail Pesanan</a>
            <a href="pembayaran.php">💳 Data Pembayaran</a>

        </div>

        <!-- KONTEN DATA PESANAN -->
        <div class="container">

            <h2>📋 Data Pesanan</h2>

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
            <form method="POST" action="pesanan.php">

                <h3>
                    <?= $edit_pesanan ? "✏️ Edit Data Pesanan" : "➕ Tambah Data Pesanan"; ?>
                </h3>

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= aman($_SESSION['csrf_token']); ?>"
                >

                <input
                    type="hidden"
                    name="aksi"
                    value="<?= $edit_pesanan ? 'update' : 'create'; ?>"
                >

                <label>ID Pesanan:</label>

                <input
                    type="text"
                    name="id_pesanan"
                    maxlength="5"
                    placeholder="Contoh: O004"
                    value="<?= aman($edit_pesanan['id_pesanan'] ?? ''); ?>"
                    <?= $edit_pesanan ? 'readonly' : ''; ?>
                    required
                >

                <label>Pelanggan:</label>

                <select name="id_pelanggan" required>
                    <option value="">-- Pilih Pelanggan --</option>
                    <?php if ($result_pelanggan && $result_pelanggan->num_rows > 0): ?>
                        <?php while ($plg = $result_pelanggan->fetch_assoc()): ?>
                            <option
                                value="<?= aman($plg['id_pelanggan']); ?>"
                                <?= (isset($edit_pesanan['id_pelanggan']) && $edit_pesanan['id_pelanggan'] === $plg['id_pelanggan']) ? 'selected' : ''; ?>
                            >
                                <?= aman($plg['id_pelanggan'] . ' - ' . $plg['nama_pelanggan']); ?>
                            </option>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </select>

                <label>Tanggal Pesanan:</label>

                <input
                    type="date"
                    name="tanggal_pesanan"
                    value="<?= aman($edit_pesanan['tanggal_pesanan'] ?? ''); ?>"
                    required
                >

                <label>Tanggal Selesai:</label>

                <input
                    type="date"
                    name="tanggal_selesai"
                    value="<?= aman($edit_pesanan['tanggal_selesai'] ?? ''); ?>"
                    required
                >

                <button type="submit">
                    <?= $edit_pesanan ? "💾 Update" : "✅ Tambah"; ?>
                </button>

                <?php if ($edit_pesanan): ?>
                    <a href="pesanan.php" class="btn-cancel">
                        Batal
                    </a>
                <?php endif; ?>

            </form>

            <!-- TABEL DATA PESANAN -->
            <h3>📋 Daftar Pesanan</h3>

            <table>

                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Pesanan</th>
                        <th>Tanggal Selesai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($result && $result->num_rows > 0): ?>

                        <?php while ($row = $result->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <?= aman($row['id_pesanan']); ?>
                                </td>

                                <td>
                                    <?= aman($row['id_pelanggan'] . ' - ' . ($row['nama_pelanggan'] ?? '-')); ?>
                                </td>

                                <td>
                                    <?= aman($row['tanggal_pesanan']); ?>
                                </td>

                                <td>
                                    <?= aman($row['tanggal_selesai']); ?>
                                </td>

                                <td>

                                    <a
                                        href="pesanan.php?edit=<?= urlencode($row['id_pesanan']); ?>"
                                        class="btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="pesanan.php"
                                        style="display:inline;"
                                        onsubmit="return confirm('Yakin ingin menghapus data pesanan ini?');"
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
                                            name="id_pesanan"
                                            value="<?= aman($row['id_pesanan']); ?>"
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
                            <td colspan="5" style="text-align:center;">
                                Belum ada data pesanan.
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