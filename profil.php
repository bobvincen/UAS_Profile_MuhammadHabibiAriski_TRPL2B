<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['nim'])) {
    header("Location: index.php");
    exit();
}

$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM profil WHERE nim='{$_SESSION['nim']}'")
);

if (!$data) {
    session_destroy();
    header("Location: index.php?error=Data tidak ditemukan");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-light bg-light shadow-sm">
        <div class="container">
            <span class="navbar-brand">Profil Mahasiswa</span>
            <div class="d-flex">
                <span class="navbar-text me-3">
                    Halo, <?php echo htmlspecialchars($data['nama']); ?>
                </span>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">
                    Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Success Message -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($_GET['success']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Card Profil -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Informasi Profil</h5>
                    <a href="edit.php" class="btn btn-light btn-sm">
                        Edit Profil
                    </a>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Info Utama -->
                <div class="row mb-3">
                    <div class="col-md-4">
                        <p class="mb-1"><strong>NIM</strong></p>
                        <p><?php echo htmlspecialchars($data['nim']); ?></p>
                    </div>
                    <div class="col-md-8">
                        <p class="mb-1"><strong>Nama Lengkap</strong></p>
                        <p><?php echo htmlspecialchars($data['nama']); ?></p>
                    </div>
                </div>

                <!-- Kontak -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="mb-1"><strong>No. Handphone</strong></p>
                        <p><?php echo htmlspecialchars($data['no_hp']); ?></p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Email</strong></p>
                        <p><?php echo htmlspecialchars($data['email']); ?></p>
                    </div>
                </div>

                <!-- Info Lain -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Tanggal Lahir</strong></p>
                        <p>
                            <?php 
                                echo date('d-m-Y', strtotime($data['tgl_lahir']));
                                $age = date_diff(date_create($data['tgl_lahir']), date_create('today'))->y;
                                echo " ($age tahun)";
                            ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Program Studi</strong></p>
                        <p><?php echo htmlspecialchars($data['prodi']); ?></p>
                    </div>
                </div>

                <!-- Alamat -->
                <div class="mb-0">
                    <p class="mb-1"><strong>Alamat</strong></p>
                    <p class="mb-0"><?php echo nl2br(htmlspecialchars($data['alamat'])); ?></p>
                </div>
            </div>
            
            <div class="card-footer">
                <div class="d-flex justify-content-between">
                    <a href="edit.php" class="btn btn-warning">
                        Edit Profil
                    </a>
                    <a href="logout.php" class="btn btn-secondary">
                        Logout
                    </a>
                </div>
            </div>
        </div>

        <!-- Info Tambahan -->
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0">Informasi Akun</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-1"><small class="text-muted">Status Akun</small></p>
                        <p class="mb-0"><span class="badge bg-success">Aktif</span></p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><small class="text-muted">Terdaftar Sejak</small></p>
                        <p class="mb-0"><?php echo date('d-m-Y'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-5 py-3 border-top">
        <div class="container">
            <p class="text-center text-muted mb-0">
                &copy; 2024 Sistem Profil Mahasiswa
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>