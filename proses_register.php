<?php
// proses_register.php
// Pastikan file connect.php ada dan mendefinisikan $conn (mysqli)
if (!file_exists('connect.php')) {
    die("File connect.php tidak ditemukan. Pastikan path include benar.");
}
include 'connect.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: register.html");
    exit();
}

// Nama tabel — GANTI sesuai nama tabel di database-mu
$tableName = 'users'; // <-- ganti 'users' menjadi nama tabel yang benar (misal: 'skul' jika tabelmu bernama skul)

$nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

// Validasi input
if ($nama === '' || $email === '' || $password === '' || $confirm_password === '') {
    echo "<script>alert('Semua field harus diisi!'); window.location.href='register.html';</script>";
    exit();
}

if ($password !== $confirm_password) {
    echo "<script>alert('Password dan konfirmasi password tidak sama!'); window.location.href='register.html';</script>";
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Format email tidak valid!'); window.location.href='register.html';</script>";
    exit();
}

// pastikan koneksi valid
if (!isset($conn) || !$conn) {
    die("Koneksi database belum dibuat. Periksa connect.php.");
}

// 1) Cek apakah email sudah ada (prepared statement)
$checkSql = "SELECT id FROM `$tableName` WHERE email = ? LIMIT 1";
if ($stmt = mysqli_prepare($conn, $checkSql)) {
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_store_result($stmt);
    $count = mysqli_stmt_num_rows($stmt);
    mysqli_stmt_close($stmt);

    if ($count > 0) {
        echo "<script>alert('Email sudah terdaftar! Silakan gunakan email lain.'); window.location.href='register.html';</script>";
        exit();
    }
} else {
    // Jika prepare gagal, tampilkan error untuk debug (jangan tampilkan di production)
    die("Query check gagal: " . mysqli_error($conn));
}

// 2) Hash password (gunakan password_hash)
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// 3) Insert data user baru (prepared statement)
$insertSql = "INSERT INTO `$tableName` (`nama`, `email`, `password`) VALUES (?, ?, ?)";
if ($stmt = mysqli_prepare($conn, $insertSql)) {
    mysqli_stmt_bind_param($stmt, 'sss', $nama, $email, $hashedPassword);
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location.href='login.html';</script>";
        exit();
    } else {
        // Insert gagal
        $err = mysqli_error($conn);
        mysqli_stmt_close($stmt);
        // Jangan tunjukkan query lengkap ke user di production — hanya untuk debugging sekarang
        echo "<script>alert('Terjadi kesalahan saat registrasi: " . addslashes($err) . "'); window.location.href='register.html';</script>";
        exit();
    }
} else {
    die("Query insert gagal: " . mysqli_error($conn));
}
?>
