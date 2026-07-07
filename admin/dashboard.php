<?php
include_once '../includes/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../public/login.php');
    exit();
}

// Fetch some dashboard stats
$total_users = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$total_services = $conn->query("SELECT COUNT(*) FROM services")->fetch_row()[0];
$total_bookings = $conn->query("SELECT COUNT(*) FROM bookings")->fetch_row()[0];
$pending_bookings = $conn->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetch_row()[0];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - DIGIFEB PRODUCTION</title>
    <link rel="stylesheet" href="../public/css/style.css"> <!-- Reusing public CSS for basic styling -->
    <style>
        /* Admin specific styles */
        body {
            background-color: #222;
        }
        .admin-header {
            background-color: #111;
            padding: 15px 20px;
            color: #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #444;
        }
        .admin-header h1 {
            margin: 0;
            font-size: 28px;
        }
        .admin-nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            gap: 20px;
        }
        .admin-nav a {
            color: #f0f0f0;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .admin-nav a:hover {
            background-color: #333;
        }
        .admin-main {
            display: flex;
            max-width: 1400px;
            margin: 20px auto;
            gap: 20px;
        }
        .admin-sidebar {
            width: 200px;
            background-color: #2a2a2a;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
        }
        .admin-sidebar ul {
            list-style: none;
            padding: 0;
        }
        .admin-sidebar ul li {
            margin-bottom: 10px;
        }
        .admin-sidebar ul li a {
            color: #f0f0f0;
            text-decoration: none;
            display: block;
            padding: 10px;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }
        .admin-sidebar ul li a:hover,
        .admin-sidebar ul li a.active {
            background-color: #3a3a3a;
        }
        .admin-content {
            flex-grow: 1;
            background-color: #2a2a2a;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background-color: #3a3a3a;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
        }
        .stat-card h3 {
            margin-top: 0;
            color: #ccc;
            font-size: 1.2em;
        }
        .stat-card p {
            font-size: 2.5em;
            font-weight: bold;
            color: #007bff;
            margin: 10px 0 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th,
        table td {
            border: 1px solid #555;
            padding: 10px;
            text-align: left;
        }
        table th {
            background-color: #4a4a4a;
            color: #f0f0f0;
        }
        table td {
            background-color: #3a3a3a;
            color: #ccc;
        }
        table tr:nth-child(even) td {
            background-color: #303030;
        }
        .action-buttons a {
            display: inline-block;
            padding: 5px 10px;
            margin-right: 5px;
            border-radius: 4px;
            text-decoration: none;
            color: white;
        }
        .action-buttons .edit { background-color: #007bff; }
        .action-buttons .delete { background-color: #dc3545; }
        .action-buttons .approve { background-color: #28a745; }
        .action-buttons .reject { background-color: #ffc107; color: #333; }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1>Admin Panel</h1>
        <nav class="admin-nav">
            <ul>
                <li><a href="../public/index.php">Lihat Situs</a></li>
                <li><a href="../public/logout.php">Logout</a></li>
            </ul>
        </nav>
    </div>

    <div class="admin-main">
        <aside class="admin-sidebar">
            <ul>
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="users.php">Manajemen Pengguna</a></li>
                <li><a href="services.php">Manajemen Layanan</a></li>
                <li><a href="bookings.php">Manajemen Booking</a></li>
                <li><a href="portfolio.php">Manajemen Portofolio</a></li>
            </ul>
        </aside>

        <div class="admin-content">
            <h2>Dashboard Overview</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Pengguna</h3>
                    <p><?php echo $total_users; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Layanan</h3>
                    <p><?php echo $total_services; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Total Booking</h3>
                    <p><?php echo $total_bookings; ?></p>
                </div>
                <div class="stat-card">
                    <h3>Booking Pending</h3>
                    <p><?php echo $pending_bookings; ?></p>
                </div>
            </div>

            <h3>Booking Terbaru</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pengguna</th>
                        <th>Layanan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $latest_bookings = [];
                    $result = $conn->query("SELECT b.id, u.username, s.name as service_name, b.booking_date, b.status 
                                            FROM bookings b 
                                            JOIN users u ON b.user_id = u.id 
                                            JOIN services s ON b.service_id = s.id 
                                            ORDER BY b.created_at DESC LIMIT 5");
                    if ($result) {
                        while ($row = $result->fetch_assoc()) {
                            $latest_bookings[] = $row;
                        }
                    }
                    foreach ($latest_bookings as $booking):
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($booking['id']); ?></td>
                            <td><?php echo htmlspecialchars($booking['username']); ?></td>
                            <td><?php echo htmlspecialchars($booking['service_name']); ?></td>
                            <td><?php echo htmlspecialchars($booking['booking_date']); ?></td>
                            <td><span class="status-<?php echo htmlspecialchars($booking['status']); ?>"><?php echo ucfirst(htmlspecialchars($booking['status'])); ?></span></td>
                            <td class="action-buttons">
                                <a href="bookings.php?action=view&id=<?php echo $booking['id']; ?>" class="edit">Lihat</a>
                                <?php if ($booking['status'] == 'pending'): ?>
                                    <a href="bookings.php?action=approve&id=<?php echo $booking['id']; ?>" class="approve">Setujui</a>
                                    <a href="bookings.php?action=reject&id=<?php echo $booking['id']; ?>" class="reject">Tolak</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
