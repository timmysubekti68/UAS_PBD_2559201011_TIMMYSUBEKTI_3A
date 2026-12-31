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
$edit_detail = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals(
        $_SESSION['csrf_token'],
        $_POST['csrf_token'] ?? ''
    )) {
        die("Permintaan tidak valid.");
    }

    $aksi = $_POST['aksi'] ?? '';

    try {

        // TAMBAH DATA DETAIL PESANAN
        if ($aksi === 'create') {

            $id_detail = trim($_POST['id_detail'] ?? '');
            $id_pesanan = trim($_POST['id_pesanan'] ?? '');
            $id_layanan = trim($_POST['id_layanan'] ?? '');
            $keterangan_desain = trim($_POST['keterangan_desain'] ?? '');
            $jumlah = trim($_POST['jumlah'] ?? '');
            $tarif = trim($_POST['tarif'] ?? '');

            if ($id_detail === '' || $id_pesanan === '' || $id_layanan === '' || $keterangan_desain === '' || $jumlah === '' || $tarif === '') {

                $message = "Semua field wajib diisi!";

            } elseif (
                mb_strlen($id_detail) > 5 ||
                mb_strlen($id_pesanan) > 5 ||
                mb_strlen($id_layanan) > 5
            ) {

                $message = "Panjang data melebihi batas kolom!";

            } elseif (!ctype_digit($jumlah) || (int)$jumlah <= 0) {

                $message = "Jumlah harus berupa bilangan bulat lebih dari 0!";

            } elseif (!is_numeric($tarif) || (float)$tarif < 0) {

                $message = "Tarif harus berupa angka valid dan tidak boleh negatif!";

            } else {

                $cek = $koneksi->prepare(
                    "SELECT id_detail FROM tbl_detail_pesanan_1011
                    WHERE id_detail = ?"
                );

                $cek->bind_param("s", $id_detail);
                $cek->execute();
                $cek->store_result();

                if ($cek->num_rows > 0) {

                    $message = "ID Detail Pesanan sudah terdaftar!";
                    $cek->close();

                } else {

                    $cek->close();

                    $jumlah_int = (int)$jumlah;
                    $tarif_decimal = (float)$tarif;

                    $stmt = $koneksi->prepare(
                        "INSERT INTO tbl_detail_pesanan_1011
                        (id_detail, id_pesanan, id_layanan, keterangan_desain, jumlah, tarif)
                        VALUES (?, ?, ?, ?, ?, ?)"
                    );

                    $stmt->bind_param(
                        "ssssid",
                        $id_detail,
                        $id_pesanan,
                        $id_layanan,
                        $keterangan_desain,
                        $jumlah_int,
                        $tarif_decimal
                    );

                    $stmt->execute();
                    $stmt->close();

                    header("Location: detailpesanan.php?success=1");
                    exit();
                }
            }
        }

        // UPDATE DATA DETAIL PESANAN
        if ($aksi === 'update') {

            $id_detail = trim($_POST['id_detail'] ?? '');
            $id_pesanan = trim($_POST['id_pesanan'] ?? '');
            $id_layanan = trim($_POST['id_layanan'] ?? '');
            $keterangan_desain = trim($_POST['keterangan_desain'] ?? '');
            $jumlah = trim($_POST['jumlah'] ?? '');
            $tarif = trim($_POST['tarif'] ?? '');

            if ($id_detail === '' || $id_pesanan === '' || $id_layanan === '' || $keterangan_desain === '' || $jumlah === '' || $tarif === '') {

                $message = "Semua field wajib diisi!";

            } elseif (
                mb_strlen($id_detail) > 5 ||
                mb_strlen($id_pesanan) > 5 ||
                mb_strlen($id_layanan) > 5
            ) {

                $message = "Panjang data melebihi batas kolom!";

            } elseif (!ctype_digit($jumlah) || (int)$jumlah <= 0) {

                $message = "Jumlah harus berupa bilangan bulat lebih dari 0!";

            } elseif (!is_numeric($tarif) || (float)$tarif < 0) {

                $message = "Tarif harus berupa angka valid dan tidak boleh negatif!";

            } else {

                $jumlah_int = (int)$jumlah;
                $tarif_decimal = (float)$tarif;

                $stmt = $koneksi->prepare(
                    "UPDATE tbl_detail_pesanan_1011
                    SET id_pesanan = ?, id_layanan = ?, keterangan_desain = ?, jumlah = ?, tarif = ?
                    WHERE id_detail = ?"
                );

                $stmt->bind_param(
                    "sssids",
                    $id_pesanan,
                    $id_layanan,
                    $keterangan_desain,
                    $jumlah_int,
                    $tarif_decimal,
                    $id_detail
                );

                $stmt->execute();
                $stmt->close();

                header("Location: detailpesanan.php?success=2");
                exit();
            }
        }

        // HAPUS DATA DETAIL PESANAN
        if ($aksi === 'delete') {

            $id_detail = trim($_POST['id_detail'] ?? '');

            $stmt = $koneksi->prepare(
                "DELETE FROM tbl_detail_pesanan_1011
                WHERE id_detail = ?"
            );

            $stmt->bind_param("s", $id_detail);
            $stmt->execute();
            $stmt->close();

            header("Location: detailpesanan.php?success=3");
            exit();
        }

    } catch (mysqli_sql_exception $e) {

        if ($e->getCode() == 1452) {

            $message = "ID Pesanan atau ID Layanan yang dipilih tidak valid!";

        } elseif ($e->getCode() == 1062) {

            $message = "ID Detail Pesanan sudah terdaftar!";

        } else {

            error_log($e->getMessage());
            $message = "Operasi database gagal. Periksa koneksi dan struktur tabel.";
        }
    }
}

