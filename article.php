<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$pesan = "";

// CREATE DAN UPDATE
if (isset($_POST['simpan'])) {

    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $gambar = $_POST['gambar'];
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];

    if (!empty($_POST['id'])) {

        $id = (int) $_POST['id'];

        $stmt = mysqli_prepare($conn,
            "UPDATE article SET judul=?, isi=?, gambar=? WHERE id=?");

        mysqli_stmt_bind_param($stmt, "sssi",
            $judul, $isi, $gambar, $id);

        mysqli_stmt_execute($stmt);

        $pesan = "Artikel berhasil diperbarui!";

    } else {

        $stmt = mysqli_prepare($conn,
            "INSERT INTO article
            (judul, isi, gambar, tanggal, username)
            VALUES (?, ?, ?, ?, ?)");

        mysqli_stmt_bind_param($stmt, "sssss",
            $judul, $isi, $gambar, $tanggal, $username);

        mysqli_stmt_execute($stmt);

        $pesan = "Artikel berhasil ditambahkan!";
    }

    mysqli_stmt_close($stmt);
}

// DELETE
if (isset($_GET['hapus'])) {

    $id = (int) $_GET['hapus'];

    $stmt = mysqli_prepare($conn,
        "DELETE FROM article WHERE id=?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header("Location: article.php?status=hapus");
    exit;
}

// DATA EDIT
$edit = null;

if (isset($_GET['edit'])) {

    $id = (int) $_GET['edit'];

    $stmt = mysqli_prepare($conn,
        "SELECT * FROM article WHERE id=?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $resultEdit = mysqli_stmt_get_result($stmt);
    $edit = mysqli_fetch_assoc($resultEdit);

    mysqli_stmt_close($stmt);
}

// READ DATA
// TAMBAHAN PENCARIAN
$keyword = trim($_GET['cari'] ?? '');
$cari = "%" . $keyword . "%";

$stmt = mysqli_prepare($conn,
    "SELECT * FROM article
     WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ?
     ORDER BY id DESC");

mysqli_stmt_bind_param($stmt, "ssss", $cari, $cari, $cari, $cari);
mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);

// Menandai kata yang dicari
function highlight_keyword($value, $keyword) {
    $safe = htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    if ($keyword === "") {
        return $safe;
    }
    $safeKeyword = htmlspecialchars($keyword, ENT_QUOTES, "UTF-8");
    return str_ireplace(
        $safeKeyword,
        '<span class="bg-danger-subtle text-dark rounded px-1">' . $safeKeyword . '</span>',
        $safe
    );
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Kelola Artikel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- TAMBAHAN PENCARIAN: ikon dan jQuery -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body class="bg-light">

<div class="container mt-4">

    <h3>Kelola Artikel Gunung Indonesia</h3>

    <a href="admin.php" class="btn btn-secondary mb-3">
        Kembali ke Admin
    </a>

    <?php if ($pesan != "") { ?>
        <div class="alert alert-success">
            <?php echo htmlspecialchars($pesan); ?>
        </div>
    <?php } ?>

    <?php if (isset($_GET['status'])) { ?>
        <div class="alert alert-success">
            Artikel berhasil dihapus!
        </div>
    <?php } ?>

    <div class="card mb-4 shadow-sm">

        <div class="card-header bg-primary text-white">
            <?php echo $edit ? "Edit Artikel" : "Tambah Artikel"; ?>
        </div>

        <div class="card-body">

            <form method="POST">

                <input type="hidden" name="id"
                    value="<?php echo $edit['id'] ?? ''; ?>">

                <div class="mb-3">
                    <label>Judul Artikel</label>
                    <input type="text" name="judul"
                        class="form-control"
                        value="<?php echo htmlspecialchars($edit['judul'] ?? ''); ?>"
                        required>
                </div>

                <div class="mb-3">
                    <label>Isi Artikel</label>
                    <textarea name="isi" class="form-control"
                        rows="4" required><?php echo htmlspecialchars($edit['isi'] ?? ''); ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Nama Gambar</label>
                    <input type="text" name="gambar"
                        class="form-control"
                        placeholder="Contoh: prau.jpg"
                        value="<?php echo htmlspecialchars($edit['gambar'] ?? ''); ?>">
                </div>

                <button type="submit" name="simpan"
                    class="btn btn-success">
                    Simpan Artikel
                </button>

                <a href="article.php" class="btn btn-secondary">
                    Reset
                </a>

            </form>

        </div>
    </div>

    <div class="card shadow-sm">

        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <span>Daftar Artikel</span>

            <!-- TAMBAHAN PENCARIAN: hanya ikon, kotak ketik muncul saat ikon diklik -->
            <div class="d-flex align-items-center gap-2">
                <input type="text" id="search" class="form-control form-control-sm py-0 d-none"
                    placeholder="Cari artikel...">
                <button type="button" id="tombolCari" class="btn btn-link text-white p-0" title="Cari artikel">
                    <i class="bi bi-search"></i>
                </button>
            </div>
        </div>

        <div class="card-body table-responsive">

            <table class="table table-bordered table-striped">

                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Isi</th>
                        <th>Gambar</th>
                        <th>Tanggal</th>
                        <th>Username</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="result">

                <?php
                $no = 1;

                while ($row = mysqli_fetch_assoc($data)) {
                ?>

                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo highlight_keyword($row['judul'], $keyword); ?></td>
                        <td><?php echo highlight_keyword($row['isi'], $keyword); ?></td>
                        <td><?php echo htmlspecialchars($row['gambar']); ?></td>
                        <td><?php echo highlight_keyword($row['tanggal'], $keyword); ?></td>
                        <td><?php echo highlight_keyword($row['username'], $keyword); ?></td>

                        <td>
                            <a href="article.php?edit=<?php echo $row['id']; ?>"
                                class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a href="article.php?hapus=<?php echo $row['id']; ?>"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus artikel?')">
                                Hapus
                            </a>
                        </td>
                    </tr>

                <?php } ?>

                <?php if ($no == 1) { ?>
                    <tr><td colspan="7" class="text-center text-secondary">Artikel tidak ditemukan.</td></tr>
                <?php } ?>

                </tbody>

            </table>

        </div>
    </div>

</div>

<!-- TAMBAHAN PENCARIAN: script seperti pbw4 -->
<script>
function loadData(keyword = '') {
    // Ambil isi tabel dari article.php sendiri
    $("#result").load("article.php?cari=" + encodeURIComponent(keyword) + " #result > *",
        function(response, status, xhr) {
            if (status === "error") {
                $("#result").html('<tr><td colspan="7" class="text-center text-danger">Gagal memuat data artikel (kode ' + xhr.status + ').</td></tr>');
            }
        });
}

// Klik ikon untuk menampilkan atau menyembunyikan kotak ketik
$("#tombolCari").on("click", function() {
    $("#search").toggleClass("d-none");
    if ($("#search").hasClass("d-none")) {
        $("#search").val("");
        loadData();
    } else {
        $("#search").focus();
    }
});

$("#search").on("keyup", function() {
    let keyword = $(this).val().trim();
    loadData(keyword);
});
</script>

</body>
</html>