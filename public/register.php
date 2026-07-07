<?php
include_once '../includes/db.php';
session_start();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = MD5($_POST['password']);
    $full_name = $_POST['full_name'];
    $city = $_POST['city'];
    $phone_number = $_POST['phone_number'];
    $address = $_POST['address'];

    if (empty($username) || empty($password) || empty($full_name) || empty($city) || empty($phone_number) || empty($address)) {
        $error = 'Semua data wajib diisi!';
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = 'Username sudah digunakan, silakan pilih yang lain.';
        } else {
            $stmt->close();
            $conn->begin_transaction();
            try {
                $stmt1 = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'customer')");
                $stmt1->bind_param("ss", $username, $password);
                $stmt1->execute();
                $user_id = $conn->insert_id;

                $stmt2 = $conn->prepare("INSERT INTO customer_profiles (user_id, full_name, city, phone_number, address) VALUES (?, ?, ?, ?, ?)");
                $stmt2->bind_param("issss", $user_id, $full_name, $city, $phone_number, $address);
                $stmt2->execute();

                $conn->commit();
                $success = 'Akun berhasil dibuat! Silakan <a href="login.php" style="color:#007bff">Login di sini</a>.';
            } catch (Exception $e) {
                $conn->rollback();
                $error = 'Terjadi kesalahan sistem: ' . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Digifeb Production</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .reg-box { max-width: 450px; margin: 40px auto; background: #2a2a2a; padding: 25px; border-radius: 12px; border: 1px solid #444; }
        .reg-box h2 { text-align: center; margin-bottom: 25px; font-weight: 300; letter-spacing: 1px; }
        .input-group { margin-bottom: 15px; }
        .input-group label { display: block; margin-bottom: 6px; color: #aaa; font-size: 13px; }
        .input-group input, .input-group textarea { width: 100%; padding: 12px; background: #1a1a1a; border: 1px solid #444; color: #fff; border-radius: 6px; box-sizing: border-box; }
        .input-group input:focus { border-color: #007bff; outline: none; }
        .btn-reg { width: 100%; padding: 14px; background: #007bff; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 16px; margin-top: 10px; transition: 0.3s; }
        .btn-reg:hover { background: #0056b3; }
        .alert { padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; }
        .alert-error { background: #4a1a1a; color: #ff6b6b; border: 1px solid #ff6b6b; }
        .alert-success { background: #1a4a1a; color: #6bff6b; border: 1px solid #6bff6b; }
    </style>
</head>
<body>
    <div class="reg-box">
        <h2>REGISTRASI CUSTOMER</h2>
        
        <?php if($error): ?> <div class="alert alert-error"><?php echo $error; ?></div> <?php endif; ?>
        <?php if($success): ?> <div class="alert alert-success"><?php echo $success; ?></div> <?php endif; ?>

        <form action="" method="POST">
            <div class="input-group">
                <label>Username</label>
                <input type="text" name="username" placeholder="Buat username login" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="Buat password aman" required>
            </div>
            
            <div style="margin: 25px 0 15px; border-bottom: 1px solid #444; padding-bottom: 5px; color: #007bff; font-size: 12px; text-transform: uppercase; letter-spacing: 1px;">Informasi Profil & Alamat</div>
            
            <div class="input-group">
                <label>Nama Lengkap</label>
                <input type="text" name="full_name" placeholder="Sesuai KTP / Identitas" required>
            </div>
            <div class="input-group">
                <label>Kota / Daerah Asal</label>
                <input type="text" name="city" placeholder="Contoh: Jakarta Timur" required>
            </div>
            <div class="input-group">
                <label>No. WhatsApp Aktif</label>
                <input type="text" name="phone_number" placeholder="Contoh: 08123456789" required>
            </div>
            <div class="input-group">
                <label>Alamat Lengkap</label>
                <textarea name="address" rows="3" placeholder="Nama jalan, nomor rumah, RT/RW" required></textarea>
            </div>
            
            <button type="submit" class="btn-reg">Daftar Akun Sekarang</button>
        </form>
        <p style="text-align: center; color: #777; font-size: 13px; margin-top: 20px;">Sudah punya akun? <a href="login.php" style="color: #007bff; text-decoration: none;">Masuk di sini</a></p>
    </div>
</body>
</html>
