
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['upload'])) {

    $nama = basename($_FILES['foto']['name']);
    $tmp = $_FILES['foto']['tmp_name'];

    $ekstensi = strtolower(pathinfo($nama, PATHINFO_EXTENSION));
    $format = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ekstensi, $format)) {
        die("Format foto tidak diizinkan!");
    }

    $namaBaru = uniqid() . "." . $ekstensi;

    if (move_uploaded_file($tmp, "img/" . $namaBaru)) {
        echo "Foto berhasil diupload! Nama file: " .
            htmlspecialchars($namaBaru);
    } else {
        echo "Upload foto gagal!";
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <h3>Upload Foto Artikel</h3>

    <input type="file" name="foto" accept="image/*" required>

    <button type="submit" name="upload">
        Upload Foto
    </button>
</form>
