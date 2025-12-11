<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../../config/connection.php';

// cek apakah ada parameter logout
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

$errors = [];

// pesan sukses dari register
$success = $_SESSION['success'] ?? null;
unset($_SESSION['success']);

// proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email tidak valid.";
    }
    if ($password === '') {
        $errors[] = "Password wajib diisi.";
    }

    if (empty($errors)) {
        $stmt = $connect->prepare("
            SELECT id_user, nama_lengkap, email, password 
            FROM tb_masyarakat 
            WHERE email = ? 
            LIMIT 1
        ");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id_user, $nama_lengkap, $db_email, $hashed);
            $stmt->fetch();

            if (password_verify($password, $hashed)) {
                $_SESSION['id_user'] = $id_user;
                $_SESSION['nama_lengkap'] = $nama_lengkap;
                $_SESSION['email'] = $db_email;

                header("Location: ../index.php");
                exit;
            } else {
                $errors[] = "Password salah.";
            }
        } else {
            $errors[] = "Email tidak ditemukan.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Login | Lelang Online</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #000000, #1a1a1a);
            color: #fff;
        }

        .card {
            border-radius: 15px;
            background: #111;
            color: #fff;
            box-shadow: 0px 8px 18px rgba(220, 53, 69, 0.3);
            transition: all 0.3s ease-in-out;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0px 10px 22px rgba(220, 53, 69, 0.5);
        }

        .card-title {
            color: #ff4d4d;
            font-weight: bold;
            text-align: center;
        }

        .btn-primary {
            background-color: #dc3545;
            border: none;
            font-weight: bold;
        }

        .btn-primary:hover {
            background-color: #b02a37;
        }

        a {
            color: #ff4d4d;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .input-group-text {
            background-color: #222;
            border: 1px solid #444;
            color: #ff4d4d;
        }

        .form-control {
            background: #222;
            border: 1px solid #444;
            color: #fff;
        }

        .form-control:focus {
            background: #222;
            border-color: #dc3545;
            box-shadow: 0 0 8px rgba(220, 53, 69, 0.6);
            color: #fff;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="card shadow-sm p-4">
                    <h3 class="card-title mb-4">🔑 Login</h3>

                    <!-- pesan sukses -->
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <?= htmlspecialchars($success) ?>
                        </div>
                    <?php endif; ?>

                    <!-- pesan error -->
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $e): ?>
                                    <li><?= htmlspecialchars($e) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <!-- form login -->
                    <form method="post" novalidate>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required
                                value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">
                        </div>

                        <div class="mb-3 position-relative">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <input id="password" type="password" name="password" class="form-control" required>
                                <span class="input-group-text pass-toggle" id="togglePass" title="Tampilkan/Sembunyikan">
                                    👁
                                </span>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>

                    <p class="mt-3 text-center mb-0">Belum punya akun? <a href="register.php">Register</a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Toggle password -->
    <script>
        document.getElementById('togglePass').addEventListener('click', function() {
            var pass = document.getElementById('password');
            if (pass.type === 'password') {
                pass.type = 'text';
            } else {
                pass.type = 'password';
            }
        });
    </script>
</body>

</html>