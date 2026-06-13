<?php
// 2572015 - Steven Theodore Alden
include 'koneksi.php';

$errorMsg   = "";
$successMsg = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnKirim'])) {
    $nama     = trim($_POST['nama']);
    $asal     = trim($_POST['asal']);
    $komentar = trim($_POST['komentar']);

    if (empty($nama) || empty($asal) || empty($komentar)) {
        $errorMsg = "Semua field harus diisi!";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO buku_tamu (nama, asal, komentar) VALUES (:nama, :asal, :komentar)");
            $stmt->execute([
                ':nama'     => $nama,
                ':asal'     => $asal,
                ':komentar' => $komentar
            ]);
            $successMsg = "Komentar berhasil disimpan!";
        } catch(PDOException $e) {
            $errorMsg = "Gagal menyimpan: " . $e->getMessage();
        }
    }
}

$queryKomentar = "SELECT * FROM buku_tamu ORDER BY waktu DESC";
$result        = mysqli_query($mysqli, $queryKomentar);


$stmtCount = $conn->prepare("SELECT * FROM buku_tamu");
$stmtCount->execute();
$totalKomentar = $stmtCount->rowCount();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <!-- 2572015 - Steven Theodore Alden -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BukuTamu – 2572015</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h4 class="card-title mb-4">Buku Tamu</h4>

                    <?php if ($errorMsg): ?>
                        <div class="alert alert-danger py-2"><?= htmlspecialchars($errorMsg) ?></div>
                    <?php endif; ?>
                    <?php if ($successMsg): ?>
                        <div class="alert alert-success py-2"><?= htmlspecialchars($successMsg) ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" placeholder="Nama lengkap kamu">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Asal Kota</label>
                            <input type="text" name="asal" class="form-control" placeholder="Contoh: Bandung">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Komentar</label>
                            <textarea name="komentar" class="form-control" rows="4" placeholder="Tulis komentar atau kesanmu..."></textarea>
                        </div>
                        <button type="submit" name="btnKirim" class="btn btn-primary">Kirim Komentar</button>
                    </form>
                </div>
            </div>

            <h5 class="fw-semibold mb-3">
                Komentar Tamu (<?= $totalKomentar ?> komentar)
            </h5>

            <?php if ($totalKomentar === 0): ?>
                <p class="text-muted">Belum ada komentar</p>
            <?php else: ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="card komentar-card mb-3">
                        <div class="card-body py-3 px-4">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <span class="fw-semibold"><?= htmlspecialchars($row['nama']) ?></span>
                                <small class="text-muted">
                                    <?= htmlspecialchars($row['asal']) ?> | <?= htmlspecialchars($row['waktu']) ?>
                                </small>
                            </div>
                            <p class="mb-0 fst-italic">"<?= htmlspecialchars($row['komentar']) ?>"</p>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>

            <hr class="mt-4">
            <small class="text-muted">2572015 - Steven Theodore Alden</small>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
