<?php
require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/auth.php';

requireAdmin();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price_per_day'] ?? '';
    
    // Image Upload Logic
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $uploads_dir = dirname(__DIR__) . '/uploads';
            if (!is_dir($uploads_dir)) {
                mkdir($uploads_dir, 0777, true);
            }
            $image_name = uniqid('bike_') . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploads_dir . '/' . $image_name);
        } else {
            $error = "Invalid image format. Allowed: JPG, PNG, WEBP.";
        }
    }

    if (empty($name) || empty($price)) {
        $error = "Name and Price per day are required.";
    } elseif (empty($error)) {
        $stmt = $pdo->prepare("INSERT INTO motorbikes (name, description, price_per_day, image) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$name, $description, $price, $image_name])) {
            header("Location: /pilot%20power/admin/bikes.php?success=1");
            exit;
        } else {
            $error = "Failed to add motorbike.";
        }
    }
}
?>

<?php include dirname(__DIR__) . '/includes/header.php'; ?>

<div class="admin-layout">
    <?php include dirname(__DIR__) . '/includes/admin_sidebar.php'; ?>
    
    <div class="admin-content" style="max-width: 800px;">
        <div class="admin-header">
            <h2>Add New Motorbike</h2>
            <a href="/pilot%20power/admin/bikes.php" class="btn btn-outline">Back to List</a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert badge badge-rented text-center mb-2" style="display:block;"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="/pilot%20power/admin/add-bike.php" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name">Motorbike Name</label>
                        <input type="text" id="name" name="name" class="form-control" required value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="price_per_day">Price per Day ($)</label>
                        <input type="number" step="0.01" id="price_per_day" name="price_per_day" class="form-control" required value="<?php echo htmlspecialchars($_POST['price_per_day'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description (Features, Specs)</label>
                        <textarea id="description" name="description" class="form-control" rows="5" required><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Motorbike Image</label>
                        <input type="file" id="image" name="image" class="form-control" accept="image/jpeg, image/png, image/webp" required style="padding: 0.5rem 1rem;">
                        <small class="text-muted">Recommended aspect ratio 16:9 or 4:3. Supported formats: JPG, PNG, WEBP.</small>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="margin-top: 1rem;">Save Motorbike</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
