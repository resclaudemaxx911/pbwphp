
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin Gunung Indonesia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">
            Admin Gunung Indonesia
        </span>

        <a href="logout.php" class="btn btn-danger">
            Logout
        </a>
    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow border-0">
        <div class="card-body">

            <h3>Dashboard Admin</h3>

            <p>
                Selamat datang,
                <?php echo htmlspecialchars($_SESSION['username']); ?>!
            </p>

            <hr>

            <a href="dashboard.php" class="btn btn-primary">
                Dashboard
            </a>

            <a href="article.php" class="btn btn-success">
                Kelola Artikel
            </a>

            <a href="index.php" class="btn btn-secondary">
                Lihat Website
            </a>

        </div>
    </div>

</div>

</body>
</html>
