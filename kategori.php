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
$edit_kategori = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )) {
        die("Permintaan tidak valid.");
    }

    $aksi = $_POST['aksi'] ?? '';

    try {

        // TAMBAH DATA KATEGORI
        if ($aksi === 'create') {

            $id_kategori = trim($_POST['id_kategori'] ?? '');
            $nama_kategori = trim($_POST['nama_kategori'] ?? '');

            if ($id_kategori === '' || $nama_kategori === '') {

                $message = "Semua field wajib diisi!";

            } elseif (
                mb_strlen($id_kategori) > 5 ||
                mb_strlen($nama_kategori) > 50
            ) {

                $message = "Panjang data melebihi batas kolom!";

            } else {

                $cek = $koneksi->prepare(
                    "SELECT id_kategori FROM tbl_kategori_1011
                    WHERE id_kategori = ?"
                );

                $cek->bind_param("s", $id_kategori);
                $cek->execute();
                $cek->store_result();

                if ($cek->num_rows > 0) {

                    $message = "ID Kategori sudah terdaftar!";
                    $cek->close();

                } else {

                    $cek->close();

                    $stmt = $koneksi->prepare(
                        "INSERT INTO tbl_kategori_1011
                        (id_kategori, nama_kategori)
                        VALUES (?, ?)"
                    );

                    $stmt->bind_param(
                        "ss",
                        $id_kategori,
                        $nama_kategori
                    );

                    $stmt->execute();
                    $stmt->close();

                    header("Location: kategori.php?success=1");
                    exit();
                }
            }
        }

        // UPDATE DATA KATEGORI
        if ($aksi === 'update') {

            $id_kategori = trim($_POST['id_kategori'] ?? '');
            $nama_kategori = trim($_POST['nama_kategori'] ?? '');

            if ($id_kategori === '' || $nama_kategori === '') {

                $message = "Semua field wajib diisi!";

            } elseif (
                mb_strlen($id_kategori) > 5 ||
                mb_strlen($nama_kategori) > 50
            ) {

                $message = "Panjang data melebihi batas kolom!";

            } else {

                $stmt = $koneksi->prepare(
                    "UPDATE tbl_kategori_1011
                    SET nama_kategori = ?
                    WHERE id_kategori = ?"
                );

                $stmt->bind_param(
                    "ss",
                    $nama_kategori,
                    $id_kategori
                );

                $stmt->execute();
                $stmt->close();

                header("Location: kategori.php?success=2");
                exit();
            }
        }

        // HAPUS DATA KATEGORI
        if ($aksi === 'delete') {

            $id_kategori = trim($_POST['id_kategori'] ?? '');

            $stmt = $koneksi->prepare(
                "DELETE FROM tbl_kategori_1011
                WHERE id_kategori = ?"
            );

            $stmt->bind_param("s", $id_kategori);
            $stmt->execute();
            $stmt->close();

            header("Location: kategori.php?success=3");
            exit();
        }

    } catch (mysqli_sql_exception $e) {

        if ($e->getCode() == 1451) {

            $message = "Data tidak dapat dihapus karena digunakan pada tabel layanan.";

        } elseif ($e->getCode() == 1062) {

            $message = "ID Kategori sudah terdaftar!";

        } else {

            error_log($e->getMessage());
            $message = "Operasi database gagal. Periksa koneksi dan struktur tabel.";
        }
    }
}

// AMBIL DATA UNTUK EDIT
if (isset($_GET['edit'])) {

    $id_kategori = trim($_GET['edit']);

    $stmt = $koneksi->prepare(
        "SELECT id_kategori, nama_kategori
        FROM tbl_kategori_1011
        WHERE id_kategori = ?"
    );

    $stmt->bind_param("s", $id_kategori);
    $stmt->execute();

    $result_edit = $stmt->get_result();
    $edit_kategori = $result_edit->fetch_assoc();

    $stmt->close();

    if (!$edit_kategori) {
        $message = "Data kategori tidak ditemukan!";
    }
}

// TAMPILKAN SELURUH DATA
$result = $koneksi->query(
    "SELECT id_kategori, nama_kategori
    FROM tbl_kategori_1011
    ORDER BY id_kategori ASC"
);

$pesan_sukses = [
    '1' => 'Data kategori berhasil ditambahkan!',
    '2' => 'Data kategori berhasil diperbarui!',
    '3' => 'Data kategori berhasil dihapus!'
];

$success = $_GET['success'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Kategori - BORDIR KREATIF</title>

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
            <a href="kategori.php" class="active">📂 Data Kategori</a>
            <a href="layanan.php">🧵 Data Layanan</a>
            <a href="pesanan.php">📋 Data Pesanan</a>
            <a href="detailpesanan.php">📑 Detail Pesanan</a>
            <a href="pembayaran.php">💳 Data Pembayaran</a>

        </div>

        <!-- KONTEN DATA KATEGORI -->
        <div class="container">

            <h2>📂 Data Kategori</h2>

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
            <form method="POST" action="kategori.php">

                <h3>
                    <?= $edit_kategori ? "✏️ Edit Data Kategori" : "➕ Tambah Data Kategori"; ?>
                </h3>

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= aman($_SESSION['csrf_token']); ?>"
                >

                <input
                    type="hidden"
                    name="aksi"
                    value="<?= $edit_kategori ? 'update' : 'create'; ?>"
                >

                <label>ID Kategori:</label>

                <input
                    type="text"
                    name="id_kategori"
                    maxlength="5"
                    placeholder="Contoh: K004"
                    value="<?= aman($edit_kategori['id_kategori'] ?? ''); ?>"
                    <?= $edit_kategori ? 'readonly' : ''; ?>
                    required
                >

                <label>Nama Kategori:</label>

                <input
                    type="text"
                    name="nama_kategori"
                    maxlength="50"
                    placeholder="Masukkan Nama Kategori"
                    value="<?= aman($edit_kategori['nama_kategori'] ?? ''); ?>"
                    required
                >

                <button type="submit">
                    <?= $edit_kategori ? "💾 Update" : "✅ Tambah"; ?>
                </button>

                <?php if ($edit_kategori): ?>
                    <a href="kategori.php" class="btn-cancel">
                        Batal
                    </a>
                <?php endif; ?>

            </form>

            <!-- TABEL DATA KATEGORI -->
            <h3>📋 Daftar Kategori</h3>

            <table>

                <thead>
                    <tr>
                        <th>ID Kategori</th>
                        <th>Nama Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($result && $result->num_rows > 0): ?>

                        <?php while ($row = $result->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <?= aman($row['id_kategori']); ?>
                                </td>

                                <td>
                                    <?= aman($row['nama_kategori']); ?>
                                </td>

                                <td>

                                    <a
                                        href="kategori.php?edit=<?= urlencode($row['id_kategori']); ?>"
                                        class="btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="kategori.php"
                                        style="display:inline;"
                                        onsubmit="return confirm('Yakin ingin menghapus data kategori ini?');"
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
                                            name="id_kategori"
                                            value="<?= aman($row['id_kategori']); ?>"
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
                            <td colspan="3" style="text-align:center;">
                                Belum ada data kategori.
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