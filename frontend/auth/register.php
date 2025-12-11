<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../../config/connection.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = trim($_POST['nama_lengkap'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $password     = $_POST['password'] ?? '';
    $telp         = trim($_POST['telp'] ?? '');

    if ($nama_lengkap === '') $errors[] = "Nama lengkap wajib diisi.";
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid.";
    if (strlen($password) < 6) $errors[] = "Password minimal 6 karakter.";

    if (empty($errors)) {
        $stmt = $connect->prepare("SELECT id_user FROM tb_masyarakat WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "Email sudah terdaftar. Gunakan email lain atau login.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $ins = $connect->prepare("INSERT INTO tb_masyarakat (nama_lengkap, email, password, telp) VALUES (?, ?, ?, ?)");
            $ins->bind_param("ssss", $nama_lengkap, $email, $hashed, $telp);

            if ($ins->execute()) {
                $_SESSION['success'] = "Registrasi berhasil. Silakan login.";
                header("Location: login.php");
                exit;
            } else {
                if ($connect->errno === 1062) {
                    $errors[] = "Email sudah terdaftar (konflik).";
                } else {
                    $errors[] = "Terjadi kesalahan: " . $connect->error;
                }
            }
            $ins->close();
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Register | Lelang Online</title>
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

        .form-text {
            color: #aaa;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="card shadow-sm p-4">
                    <h3 class="card-title mb-4">📝 Register</h3>

                    <!-- pesan error -->
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $e): ?>
                                    <li><?php echo htmlspecialchars($e); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" novalidate>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control" required
                                value="<?php echo isset($nama_lengkap) ? htmlspecialchars($nama_lengkap) : ''; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required
                                value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
                        </div>

                        <div class="mb-3 position-relative">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <input id="password" type="password" name="password" class="form-control" required>
                                <span class="input-group-text pass-toggle" id="togglePass" title="Tampilkan/Sembunyikan">
                                    👁
                                </span>
                            </div>
                            <div class="form-text">Minimal 6 karakter.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. Telp (opsional)</label>
                            <input type="text" name="telp" class="form-control"
                                value="<?php echo isset($telp) ? htmlspecialchars($telp) : ''; ?>">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Daftar</button>
                    </form>

                    <p class="mt-3 text-center mb-0">Sudah punya akun? <a href="login.php">Login</a></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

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