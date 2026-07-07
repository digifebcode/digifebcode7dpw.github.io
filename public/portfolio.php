<?php
include_once '../includes/db.php';

$portfolio_items = [];
$result = $conn->query("SELECT id, title, content, image_url FROM portfolio ORDER BY created_at DESC");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $portfolio_items[] = $row;
    }
}
?>

<div class="portfolio-page-container">
    <h2>Portofolio Kami</h2>
    <?php if (empty($portfolio_items)): ?>
        <p>Belum ada item portofolio yang tersedia.</p>
    <?php else: ?>
        <div class="portfolio-grid">
            <?php foreach ($portfolio_items as $item): ?>
                <div class="portfolio-item">
                    <?php if (!empty($item['image_url'])): ?>
                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/300x250?text=Portofolio" alt="Placeholder Image">
                    <?php endif; ?>
                    <div class="portfolio-item-content">
                        <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($item['content'], 0, 150)); ?>...</p>
                        <a href="#" class="book-button">Lihat Detail</a> <!-- Link to detail page if needed -->
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
