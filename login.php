
<?php
session_start();

$username = "admin";
$password = "123456";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $userInput = trim($_POST['user'] ?? '');
    $passInput = trim($_POST['pass'] ?? '');

    if ($userInput == "") {
        $error = "Username tidak boleh kosong!";
    } elseif ($passInput == "") {
        $error = "Password tidak boleh kosong!";
    } elseif ($userInput == $username && $passInput == $password) {

        $_SESSION['username'] = $username;

        header("Location: admin.php");
        exit;

    } else {
        $error = "Username dan Password Salah!";
    }
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>LOGIN DULU BOSKUU!!</title>

    <link rel="icon" href="img/logo.png">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>

<body class="bg-danger-subtle">

<div class="container mt-5 pt-5">
    <div class="row">
        <div class="col-12 col-sm-8 col-md-6 m-auto">

            <div class="card border-0 shadow rounded-5">
                <div class="card-body">

                    <div class="text-center mb-3">
                        <i class="bi bi-person-circle h1 display-4"></i>
                        <p>My Daily Journal</p>
                        <hr>
                    </div>

                    <?php if ($error != "") { ?>
                        <div class="alert alert-danger text-center">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php } ?>

                    <form action="" method="post" id="loginform">

                        <input type="text"
                            name="user"
                            id="user"
                            class="form-control my-4 py-2 rounded-4"
                            placeholder="Username">

                        <input type="password"
                            name="pass"
                            id="pass"
                            class="form-control my-4 py-2 rounded-4"
                            placeholder="Password">

                        <div class="text-center my-3 d-grid">
                            <button type="submit"
                                class="btn btn-danger rounded-4">
                                Login
                            </button>
                        </div>

                    </form>

                    <div class="text-center">
                        <a href="index.php" class="text-decoration-none">
                            Kembali ke Home
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.getElementById("loginform").addEventListener("submit", function(event) {

    const user = document.getElementById("user").value.trim();
    const pass = document.getElementById("pass").value.trim();

    if (user === "") {
        alert("Username tidak boleh kosong!");
        event.preventDefault();
        return;
    }

    if (pass === "") {
        alert("Password tidak boleh kosong!");
        event.preventDefault();
        return;
    }

});
</script>

</body>
</html>
