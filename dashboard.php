
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

$data = mysqli_query($conn, "SELECT * FROM article");
$total = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <h3>Dashboard Gunung Indonesia</h3>

    <div class="card shadow mt-4">
        <div class="card-body">
            <h5>Total Artikel</h5>
            <h1><?php echo $total; ?></h1>
        </div>
    </div>

    <a href="admin.php" class="btn btn-secondary mt-3">
        Kembali
    </a>

    <a href="article.php" class="btn btn-primary mt-3">
        Kelola Artikel
    </a>

</div>

</body>
</html>
