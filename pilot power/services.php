<?php
require_once __DIR__ . '/includes/db.php';
// Fetch all motorbikes
$stmt = $pdo->query("SELECT * FROM motorbikes ORDER BY created_at DESC");
$bikes = $stmt->fetchAll();
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="container py-5">
    <div class="text-center mb-3">
        <h1 class="text-primary">Our Fleet</h1>
        <p class="text-muted">Browse our collection of premium motorbikes available for rent.</p>
    </div>
    
    <div class="grid">
        <?php foreach ($bikes as $bike): ?>
            <div class="card">
                <img src="/pilot%20power/uploads/<?php echo htmlspecialchars($bike['image'] ?? 'default.jpg'); ?>" alt="<?php echo htmlspecialchars($bike['name']); ?>" class="card-img" onerror="this.src='/images/pilotpower.jpg'">
                <div class="card-body">
                    <h3 class="card-title"><?php echo htmlspecialchars($bike['name']); ?></h3>
                    <div class="card-price">$<?php echo htmlspecialchars($bike['price_per_day']); ?> / day</div>
                    <p class="card-desc"><?php echo htmlspecialchars($bike['description']); ?></p>
                    
                    <?php if ($bike['availability'] === 'Available'): ?>
                        <span class="badge badge-available">Available</span>
                        <a href="/pilot%20power/booking.php?bike_id=<?php echo $bike['id']; ?>" class="btn btn-outline" style="text-align: center;">Book Now</a>
                    <?php else: ?>
                        <span class="badge badge-rented">Currently Rented</span>
                        <button class="btn btn-outline" disabled style="opacity: 0.5; cursor: not-allowed; text-align: center;">Unavailable</button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($bikes)): ?>
            <p class="text-center text-muted" style="grid-column: 1 / -1;">Our fleet is currently being updated. Please check back soon.</p>
        <?php endif; ?>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
