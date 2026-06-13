<?php
// 2572015 - Steven Theodore Alden
session_start();
include_once 'koneksi.php';

// Jika sudah login, langsung ke dashboard
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$errorLogin = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnLogin'])) {
    $loginInput = trim($_POST['login_input']);
    $password   = trim($_POST['password']);

    if (empty($loginInput) || empty($password)) {
        $errorLogin = "Email/Username dan Password harus diisi.";
    } else {
        try {
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = :input OR username = :input");
            $stmt->execute([':input' => $loginInput]);

            if ($stmt->rowCount() === 0) {
                $errorLogin = "Username/email tidak ditemukan.";
            } else {
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                if (password_verify($password, $user['password'])) {
                    $_SESSION['user_id']  = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    header("Location: dashboard.php");
                    exit;
                } else {
                    $errorLogin = "Password salah!";
                }
            }
        } catch(PDOException $e) {
            $errorLogin = "Error: " . $e->getMessage();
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
                    <h3 class="card-title text-center mb-4">Login</h3>

                    <?php if ($errorLogin): ?>
                        <div class="alert alert-danger py-2">
                            <?= htmlspecialchars($errorLogin) ?>
                        </div>
                    <?php endif; ?>

                    <form action="login.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Email / Username</label>
                            <input
                                type="text"
                                name="login_input"
                                class="form-control"
                                placeholder="Masukkan email atau username"
                                value="<?= isset($_POST['login_input']) ? htmlspecialchars($_POST['login_input']) : '' ?>"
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
                        <button type="submit" name="btnLogin" class="btn btn-success w-100 mb-3">
                            Login
                        </button>
                    </form>

                    <p class="text-center mb-0">
                        Belum punya akun? <a href="register.php">Register</a>
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
