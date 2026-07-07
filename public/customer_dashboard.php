<?php
include_once '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user's profile
$stmt = $conn->prepare("SELECT * FROM customer_profiles WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch user's bookings
$bookings = [];
$stmt = $conn->prepare("SELECT b.id, s.name as service_name, b.booking_date, b.status 
                        FROM bookings b JOIN services s ON b.service_id = s.id 
                        WHERE b.user_id = ? ORDER BY b.created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}
$stmt->close();

?>

<div class="dashboard-container">
    <h2>Selamat Datang, <?php echo htmlspecialchars($profile['full_name']); ?>!</h2>

    <div class="dashboard-section">
        <h3>Profil Anda</h3>
        <div style="background: #3a3a3a; padding: 15px; border-radius: 8px;">
            <p><strong>Username:</strong> <?php echo htmlspecialchars($_SESSION['username']); ?></p>
            <p><strong>Nama Lengkap:</strong> <?php echo htmlspecialchars($profile['full_name']); ?></p>
            <p><strong>Kota / Daerah:</strong> <?php echo htmlspecialchars($profile['city']); ?></p>
            <p><strong>No. WhatsApp:</strong> <?php echo htmlspecialchars($profile['phone_number']); ?></p>
            <p><strong>Alamat:</strong> <?php echo nl2br(htmlspecialchars($profile['address'])); ?></p>
        </div>
    </div>

    <div class="dashboard-section">
        <h3>Riwayat Booking</h3>
        <?php if (empty($bookings)): ?>
            <p>Anda belum memiliki booking. <a href="index.php?page=video">Pesan layanan sekarang!</a></p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID Booking</th>
                        <th>Layanan</th>
                        <th>Tanggal Booking</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($booking['id']); ?></td>
                            <td><?php echo htmlspecialchars($booking['service_name']); ?></td>
                            <td><?php echo htmlspecialchars($booking['booking_date']); ?></td>
                            <td><span class="status-<?php echo htmlspecialchars($booking['status']); ?>"><?php echo ucfirst(htmlspecialchars($booking['status'])); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>
