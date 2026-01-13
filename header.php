<?php
// admin/header.php
session_start();

// Cek Autentikasi untuk semua halaman admin (kecuali login)
$current_page = basename($_SERVER['PHP_SELF']);
if ($current_page != 'login.php' && ! isset($_SESSION['user_logged_in'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../styles/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .sidebar {
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            padding-top: 56px;
            /* Tinggi navbar */
        }

        .main-content {
            padding-top: 20px;
        }
        
        body {
            background: linear-gradient(135deg, #ffe6f2, #fff0f5, #ffeaf4);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            background-color: #ffb6c1 !important; /* Pink pastel */
        }

        .sidebar a {
            color: #fff;
            font-weight: 500;
            transition: color 0.2s;
        }

        .sidebar a:hover {
            color: #6a1b9a;
        }

        /* Navbar */
        .navbar {
            background-color: #ff66b2 !important;
        }

        /* Kartu dashboard */
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 8px 18px rgba(0,0,0,0.1);
            transition: transform 0.2s ease-in-out;
            }

        .card:hover {
            transform: translateY(-8px);
        }

        .card h5 {
            font-weight: 600;
        }

        /* Tombol */
        .btn-light {
            background-color: white;
            border-radius: 10px;
            transition: 0.2s;
        }

        .btn-light:hover {
            background-color: #ff99cc;
            color: white;
        }

        /* Header tulisan dashboard */
        .dashboard-title {
            margin-top: 80px; /* menurunkan posisi */
            font-size: 2rem;
            color: #ff3385;
            font-weight: 700;
            text-shadow: 1px 1px 2px #ffd6e8;
            text-align: center;
        }

        .navbar-brand img {
            border: 2px solid white;
            object-fit: cover;
            transition: transform 0.3s ease-in-out;
        }

        .navbar-brand img:hover {
            transform: rotate(-5deg) scale(1.1);
        }

        .logo-brand {
            margin-right: 15px; /* memberi jarak antara logo dan teks */
            border: 2px solid white;
            object-fit: cover;
            transition: transform 0.3s ease-in-out;
        }

        .logo-brand:hover {
            transform: rotate(-5deg) scale(1.1);
        }

        .brand-text {
            color: white;
            font-size: 1.3rem;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

</head>

<body>
    
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: #ff66b2;">
    <a class="navbar-brand d-flex align-items-center" href="dashboard.php" style="text-decoration: none;">
        <img src="../assets/logo.jpg" alt="Logo Moolight Coffee" width="40" height="40" 
             class="rounded-circle shadow-sm logo-brand">
        <span class="brand-text">Moonlight Coffee Admin</span>
    </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ml-auto">
                <?php if (isset($_SESSION['user_logged_in'])): ?>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <?php if (isset($_SESSION['user_logged_in'])): ?>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-none d-md-block bg-light sidebar">
                <div class="sidebar-sticky">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="menu.php">Kelola Menu</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="ulasan.php">Kelola Ulasan</a>
                        </li>
                    </ul>
                </div>
            </nav>

            <main role="main" class="col-md-9 ml-sm-auto col-lg-10 main-content">
                <?php endif; ?>
</body>
</html>