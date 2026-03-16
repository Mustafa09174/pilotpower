<?php
require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/auth.php';

requireAdmin();

$stmt = $pdo->query("SELECT * FROM motorbikes ORDER BY created_at DESC");
$bikes = $stmt->fetchAll();
?>

<?php include dirname(__DIR__) . '/includes/header.php'; ?>

<div class="admin-layout">
    <?php include dirname(__DIR__) . '/includes/admin_sidebar.php'; ?>
    
    <div class="admin-content">
        <div class="admin-header">
            <h2>Manage Motorbikes</h2>
            <a href="/pilot%20power/admin/add-bike.php" class="btn btn-primary">+ Add New Bike</a>
        </div>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert badge badge-available mb-2" style="display:block; font-size: 1rem; padding: 0.75rem;">
                Action completed successfully.
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert badge badge-rented mb-2" style="display:block; font-size: 1rem; padding: 0.75rem;">
                An error occurred.
            </div>
        <?php endif; ?>

        <div class="card" style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Price/Day</th>
                        <th>Availability</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bikes as $bike): ?>
                        <tr>
                            <td>#<?php echo htmlspecialchars($bike['id']); ?></td>
                            <td>
                                <img src="/pilot%20power/uploads/<?php echo htmlspecialchars($bike['image'] ?? 'default.jpg'); ?>" alt="bike" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;" onerror="this.src='/images/pilotpower.jpg'">
                            </td>
                            <td><?php echo htmlspecialchars($bike['name']); ?></td>
                            <td>$<?php echo htmlspecialchars($bike['price_per_day']); ?></td>
                            <td>
                                <?php if ($bike['availability'] === 'Available'): ?>
                                    <span class="badge badge-available">Available</span>
                                <?php else: ?>
                                    <span class="badge badge-rented">Rented</span>
                                <?php endif; ?>
                            </td>
                            <td style="white-space: nowrap;">
                                <a href="/pilot%20power/admin/edit-bike.php?id=<?php echo $bike['id']; ?>" class="btn btn-outline" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">Edit</a>
                                <a href="/pilot%20power/admin/delete-bike.php?id=<?php echo $bike['id']; ?>" class="btn btn-danger" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;" onclick="return confirm('Are you sure you want to delete this bike?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($bikes)): ?>
                        <tr><td colspan="6" class="text-center text-muted">No motorbikes found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>