// AMBIL DATA UNTUK EDIT
if (isset($_GET['edit'])) {

    $id_detail = trim($_GET['edit']);

    $stmt = $koneksi->prepare(
        "SELECT id_detail, id_pesanan, id_layanan, keterangan_desain, jumlah, tarif
        FROM tbl_detail_pesanan_1011
        WHERE id_detail = ?"
    );

    $stmt->bind_param("s", $id_detail);
    $stmt->execute();

    $result_edit = $stmt->get_result();
    $edit_detail = $result_edit->fetch_assoc();

    $stmt->close();

    if (!$edit_detail) {
        $message = "Data detail pesanan tidak ditemukan!";
    }
}

// AMBIL DAFTAR PESANAN UNTUK DROPDOWN
$result_pesanan = $koneksi->query(
    "SELECT o.id_pesanan, p.nama_pelanggan, o.tanggal_pesanan
    FROM tbl_pesanan_1011 o
    LEFT JOIN tbl_pelanggan_1011 p ON o.id_pelanggan = p.id_pelanggan
    ORDER BY o.id_pesanan ASC"
);

// AMBIL DAFTAR LAYANAN UNTUK DROPDOWN
$result_layanan = $koneksi->query(
    "SELECT id_layanan, nama_layanan, tarif
    FROM tbl_layanan_1011
    ORDER BY id_layanan ASC"
);

// TAMPILKAN SELURUH DATA DETAIL PESANAN + JOIN PESANAN & LAYANAN
$result = $koneksi->query(
    "SELECT d.id_detail, d.id_pesanan, p.nama_pelanggan, d.id_layanan, l.nama_layanan,
            d.keterangan_desain, d.jumlah, d.tarif, (d.jumlah * d.tarif) AS subtotal
    FROM tbl_detail_pesanan_1011 d
    LEFT JOIN tbl_pesanan_1011 o ON d.id_pesanan = o.id_pesanan
    LEFT JOIN tbl_pelanggan_1011 p ON o.id_pelanggan = p.id_pelanggan
    LEFT JOIN tbl_layanan_1011 l ON d.id_layanan = l.id_layanan
    ORDER BY d.id_detail ASC"
);

$pesan_sukses = [
    '1' => 'Data detail pesanan berhasil ditambahkan!',
    '2' => 'Data detail pesanan berhasil diperbarui!',
    '3' => 'Data detail pesanan berhasil dihapus!'
];

