<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Profil Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <!-- Header -->
                <div class="text-center mb-4">
                    <h3 class="text-primary">Sistem Profil Mahasiswa</h3>
                    <p class="text-muted">Silakan login untuk mengakses profil</p>
                </div>

                <!-- Card Login -->
                <div class="card">
                    <div class="card-header bg-white text-center py-3">
                        <h5 class="mb-0">Login Akun</h5>
                    </div>
                    
                    <div class="card-body p-4">
                        <!-- Pesan Error/Success -->
                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo htmlspecialchars($_GET['error']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($_GET['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?php echo htmlspecialchars($_GET['success']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <!-- Form Login -->
                        <form action="proses_login.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">NIM</label>
                                <input type="text" 
                                       class="form-control" 
                                       name="nim" 
                                       placeholder="Masukkan NIM"
                                       required>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <input type="password" 
                                       class="form-control" 
                                       name="sandi" 
                                       placeholder="Masukkan password"
                                       required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100 mb-3">
                                Login
                            </button>
                            
                            <div class="text-center">
                                <p class="text-muted mb-0">Belum punya akun?</p>
                                <a href="register.php" class="text-decoration-none">Daftar di sini</a>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="text-center mt-3">
                    <p class="text-muted small">&copy; 2024 Sistem Profil Mahasiswa</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>