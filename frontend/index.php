<?php
session_start();
include '../config/connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($connect, $_POST['email']);
    $password = mysqli_real_escape_string($connect, $_POST['password']);

    $sql = "SELECT * FROM tb_user WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($connect, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['nama_lengkap'];
        header("Location: ../index.php"); // pindah ke index.php
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Beranda | Lelang Online</title>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Bootstrap icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="./template.user/css/styles.css" rel="stylesheet" />
</head>

<body>
    <!-- Navigation -->
    <?php include './partials/navbar.php'; ?>

    <!-- Header -->
    <?php include './partials/header.php'; ?>

    <!-- Section (produk) -->
    <?php
    include './pages/home.php';
    ?>

    <!-- Footer -->
    <?php include './partials/footer.php'; ?>

    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS-->
    <script src="./template.user/js/scripts.js"></script>
</body>

</html>