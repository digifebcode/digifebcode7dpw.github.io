<?php
include_once '../includes/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../public/login.php');
    exit();
}

$message = '';

// Handle add/edit service
if (isset($_POST['submit_service'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $image_url = $_POST['image_url']; // Simple URL input for now

    if (isset($_POST['service_id']) && !empty($_POST['service_id'])) {
        // Update existing service
        $service_id = $_POST['service_id'];
        $stmt = $conn->prepare("UPDATE services SET name=?, description=?, price=?, category=?, image_url=? WHERE id=?");
        $stmt->bind_param("ssdssi", $name, $description, $price, $category, $image_url, $service_id);
        if ($stmt->execute()) {
            $message = '<p class="success">Layanan berhasil diperbarui.</p>';
        } else {
            $message = '<p class="error">Gagal memperbarui layanan.</p>';
        }
    } else {
        // Add new service
        $stmt = $conn->prepare("INSERT INTO services (name, description, price, category, image_url) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssdss", $name, $description, $price, $category, $image_url);
        if ($stmt->execute()) {
            $message = '<p class="success">Layanan berhasil ditambahkan.</p>';
        } else {
            $message = '<p class="error">Gagal menambahkan layanan.</p>';
        }
    }
    $stmt->close();
}

// Handle service deletion
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $service_id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM services WHERE id = ?");
    $stmt->bind_param("i", $service_id);
    if ($stmt->execute()) {
        $message = '<p class="success">Layanan berhasil dihapus.</p>';
    } else {
        $message = '<p class="error">Gagal menghapus layanan.</p>';
    }
    $stmt->close();
}

// Fetch all services
$services = [];
$result = $conn->query("SELECT id, name, description, price, category, image_url FROM services ORDER BY category, name");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $services[] = $row;
    }
}

// For editing a service
$edit_service = null;
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    $service_id = $_GET['id'];
    $stmt = $conn->prepare("SELECT id, name, description, price, category, image_url FROM services WHERE id = ?");
    $stmt->bind_param("i", $service_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_service = $result->fetch_assoc();
    $stmt->close();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Layanan - Admin DIGIFEB PRODUCTION</title>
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
        .action-buttons .edit { background-color: #007bff; }
        .action-buttons .delete { background-color: #dc3545; }
        .message { padding: 10px; border-radius: 4px; margin-bottom: 15px; }
        .message.success { background-color: #28a745; color: white; }
        .message.error { background-color: #dc3545; color: white; }
        .form-container {
            background-color: #3a3a3a;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .form-container h3 {
            margin-top: 0;
            color: #f0f0f0;
            border-bottom: 1px solid #555;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .form-container label {
            display: block;
            margin-bottom: 5px;
            color: #f0f0f0;
        }
        .form-container input[type="text"],
        .form-container input[type="number"],
        .form-container select,
        .form-container textarea {
            width: calc(100% - 22px);
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #555;
            border-radius: 4px;
            background-color: #4a4a4a;
            color: #f0f0f0;
        }
        .form-container button {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        .form-container button:hover {
            background-color: #0056b3;
        }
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
                <li><a href="services.php" class="active">Manajemen Layanan</a></li>
                <li><a href="bookings.php">Manajemen Booking</a></li>
                <li><a href="portfolio.php">Manajemen Portofolio</a></li>
            </ul>
        </aside>

        <div class="admin-content">
            <h2>Manajemen Layanan</h2>
            <?php if ($message): ?>
                <div class="message <?php echo (strpos($message, 'berhasil') !== false) ? 'success' : 'error'; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <div class="form-container">
                <h3><?php echo ($edit_service ? 'Edit' : 'Tambah'); ?> Layanan</h3>
                <form action="services.php" method="POST">
                    <input type="hidden" name="service_id" value="<?php echo $edit_service ? $edit_service['id'] : ''; ?>">
                    <label for="name">Nama Layanan:</label>
                    <input type="text" id="name" name="name" value="<?php echo $edit_service ? htmlspecialchars($edit_service['name']) : ''; ?>" required>

                    <label for="description">Deskripsi:</label>
                    <textarea id="description" name="description" rows="4" required><?php echo $edit_service ? htmlspecialchars($edit_service['description']) : ''; ?></textarea>

                    <label for="price">Harga:</label>
                    <input type="number" id="price" name="price" step="0.01" value="<?php echo $edit_service ? htmlspecialchars($edit_service['price']) : ''; ?>" required>

                    <label for="category">Kategori:</label>
                    <select id="category" name="category" required>
                        <option value="video" <?php echo ($edit_service && $edit_service['category'] == 'video') ? 'selected' : ''; ?>>Video</option>
                        <option value="foto" <?php echo ($edit_service && $edit_service['category'] == 'foto') ? 'selected' : ''; ?>>Foto</option>
                    </select>

                    <label for="image_url">URL Gambar (Opsional):</label>
                    <input type="text" id="image_url" name="image_url" value="<?php echo $edit_service ? htmlspecialchars($edit_service['image_url']) : ''; ?>">

                    <button type="submit" name="submit_service"><?php echo ($edit_service ? 'Perbarui' : 'Tambah'); ?> Layanan</button>
                </form>
            </div>

            <h3>Daftar Layanan</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Deskripsi</th>
                        <th>Harga</th>
                        <th>Kategori</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($services)): ?>
                        <tr><td colspan="6">Tidak ada layanan terdaftar.</td></tr>
                    <?php else: ?>
                        <?php foreach ($services as $service): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($service['id']); ?></td>
                                <td><?php echo htmlspecialchars($service['name']); ?></td>
                                <td><?php echo htmlspecialchars(substr($service['description'], 0, 50)); ?>...</td>
                                <td>Rp <?php echo number_format($service['price'], 0, ',', '.'); ?></td>
                                <td><?php echo ucfirst(htmlspecialchars($service['category'])); ?></td>
                                <td class="action-buttons">
                                    <a href="services.php?action=edit&id=<?php echo $service['id']; ?>" class="edit">Edit</a>
                                    <a href="services.php?action=delete&id=<?php echo $service['id']; ?>" class="delete" onclick="return confirm('Apakah Anda yakin ingin menghapus layanan ini?');">Hapus</a>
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