$success = $_GET['success'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Detail Pesanan - BORDIR KREATIF</title>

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
            <a href="detailpesanan.php" class="active">📑 Detail Pesanan</a>
            <a href="pembayaran.php">💳 Data Pembayaran</a>

        </div>

        <!-- KONTEN DATA DETAIL PESANAN -->
        <div class="container">

            <h2>📑 Data Detail Pesanan</h2>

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
            <form method="POST" action="detailpesanan.php">

                <h3>
                    <?= $edit_detail ? "✏️ Edit Detail Pesanan" : "➕ Tambah Detail Pesanan"; ?>
                </h3>

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= aman($_SESSION['csrf_token']); ?>"
                >

                <input
                    type="hidden"
                    name="aksi"
                    value="<?= $edit_detail ? 'update' : 'create'; ?>"
                >

                <label>ID Detail:</label>

                <input
                    type="text"
                    name="id_detail"
                    maxlength="5"
                    placeholder="Contoh: D006"
                    value="<?= aman($edit_detail['id_detail'] ?? ''); ?>"
                    <?= $edit_detail ? 'readonly' : ''; ?>
                    required
                >

                <label>Pesanan:</label>

                <select name="id_pesanan" required>
                    <option value="">-- Pilih Pesanan --</option>
                    <?php if ($result_pesanan && $result_pesanan->num_rows > 0): ?>
                        <?php while ($psn = $result_pesanan->fetch_assoc()): ?>
                            <option
                                value="<?= aman($psn['id_pesanan']); ?>"
                                <?= (isset($edit_detail['id_pesanan']) && $edit_detail['id_pesanan'] === $psn['id_pesanan']) ? 'selected' : ''; ?>
                            >
                                <?= aman($psn['id_pesanan'] . ' - ' . ($psn['nama_pelanggan'] ?? '-') . ' (' . $psn['tanggal_pesanan'] . ')'); ?>
                            </option>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </select>

                <label>Layanan Bordir:</label>

                <select name="id_layanan" id="select_layanan" required>
                    <option value="" data-tarif="">-- Pilih Layanan --</option>
                    <?php if ($result_layanan && $result_layanan->num_rows > 0): ?>
                        <?php while ($lyn = $result_layanan->fetch_assoc()): ?>
                            <option
                                value="<?= aman($lyn['id_layanan']); ?>"
                                data-tarif="<?= aman((float)$lyn['tarif']); ?>"
                                <?= (isset($edit_detail['id_layanan']) && $edit_detail['id_layanan'] === $lyn['id_layanan']) ? 'selected' : ''; ?>
                            >
                                <?= aman($lyn['id_layanan'] . ' - ' . $lyn['nama_layanan'] . ' (Rp ' . number_format((float)$lyn['tarif'], 0, ',', '.') . ')'); ?>
                            </option>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </select>

                <label>Keterangan Desain:</label>

                <textarea
                    name="keterangan_desain"
                    rows="3"
                    placeholder="Contoh: Bordir nama Andi warna benang emas"
                    required
                ><?= aman($edit_detail['keterangan_desain'] ?? ''); ?></textarea>

                <label>Jumlah:</label>

                <input
                    type="number"
                    name="jumlah"
                    min="1"
                    step="1"
                    placeholder="Contoh: 2"
                    value="<?= aman($edit_detail['jumlah'] ?? ''); ?>"
                    required
                >

                <label>Tarif Satuan (Rp):</label>

                <input
                    type="number"
                    name="tarif"
                    id="input_tarif"
                    step="0.01"
                    min="0"
                    placeholder="Otomatis terisi saat memilih layanan"
                    value="<?= isset($edit_detail['tarif']) ? aman((float)$edit_detail['tarif']) : ''; ?>"
                    required
                >

                <button type="submit">
                    <?= $edit_detail ? "💾 Update" : "✅ Tambah"; ?>
                </button>

                <?php if ($edit_detail): ?>
                    <a href="detailpesanan.php" class="btn-cancel">
                        Batal
                    </a>
                <?php endif; ?>

            </form>

            <!-- TABEL DATA DETAIL PESANAN -->
            <h3>📋 Daftar Detail Pesanan</h3>

            <table>

                <thead>
                    <tr>
                        <th>ID Detail</th>
                        <th>ID Pesanan</th>
                        <th>Layanan</th>
                        <th>Keterangan Desain</th>
                        <th>Jumlah</th>
                        <th>Tarif</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if ($result && $result->num_rows > 0): ?>

                        <?php while ($row = $result->fetch_assoc()): ?>

                            <tr>

                                <td>
                                    <?= aman($row['id_detail']); ?>
                                </td>

                                <td>
                                    <?= aman($row['id_pesanan'] . ' (' . ($row['nama_pelanggan'] ?? '-') . ')'); ?>
                                </td>

                                <td>
                                    <?= aman($row['id_layanan'] . ' - ' . ($row['nama_layanan'] ?? '-')); ?>
                                </td>

                                <td>
                                    <?= aman($row['keterangan_desain']); ?>
                                </td>

                                <td>
                                    <?= aman($row['jumlah']); ?>
                                </td>

                                <td>
                                    Rp <?= number_format((float)$row['tarif'], 0, ',', '.'); ?>
                                </td>

                                <td>
                                    Rp <?= number_format((float)$row['subtotal'], 0, ',', '.'); ?>
                                </td>

                                <td>

                                    <a
                                        href="detailpesanan.php?edit=<?= urlencode($row['id_detail']); ?>"
                                        class="btn-edit"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="detailpesanan.php"
                                        style="display:inline;"
                                        onsubmit="return confirm('Yakin ingin menghapus data detail pesanan ini?');"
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
                                            name="id_detail"
                                            value="<?= aman($row['id_detail']); ?>"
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
                            <td colspan="8" style="text-align:center;">
                                Belum ada data detail pesanan.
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

    <script>
        // Otomatis isi tarif berdasarkan layanan yang dipilih
        document.getElementById('select_layanan').addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            const tarif = selectedOption.getAttribute('data-tarif');
            if (tarif !== null && tarif !== '') {
                document.getElementById('input_tarif').value = tarif;
            }
        });
    </script>

</body>
</html>