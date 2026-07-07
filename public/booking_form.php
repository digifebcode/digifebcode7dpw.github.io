<?php
include_once '../includes/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$service_id = isset($_GET['service_id']) ? $_GET['service_id'] : 0;
$user_id = $_SESSION['user_id'];

// Fetch user's profile to get address & city
$stmt = $conn->prepare("SELECT full_name, city, address, phone_number FROM customer_profiles WHERE user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch service details
$stmt = $conn->prepare("SELECT name, price FROM services WHERE id = ?");
$stmt->bind_param("i", $service_id);
$stmt->execute();
$service = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$service) { die("Layanan tidak ditemukan."); }

$success = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking_date = $_POST['booking_date'];
    $stmt = $conn->prepare("INSERT INTO bookings (user_id, service_id, booking_date, status) VALUES (?, ?, ?, 'pending')");
    $stmt->bind_param("iis", $user_id, $service_id, $booking_date);
    
    if ($stmt->execute()) {
        $success = true;
        $booking_id = $stmt->insert_id;
        
        // WhatsApp Message with complete profile data
        $wa_number = "628123456789"; // Ganti dengan nomor WhatsApp admin
        $wa_text = "KONFIRMASI BOOKING\n\n" .
                   "ID Booking: " . $booking_id . "\n" .
                   "Layanan: " . $service['name'] . "\n" .
                   "Tanggal: " . $booking_date . "\n\n" .
                   "DATA CUSTOMER:\n" .
                   "Nama: " . $profile['full_name'] . "\n" .
                   "Kota: " . $profile['city'] . "\n" .
                   "Alamat: " . $profile['address'] . "\n" .
                   "WhatsApp: " . $profile['phone_number'];
        $wa_url = "https://wa.me/" . $wa_number . "?text=" . urlencode($wa_text);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Booking - <?php echo $service['name']; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .booking-box { max-width: 600px; margin: 40px auto; background: #2a2a2a; padding: 30px; border-radius: 12px; border: 1px solid #444; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 10px; border-bottom: 1px solid #333; padding-bottom: 8px; }
        .info-row span:first-child { color: #888; }
        .info-row span:last-child { color: #fff; font-weight: bold; }
        .btn-wa { display: block; text-align: center; background: #25D366; color: #fff; padding: 15px; border-radius: 8px; text-decoration: none; font-weight: bold; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="booking-box">
        <?php if ($success): ?>
            <h2 style="color: #6bff6b; text-align: center;">Booking Berhasil!</h2>
            <p style="text-align: center; color: #ccc;">Pesanan Anda telah tercatat di sistem kami. Silakan konfirmasi ke Admin via WhatsApp untuk proses selanjutnya.</p>
            <a href="<?php echo $wa_url; ?>" target="_blank" class="btn-wa">KONFIRMASI VIA WHATSAPP</a>
            <p style="text-align: center; margin-top: 20px;"><a href="index.php?page=dashboard" style="color: #007bff;">Ke Dashboard Saya</a></p>
        <?php else: ?>
            <h2>Konfirmasi Pesanan</h2>
            <div style="background: #1a1a1a; padding: 20px; border-radius: 8px; margin-bottom: 25px;">
                <div class="info-row"><span>Layanan:</span> <span><?php echo $service['name']; ?></span></div>
                <div class="info-row"><span>Harga:</span> <span>Rp <?php echo number_format($service['price'], 0, ',', '.'); ?></span></div>
                <div class="info-row"><span>Nama Pemesan:</span> <span><?php echo $profile['full_name']; ?></span></div>
                <div class="info-row"><span>Alamat Kirim:</span> <span><?php echo $profile['address'] . ", " . $profile['city']; ?></span></div>
            </div>

            <form action="" method="POST">
                <label style="display: block; margin-bottom: 10px; color: #aaa;">Pilih Tanggal Pelaksanaan:</label>
                <input type="date" name="booking_date" required min="<?php echo date('Y-m-d'); ?>" style="width: 100%; padding: 12px; background: #1a1a1a; border: 1px solid #444; color: #fff; border-radius: 6px; margin-bottom: 20px;">
                <button type="submit" style="width: 100%; padding: 15px; background: #007bff; color: #fff; border: none; border-radius: 8px; cursor: pointer; font-weight: bold;">BUAT PESANAN SEKARANG</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
