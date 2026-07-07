<?php
include_once '../includes/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../public/login.php');
    exit();
}

$message = '';

// Handle booking status update
if (isset($_GET['action']) && isset($_GET['id'])) {
    $booking_id = $_GET['id'];
    $action = $_GET['action'];
    $new_status = '';

    if ($action == 'approve') {
        $new_status = 'approved';
    } elseif ($action == 'reject') {
        $new_status = 'rejected';
    }

    if (!empty($new_status)) {
        $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $booking_id);
        if ($stmt->execute()) {
            $message = '<p class="success">Status booking berhasil diperbarui menjadi ' . $new_status . '.</p>';
        } else {
            $message = '<p class="error">Gagal memperbarui status booking.</p>';
        }
        $stmt->close();
    }
}

// Fetch all bookings
$bookings = [];
$result = $conn->query("SELECT b.id, u.username, s.name as service_name, b.booking_date, b.status, b.created_at 
                        FROM bookings b 
                        JOIN users u ON b.user_id = u.id 
                        JOIN services s ON b.service_id = s.id 
                        ORDER BY b.created_at DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Booking - Admin DIGIFEB PRODUCTION</title>
    <link rel="stylesheet" href="../public/css/style.css">
    <style>
        body { background-color: #222; }
        .admin-header { background-color: #111; padding: 15px 20px; color: #f0f0f0; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #444; }
        .admin-header h1 { margin: 0; font-size: 28px; }
        .admin-nav ul { list-style: none; margin: 0; padding: 0; display: flex; gap: 20px; }
        .admin-nav a { color: #f0f0f0; text-decoration: none; padding: 8px 15px; border-radius: 5px; transition: background-color 0.3s ease; }
        .admin-nav a:hover { background-color: #333; }
        .admin-main { display: flex; max-width: 1400px; margin: 20px auto; gap: 20px; }
        .admin-sidebar { width: 200px; background-color: #2a2a2a; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.5); }
        .admin-sidebar ul { list-style: none; padding: 0; }
        .admin-sidebar ul li { margin-bottom: 10px; }
        .admin-sidebar ul li a { color: #f0f0f0; text-decoration: none; display: block; padding: 10px; border-radius: 4px; transition: background-color 0.3s ease; }
        .admin-sidebar ul li a:hover, .admin-sidebar ul li a.active { background-color: #3a3a3a; }
        .admin-content { flex-grow: 1; background-color: #2a2a2a; padding: 20px; border-radius: 8px; box-shadow: 0 0 10px rgba(0, 0, 0, 0.5); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table th, table td { border: 1px solid #555; padding: 10px; text-align: left; }
        table th { background-color: #4a4a4a; color: #f0f0f0; }
        table td { background-color: #3a3a3a; color: #ccc; }
        table tr:nth-child(even) td { background-color: #303030; }
        .action-buttons a { display: inline-block; padding: 5px 10px; margin-right: 5px; border-radius: 4px; text-decoration: none; color: white; }
        .action-buttons .approve { background-color: #28a745; }
        .action-buttons .reject { background-color: #ffc107; color: #333; }
        .message { padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .message.success { background-color: #28a745; color: white; }
        .message.error { background-color: #dc3545; color: white; }
        .status-pending { color: orange; }
        .status-approved { color: green; }
        .status-rejected { color: red; }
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
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="users.php">Manajemen Pengguna</a></li>
                <li><a href="services.php">Manajemen Layanan</a></li>
                <li><a href="bookings.php" class="active">Manajemen Booking</a></li>
                <li><a href="portfolio.php">Manajemen Portofolio</a></li>
            </ul>
        </aside>

        <div class="admin-content">
            <h2>Manajemen Booking</h2>
            <?php if ($message): ?>
                <div class="message <?php echo (strpos($message, 'berhasil') !== false) ? 'success' : 'error'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pengguna</th>
                        <th>Layanan</th>
                        <th>Tanggal Booking</th>
                        <th>Status</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)): ?>
                        <tr><td colspan="7">Tidak ada booking.</td></tr>
                    <?php else: ?>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($booking['id']); ?></td>
                                <td><?php echo htmlspecialchars($booking['username']); ?></td>
                                <td><?php echo htmlspecialchars($booking['service_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['booking_date']); ?></td>
                                <td><span class="status-<?php echo htmlspecialchars($booking['status']); ?>"><?php echo ucfirst(htmlspecialchars($booking['status'])); ?></span></td>
                                <td><?php echo htmlspecialchars($booking['created_at']); ?></td>
                                <td class="action-buttons">
                                    <?php if ($booking['status'] == 'pending'): ?>
                                        <a href="bookings.php?action=approve&id=<?php echo $booking['id']; ?>" class="approve">Setujui</a>
                                        <a href="bookings.php?action=reject&id=<?php echo $booking['id']; ?>" class="reject">Tolak</a>
                                    <?php else: ?>
                                        <span style="color: #888;">Tidak ada aksi</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
