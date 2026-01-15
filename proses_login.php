<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    $sandi = $_POST['sandi'];
    
    $query = "SELECT * FROM profil WHERE nim = '$nim'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) == 1) {
        $data = mysqli_fetch_assoc($result);
        
        if ($sandi === $data['sandi']) {
            $_SESSION['nim'] = $data['nim'];
            $_SESSION['nama'] = $data['nama'];
            header("Location: profil.php");
            exit();
        } else {
            header("Location: index.php?error=Password salah");
            exit();
        }
    } else {
        header("Location: index.php?error=NIM tidak ditemukan");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>