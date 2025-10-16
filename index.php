<?php
include 'connect.php';
session_start();

// Cek login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.html");
    exit();
}

// Ambil total siswa dari tabel users
$total_siswa_query = "SELECT COUNT(*) AS total FROM users";
$total_siswa_result = mysqli_query($conn, $total_siswa_query);
if (!$total_siswa_result) {
    die("Query gagal: " . mysqli_error($conn));
}
$total_siswa = mysqli_fetch_assoc($total_siswa_result)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f1f5f9;
            font-family: 'Poppins', sans-serif;
        }
        .navbar {
            background: linear-gradient(90deg, #0d6efd, #0a58ca);
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-3px);
        }
        .alert {
            border-radius: 1rem;
        }
        .footer {
            text-align: center;
            color: #888;
            padding: 15px 0;
            margin-top: 30px;
            font-size: 0.9rem;
        }
        .table th {
            background-color: #e9f1ff;
        }
        .bg-primary {
            background: linear-gradient(45deg, #007bff, #3399ff) !important;
        }
        .bg-success {
            background: linear-gradient(45deg, #28a745, #3ccf63) !important;
        }
        .bg-info {
            background: linear-gradient(45deg, #0dcaf0, #5de0f5) !important;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <i class="fas fa-school me-2"></i> Sistem Informasi Sekolah
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <ul class="navbar-nav me-auto">
    <li class="nav-item">
        <a class="nav-link active" href="#"><i class="fas fa-home me-1"></i>Beranda</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="pages/data_siswa.php"><i class="fas fa-users me-1"></i>Data Siswa</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="pages/kelas.php"><i class="fas fa-chalkboard me-1"></i>Kelas</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" href="pages/statistik.php"><i class="fas fa-chart-bar me-1"></i>Statistik</a>
    </li>
</ul>


                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-2"></i>
                            <?php echo htmlspecialchars($_SESSION['user_nama']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profil</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Pengaturan</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-4">
        <!-- Welcome -->
        <div class="alert alert-primary shadow-sm">
            <h4 class="alert-heading mb-1">
                <i class="fas fa-hand-peace me-2"></i>
                Selamat Datang, <?php echo htmlspecialchars($_SESSION['user_nama']); ?>!
            </h4>
            <p class="mb-0">Anda berhasil login ke <strong>Sistem Informasi Sekolah</strong>. Kelola data dan pantau informasi akademik di sini.</p>
        </div>

        <!-- Statistik -->
        <div class="row text-white">
            <div class="col-md-4 mb-4">
                <div class="card bg-primary">
                    <div class="card-body d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Total Siswa</h5>
                            <h2 class="fw-bold"><?php echo number_format($total_siswa); ?></h2>
                        </div>
                        <i class="fas fa-user-graduate fa-3x align-self-center opacity-75"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card bg-success">
                    <div class="card-body d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Siswa Aktif</h5>
                            <h2 class="fw-bold"><?php echo number_format($total_siswa); ?></h2>
                        </div>
                        <i class="fas fa-user-check fa-3x align-self-center opacity-75"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card bg-info">
                    <div class="card-body d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Kelas</h5>
                            <h2 class="fw-bold">11</h2>
                        </div>
                        <i class="fas fa-chalkboard-teacher fa-3x align-self-center opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Aktivitas -->
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-clock me-2"></i> Aktivitas Terbaru
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Waktu</th>
                                <th>Aktivitas</th>
                                <th>Pengguna</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><?php echo date('d/m/Y H:i'); ?></td>
                                <td>Login ke sistem</td>
                                <td><?php echo htmlspecialchars($_SESSION['user_nama']); ?></td>
                            </tr>
                            <tr>
                                <td><?php date_default_timezone_set('Asia/Jakarta'); echo date('d/m/Y H:i'); ?></td>
                                <td>Melihat data siswa</td>
                                <td><?php echo htmlspecialchars($_SESSION['user_nama']); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        &copy; <?php echo date('Y'); ?> Smk Hebat Smk Bisa!!
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
