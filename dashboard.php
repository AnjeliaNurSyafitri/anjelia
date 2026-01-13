<?php 
include 'header.php'; 
include '../koneksi.php'; 

$total_menu   = $koneksi->query("SELECT COUNT(*) as total FROM menu")->fetch_assoc()['total']; 
$total_ulasan = $koneksi->query("SELECT COUNT(*) as total FROM ulasan")->fetch_assoc()['total']; 
?>

<div class="container mt-5">
    <h1 class="dashboard-title">🌸 DASHBOARD ADMIN MOONLIGHT COFFEE 🌸</h1>
    <p class="text-center mb-5 text-secondary">Selamat datang, 
        <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>! 
        Semoga harimu menyenangkan ☕
    </p>

    <div class="row justify-content-center">
        <div class="col-md-4 mb-4">
            <div class="card text-white text-center p-4" style="background: linear-gradient(135deg, #ff66b2, #ff99cc);">
                <div class="card-body">
                    <i class="bi bi-cup-hot display-4 mb-3"></i>
                    <h5 class="card-title">Total Menu</h5>
                    <p class="card-text display-5 fw-bold"><?php echo $total_menu ?></p>
                    <a href="menu.php" class="btn btn-light btn-sm mt-2">Lihat Detail</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card text-white text-center p-4" style="background: linear-gradient(135deg, #ff85a2, #ff66b2);">
                <div class="card-body">
                    <i class="bi bi-chat-heart display-4 mb-3"></i>
                    <h5 class="card-title">Total Ulasan</h5>
                    <p class="card-text display-5 fw-bold"><?php echo $total_ulasan ?></p>
                    <a href="ulasan.php" class="btn btn-light btn-sm mt-2">Lihat Detail</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
