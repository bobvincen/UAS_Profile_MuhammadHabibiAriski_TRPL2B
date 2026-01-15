<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $sandi = $_POST['sandi'];
    $tgl_lahir = mysqli_real_escape_string($conn, $_POST['tgl_lahir']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $prodi = mysqli_real_escape_string($conn, $_POST['prodi']);
    
    // Cek apakah NIM sudah terdaftar
    $check_query = "SELECT * FROM profil WHERE nim = '$nim'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        header("Location: register.php?error=NIM sudah terdaftar");
        exit();
    }
    
    // Cek apakah email sudah terdaftar
    $check_email = "SELECT * FROM profil WHERE email = '$email'";
    $check_result_email = mysqli_query($conn, $check_email);
    
    if (mysqli_num_rows($check_result_email) > 0) {
        header("Location: register.php?error=Email sudah terdaftar");
        exit();
    }
    
    // Insert data baru
    $insert_query = "INSERT INTO profil (nim, nama, no_hp, email, sandi, tgl_lahir, alamat, prodi) 
                     VALUES ('$nim', '$nama', '$no_hp', '$email', '$sandi', '$tgl_lahir', '$alamat', '$prodi')";
    
    if (mysqli_query($conn, $insert_query)) {
        header("Location: index.php?success=Registrasi berhasil! Silakan login.");
        exit();
    } else {
        header("Location: register.php?error=Terjadi kesalahan saat registrasi");
        exit();
    }
} else {
    header("Location: register.php");
    exit();
}
?>