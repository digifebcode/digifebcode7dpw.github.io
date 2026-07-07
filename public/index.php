<?php
include_once '../includes/db.php';
session_start();

// Dasar routing
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Cek status login
$is_logged_in = isset($_SESSION['user_id']);
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : '';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DIGIFEB PRODUCTION</title>
    <link rel="stylesheet" href="css/style.css?v=<?php echo filemtime('css/style.css'); ?>">
</head>
<body>
    <header>
        <nav>
            <!-- Bagian Logo & Nama Brand -->
            <div class="logo" style="display: flex; align-items: center; gap: 15px;">
                <!-- Jalur gambar ini mengarah ke: public/images/logo.png -->
                <img src="images/logo.png?v=<?php echo filemtime('../public/images/logo.png'); ?>" alt="Logo" style="height: 45px; width: auto; border: 0;">
                <span style="font-weight: bold; letter-spacing: 1px; font-size: 22px;">DIGIFEB PRODUCTION</span>
            </div>

            <!-- Navigasi Menu -->
            <ul class="nav-links">
                <li><a href="?page=video" class="<?php echo ($page == 'video') ? 'active' : ''; ?>">Video</a></li>
                <li><a href="?page=foto" class="<?php echo ($page == 'foto') ? 'active' : ''; ?>">Foto</a></li>
                <li><a href="?page=portofolio" class="<?php echo ($page == 'portofolio') ? 'active' : ''; ?>">Portofolio</a></li>
                
                <?php if ($is_logged_in): ?>
                    <?php if ($user_role == 'admin'): ?>
                        <li><a href="../admin/dashboard.php">Admin Panel</a></li>
                    <?php else: ?>
                        <li><a href="?page=dashboard">Akun Saya</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php" style="border-color: #ff6b6b; color: #ff6b6b;">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php" style="background: #007bff; color: #fff; border-color: #007bff;">Daftar</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <?php
        switch ($page) {
            case 'home':
                include 'home.php';
                break;
            case 'video':
                include 'services.php';
                break;
            case 'foto':
                include 'services.php';
                                break;
            case 'portofolio':
                include 'portfolio.php';
                break;
            case 'dashboard':
                if ($is_logged_in && $user_role == 'customer') {
                    include 'customer_dashboard.php';
                } else {
                    echo "<div class='error' style='padding:20px; text-align:center;'>Akses ditolak. Silakan login terlebih dahulu.</div>";
                }
                break;
            default:
                include 'home.php';
                break;
        }
        ?>
    </main>

    <footer style="margin-top: 50px; border-top: 1px solid #333; padding: 20px; text-align: center; color: #777;">
        <p>&copy; 2026 Digifeb Production. All Rights Reserved. Designed & Developed by Digifeb Production.</p>
    </footer>
</body>
</html>
