<?php
require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/auth.php';

requireAdmin();

// Optionally handle status update
if (isset($_GET['complete']) && is_numeric($_GET['complete'])) {
    $booking_id = $_GET['complete'];
    
    // Get bike_id for this booking
    $stmt = $pdo->prepare("SELECT bike_id FROM bookings WHERE id = ?");
    $stmt->execute([$booking_id]);
    $b = $stmt->fetch();
    
    if ($b) {
        $pdo->beginTransaction();
        try {
            // Mark booking as completed
            $stmt = $pdo->prepare("UPDATE bookings SET status = 'completed' WHERE id = ?");
            $stmt->execute([$booking_id]);
            
            // Free up the motorbike
            $stmt = $pdo->prepare("UPDATE motorbikes SET availability = 'Available' WHERE id = ?");
            $stmt->execute([$b['bike_id']]);
            
            $pdo->commit();
            header("Location: /pilot%20power/admin/bookings.php?success=1");
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            header("Location: /pilot%20power/admin/bookings.php?error=1");
            exit;
        }
    }
}

// Fetch all bookings
$stmt = $pdo->query("
    SELECT b.id, u.name as user_name, u.email as user_email, m.name as bike_name, b.start_date, b.end_date, b.status, b.created_at 
    FROM bookings b 
    JOIN users u ON b.user_id = u.id 
    JOIN motorbikes m ON b.bike_id = m.id 
    ORDER BY b.created_at DESC
");
$bookings = $stmt->fetchAll();
?>

<?php include dirname(__DIR__) . '/includes/header.php'; ?>

<div class="admin-layout">
    <?php include dirname(__DIR__) . '/includes/admin_sidebar.php'; ?>
    
    <div class="admin-content">
        <h2>Manage Bookings</h2>
        <p class="text-muted mb-2">View all customer reservations and manage bike availability.</p>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert badge badge-available mb-2" style="display:block; font-size: 1rem; padding: 0.75rem;">
                Booking updated successfully. Motorbike is now available.
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert badge badge-rented mb-2" style="display:block; font-size: 1rem; padding: 0.75rem;">
                An error occurred while updating the booking.
            </div>
        <?php endif; ?>

        <div class="card" style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Motorbike</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td>#<?php echo htmlspecialchars($b['id']); ?></td>
                            <td>
                                <div><?php echo htmlspecialchars($b['user_name']); ?></div>
                                <div style="font-size: 0.8rem; color: var(--text-muted);"><?php echo htmlspecialchars($b['user_email']); ?></div>
                            </td>
                            <td><?php echo htmlspecialchars($b['bike_name']); ?></td>
                            <td><?php echo htmlspecialchars($b['start_date']); ?></td>
                            <td><?php echo htmlspecialchars($b['end_date']); ?></td>
                            <td>
                                <?php if ($b['status'] === 'completed'): ?>
                                    <span class="badge badge-available">Completed</span>
                                <?php elseif ($b['status'] === 'confirmed'): ?>
                                    <span class="badge badge-rented">Active</span>
                                <?php else: ?>
                                    <span class="badge badge-rented"><?php echo htmlspecialchars(ucfirst($b['status'])); ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($b['status'] === 'confirmed'): ?>
                                    <a href="/pilot%20power/admin/bookings.php?complete=<?php echo $b['id']; ?>" class="btn btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;" onclick="return confirm('Mark this booking as completed and free up the motorbike?');">Mark Completed</a>
                                <?php else: ?>
                                    <span class="text-muted" style="font-style: italic; font-size: 0.9rem;">No Actions</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($bookings)): ?>
                        <tr><td colspan="7" class="text-center text-muted">No bookings found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

