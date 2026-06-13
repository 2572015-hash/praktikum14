<?php
// 2572015 - Steven Theodore Alden
session_start();
include_once 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$errorRegister   = "";
$successRegister = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnRegister'])) {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($email) || empty($password)) {
        $errorRegister = "Semua field harus diisi.";
    } else {
        try {
            $cekEmail = $conn->prepare("SELECT id FROM users WHERE email = :email");
            $cekEmail->execute([':email' => $email]);
            if ($cekEmail->rowCount() > 0) {
                $errorRegister = "Email sudah terdaftar.";
            } else {
                $cekUser = $conn->prepare("SELECT id FROM users WHERE username = :username");
                $cekUser->execute([':username' => $username]);
                if ($cekUser->rowCount() > 0) {
                    $errorRegister = "Username sudah terdaftar.";
                } else {
                    $hashPassword = password_hash($password, PASSWORD_DEFAULT);
                    $insert = $conn->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
                    $insert->execute([
                        ':username' => $username,
                        ':email'    => $email,
                        ':password' => $hashPassword
                    ]);
                    $successRegister = "Registrasi berhasil! Silakan login.";
                }
            }
        } catch(PDOException $e) {
            $errorRegister = "Error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <!-- 2572015 - Steven Theodore Alden -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LoginRegister – 2572015</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-5 col-sm-8">

            <div class="card shadow">
                <div class="card-body p-4">
                    <h3 class="card-title text-center mb-4">Register</h3>

                    <?php if ($errorRegister): ?>
                        <div class="alert alert-danger py-2">
                            <?= htmlspecialchars($errorRegister) ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($successRegister): ?>
                        <div class="alert alert-success py-2">
                            <?= htmlspecialchars($successRegister) ?>
                        </div>
                    <?php endif; ?>

                    <form action="register.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input
                                type="text"
                                name="username"
                                class="form-control"
                                placeholder="Masukkan username"
                                value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>"
                            >
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Masukkan email"
                                value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
                            >
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan password"
                            >
                        </div>
                        <button type="submit" name="btnRegister" class="btn btn-primary w-100 mb-3">
                            Register
                        </button>
                    </form>

                    <p class="text-center mb-0">
                        Sudah punya akun? <a href="login.php">Login</a>
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
