<?php
// 2572015 - Steven Theodore Alden
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <!-- 2572015 - Steven Theodore Alden -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – 2572015</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-5 col-sm-8">

            <div class="card shadow">
                <div class="card-body p-4">
                    <p class="fs-5 mb-4">
                        Selamat datang, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
                    </p>
                    <a href="dashboard.php?logout=1" class="btn btn-danger">Logout</a>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
