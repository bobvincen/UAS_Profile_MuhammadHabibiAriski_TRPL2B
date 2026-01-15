<?php
session_start();
if (isset($_SESSION['nim'])) {
    header("Location: profil.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Profil Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <!-- Header -->
        <div class="mb-4">
            <a href="index.php" class="btn btn-outline-secondary btn-sm mb-3">
                ← Kembali
            </a>
            <h4 class="text-center">Registrasi Mahasiswa Baru</h4>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <!-- Card Registrasi -->
                <div class="card">
                    <div class="card-body p-4">
                        <!-- Pesan Error -->
                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo htmlspecialchars($_GET['error']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Form Registrasi -->
                        <form action="proses_register.php" method="POST" id="registerForm">
                            <!-- Baris 1: NIM & Nama -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">NIM *</label>
                                    <input type="text" 
                                           class="form-control" 
                                           name="nim" 
                                           placeholder="Contoh: 123456789"
                                           required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nama Lengkap *</label>
                                    <input type="text" 
                                           class="form-control" 
                                           name="nama" 
                                           placeholder="Masukkan nama lengkap"
                                           required>
                                </div>
                            </div>

                            <!-- Baris 2: No HP & Email -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">No. Handphone *</label>
                                    <input type="tel" 
                                           class="form-control" 
                                           name="no_hp" 
                                           placeholder="Contoh: 08123456789"
                                           required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email *</label>
                                    <input type="email" 
                                           class="form-control" 
                                           name="email" 
                                           placeholder="nama@example.com"
                                           required>
                                </div>
                            </div>

                            <!-- Baris 3: Password -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Password *</label>
                                    <input type="password" 
                                           class="form-control" 
                                           id="sandi" 
                                           name="sandi" 
                                           placeholder="Minimal 8 karakter"
                                           required 
                                           minlength="8">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Konfirmasi Password *</label>
                                    <input type="password" 
                                           class="form-control" 
                                           id="confirm_sandi" 
                                           placeholder="Ulangi password"
                                           required 
                                           minlength="8">
                                </div>
                            </div>

                            <!-- Baris 4: Tanggal Lahir & Prodi -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Lahir *</label>
                                    <input type="date" 
                                           class="form-control" 
                                           name="tgl_lahir" 
                                           required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Program Studi *</label>
                                    <select class="form-select" name="prodi" required>
                                        <option value="" selected disabled>Pilih Program Studi</option>
                                        <option value="Teknologi Rekayasa Perangkat Lunak">Teknologi Rekayasa Perangkat Lunak</option>
                                        <option value="Teknik Informatika">Teknik Informatika</option>
                                        <option value="Sistem Informasi">Sistem Informasi</option>
                                        <option value="Teknik Komputer">Teknik Komputer</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Alamat -->
                            <div class="mb-4">
                                <label class="form-label">Alamat</label>
                                <textarea class="form-control" 
                                          name="alamat" 
                                          rows="3" 
                                          placeholder="Masukkan alamat lengkap"></textarea>
                            </div>

                            <!-- Tombol -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    Daftar Akun
                                </button>
                                <a href="index.php" class="btn btn-outline-secondary">
                                    Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Link Login -->
                <div class="text-center mt-3">
                    <p class="text-muted">
                        Sudah punya akun? <a href="index.php">Login di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('sandi').value;
            const confirmPassword = document.getElementById('confirm_sandi').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Password dan Konfirmasi Password tidak sama!');
                return false;
            }
            return true;
        });
    </script>
</body>
</html>