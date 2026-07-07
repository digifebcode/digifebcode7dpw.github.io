<?php
include_once '../includes/db.php';

$category = isset($_GET['page']) ? $_GET['page'] : ''; // 'video' or 'foto'

$services = [];
if (!empty($category)) {
    $stmt = $conn->prepare("SELECT id, name, description, price, image_url FROM services WHERE category = ?");
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $services[] = $row;
    }
    $stmt->close();
}

$page_title = ucfirst($category) . ' Services';
?>

<div class="service-page-container">
    <h2><?php echo $page_title; ?></h2>
    <?php if (empty($services)): ?>
        <p>Belum ada layanan <?php echo $category; ?> yang tersedia.</p>
    <?php else: ?>
        <div class="service-grid">
            <?php foreach ($services as $service): ?>
                <div class="service-card">
                    <?php if (!empty($service['image_url'])): ?>
                        <img src="<?php echo htmlspecialchars($service['image_url']); ?>" alt="<?php echo htmlspecialchars($service['name']); ?>">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/300x200?text=<?php echo ucfirst($category); ?>" alt="Placeholder Image">
                    <?php endif; ?>
                    <div class="service-card-content">
                        <h3><?php echo htmlspecialchars($service['name']); ?></h3>
                        <p><?php echo htmlspecialchars($service['description']); ?></p>
                        <p class="price">Rp <?php echo number_format($service['price'], 0, ',', '.'); ?></p>
                        <a href="booking_form.php?service_id=<?php echo $service['id']; ?>" class="book-button">Pesan Sekarang</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
