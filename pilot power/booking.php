<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

requireLogin();

$error = '';
$success = '';
$bike = null;

if (!isset($_GET['bike_id']) && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: /pilot%20power/services.php");
    exit;
}

$bike_id = $_GET['bike_id'] ?? $_POST['bike_id'] ?? null;

// Fetch bike details
if ($bike_id) {
    $stmt = $pdo->prepare("SELECT * FROM motorbikes WHERE id = ?");
    $stmt->execute([$bike_id]);
    $bike = $stmt->fetch();
}

if (!$bike) {
    echo "Bike not found.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';

    if (empty($start_date) || empty($end_date)) {
        $error = "Please select both start and end dates.";
    } elseif ($start_date < date('Y-m-d')) {
        $error = "Start date cannot be in the past.";
    } elseif ($end_date < $start_date) {
        $error = "End date must be after the start date.";
    } elseif ($bike['availability'] !== 'Available') {
        $error = "Sorry, this motorbike is currently unavailable.";
    } else {
        try {
            $pdo->beginTransaction();
            
            // Insert booking
            $stmt = $pdo->prepare("INSERT INTO bookings (user_id, bike_id, start_date, end_date) VALUES (?, ?, ?, ?)");
            $stmt->execute([getCurrentUserId(), $bike_id, $start_date, $end_date]);
            
            // Update bike availability
            $stmt = $pdo->prepare("UPDATE motorbikes SET availability = 'Rented' WHERE id = ?");
            $stmt->execute([$bike_id]);
            
            $pdo->commit();
            $success = "Booking successful! Your booking is confirmed.";
            
            // Re-fetch bike to update status on the page
            $stmt = $pdo->prepare("SELECT * FROM motorbikes WHERE id = ?");
            $stmt->execute([$bike_id]);
            $bike = $stmt->fetch();
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = "Booking failed. Please try again.";
        }
    }
}
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="container py-5" style="max-width: 600px;">
    <div class="card">
        <div class="card-body">
            <h2 class="card-title text-center text-primary mb-2">Book Motorbike</h2>
            
            <div class="text-center mb-2">
                <h3 class="mb-1"><?php echo htmlspecialchars($bike['name']); ?></h3>
                <p class="text-primary font-weight-bold" style="font-size:1.2rem;">$<?php echo htmlspecialchars($bike['price_per_day']); ?> / day</p>
            </div>

            <?php if ($error): ?>
                <div class="alert badge badge-rented text-center mb-2" style="display:block;"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert badge badge-available text-center mb-2" style="display:block;"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <?php if ($bike['availability'] === 'Available'): ?>
                <form method="POST" action="/pilot%20power/booking.php">
                    <input type="hidden" name="bike_id" value="<?php echo htmlspecialchars($bike['id']); ?>">
                    
                    <div class="form-group">
                        <label for="start_date">Start Date</label>
                        <input type="date" id="start_date" name="start_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="end_date">End Date</label>
                        <input type="date" id="end_date" name="end_date" class="form-control" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width:100%;">Confirm Booking</button>
                </form>
            <?php else: ?>
                <div class="text-center">
                    <p class="text-muted mb-2">This motorbike is currently rented and unavailable for booking.</p>
                    <a href="/pilot%20power/services.php" class="btn btn-outline">Browse Other Bikes</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
