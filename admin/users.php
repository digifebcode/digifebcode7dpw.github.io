<?php
include_once '../includes/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../public/login.php');
    exit();
}

// Fetch all users with their profiles (if any)
$users = [];
$query = "SELECT u.id, u.username, u.role, u.created_at, cp.full_name, cp.city, cp.phone_number 
          FROM users u 
          LEFT JOIN customer_profiles cp ON u.id = cp.user_id 
          ORDER BY u.role ASC, u.created_at DESC";
$result = $conn->query($query);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Pengguna - Admin</title>
    <link rel="stylesheet" href="../public/css/style.css">
    <style>
        body { background-color: #222; color: #f0f0f0; }
        .admin-content { max-width: 1200px; margin: 20px auto; padding: 20px; background: #2a2a2a; border-radius: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #444; padding: 12px; text-align: left; }
        th { background: #333; }
        .role-admin { color: #ff6b6b; font-weight: bold; }
        .role-customer { color: #007bff; }
    </style>
</head>
<body>
    <div class="admin-content">
        <h2>Daftar Pengguna & Profil</h2>
        <p><a href="dashboard.php" style="color: #007bff;"> Kembali ke Dashboard</a></p>
        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Nama Lengkap</th>
                    <th>Kota / Daerah</th>
                    <th>WhatsApp</th>
                    <th>Terdaftar Pada</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['username']); ?></td>
                    <td><span class="role-<?php echo $user['role']; ?>"><?php echo ucfirst($user['role']); ?></span></td>
                    <td><?php echo htmlspecialchars($user['full_name'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($user['city'] ?? '-'); ?></td>
                    <td><?php echo htmlspecialchars($user['phone_number'] ?? '-'); ?></td>
                    <td><?php echo $user['created_at']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
