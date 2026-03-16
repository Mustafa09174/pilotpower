<?php
require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/auth.php';

requireAdmin();

// Get counts
$stmt = $pdo->query("SELECT COUNT(*) FROM motorbikes");
$total_bikes = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM bookings");
$total_bookings = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM users");
$total_users = $stmt->fetchColumn();

// Get recent bookings
$stmt = $pdo->query("
    SELECT b.id, u.name as user_name, m.name as bike_name, b.start_date, b.end_date, b.status 
    FROM bookings b 
    JOIN users u ON b.user_id = u.id 
    JOIN motorbikes m ON b.bike_id = m.id 
    ORDER BY b.created_at DESC LIMIT 5
");
$recent_bookings = $stmt->fetchAll();
?>

<?php include dirname(__DIR__) . '/includes/header.php'; ?>

<div class="admin-layout">
    <?php include dirname(__DIR__) . '/includes/admin_sidebar.php'; ?>
    
    <div class="admin-content">
        <h2>Dashboard Overview</h2>
        <p class="text-muted mb-2">Welcome back, Super Admin.</p>
        
        <div class="grid admin-stats-grid">
            <div class="card">
                <div class="card-body text-center">
                    <h3 class="text-muted">Total Bikes</h3>
                    <p class="text-primary" style="font-size: 2.5rem; font-weight: 700;"><?php echo $total_bikes; ?></p>
                </div>
            </div>
            <div class="card">
                <div class="card-body text-center">
                    <h3 class="text-muted">Total Bookings</h3>
                    <p class="text-primary" style="font-size: 2.5rem; font-weight: 700;"><?php echo $total_bookings; ?></p>
                </div>
            </div>
            <div class="card">
                <div class="card-body text-center">
                    <h3 class="text-muted">Registered Users</h3>
                    <p class="text-primary" style="font-size: 2.5rem; font-weight: 700;"><?php echo $total_users; ?></p>
                </div>
            </div>
        </div>
        
        <h3>Recent Bookings</h3>
        <div class="card mt-1" style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Motorbike</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_bookings as $b): ?>
                        <tr>
                            <td>#<?php echo htmlspecialchars($b['id']); ?></td>
                            <td><?php echo htmlspecialchars($b['user_name']); ?></td>
                            <td><?php echo htmlspecialchars($b['bike_name']); ?></td>
                            <td><?php echo htmlspecialchars($b['start_date']); ?></td>
                            <td><?php echo htmlspecialchars($b['end_date']); ?></td>
                            <td><span class="badge badge-available"><?php echo htmlspecialchars(ucfirst($b['status'])); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($recent_bookings)): ?>
                        <tr><td colspan="6" class="text-center text-muted">No bookings found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


