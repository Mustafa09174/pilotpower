<?php
requireAdmin();

$current_page = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <h3 class="text-primary mb-2" style="padding-left: 1rem;">Admin CPU</h3>
    <a href="/pilot%20power/admin/dashboard.php" class="<?php echo $current_page === 'dashboard.php' ? 'active' : ''; ?>">Dashboard</a>
    <a href="/pilot%20power/admin/bikes.php" class="<?php echo in_array($current_page, ['bikes.php', 'add-bike.php', 'edit-bike.php']) ? 'active' : ''; ?>">Manage Bikes</a>
    <a href="/pilot%20power/admin/bookings.php" class="<?php echo $current_page === 'bookings.php' ? 'active' : ''; ?>">Manage Bookings</a>
    <a href="/pilot%20power/index.php" class="mt-2 text-muted" style="border-top: 1px solid var(--border-color); border-radius: 0; padding-top: 1rem;">† Back to Site</a>
</div>
