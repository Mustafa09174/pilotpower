<?php
require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/auth.php';

requireAdmin();

if (!isset($_GET['id'])) {
    header("Location: /pilot%20power/admin/bikes.php");
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM motorbikes WHERE id = ?");
$stmt->execute([$id]);
$bike = $stmt->fetch();

if (!$bike) {
    header("Location: /pilot%20power/admin/bikes.php?error=1");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price_per_day'] ?? '';
    
    // Check if new image uploaded
    $image_name = $bike['image']; // Keep existing by default
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $uploads_dir = dirname(__DIR__) . '/uploads';
            if (!is_dir($uploads_dir)) {
                mkdir($uploads_dir, 0777, true);
            }
            $new_image_name = uniqid('bike_') . '.' . $ext;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploads_dir . '/' . $new_image_name)) {
                // Remove old image if strictly needed (omitted for brevity)
                $image_name = $new_image_name;
            }
        } else {
            $error = "Invalid image format. Allowed: JPG, PNG, WEBP.";
        }
    }

    if (empty($name) || empty($price)) {
        $error = "Name and Price per day are required.";
    } elseif (empty($error)) {
        $stmt = $pdo->prepare("UPDATE motorbikes SET name = ?, description = ?, price_per_day = ?, image = ? WHERE id = ?");
        if ($stmt->execute([$name, $description, $price, $image_name, $id])) {
            header("Location: /pilot%20power/admin/bikes.php?success=1");
            exit;
        } else {
            $error = "Failed to update motorbike.";
        }
    }
}
?>

<?php include dirname(__DIR__) . '/includes/header.php'; ?>

<div class="admin-layout">
    <?php include dirname(__DIR__) . '/includes/admin_sidebar.php'; ?>
    
    <div class="admin-content" style="max-width: 800px;">
        <div class="admin-header">
            <h2>Edit Motorbike</h2>
            <a href="/pilot%20power/admin/bikes.php" class="btn btn-outline">Back to List</a>
        </div>
        
        <div class="card">
            <div class="card-body">
                <?php if ($error): ?>
                    <div class="alert badge badge-rented text-center mb-2" style="display:block;"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="/pilot%20power/admin/edit-bike.php?id=<?php echo $id; ?>" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name">Motorbike Name</label>
                        <input type="text" id="name" name="name" class="form-control" required value="<?php echo htmlspecialchars($_POST['name'] ?? $bike['name']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="price_per_day">Price per Day ($)</label>
                        <input type="number" step="0.01" id="price_per_day" name="price_per_day" class="form-control" required value="<?php echo htmlspecialchars($_POST['price_per_day'] ?? $bike['price_per_day']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" class="form-control" rows="5" required><?php echo htmlspecialchars($_POST['description'] ?? $bike['description']); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Current Image</label>
                        <div class="mb-1" style="background:#0A0A0A; padding:0.5rem; display:inline-block; border-radius:4px;">
                            <img src="/pilot%20power/uploads/<?php echo htmlspecialchars($bike['image'] ?? 'default.jpg'); ?>" style="height:100px; object-fit:cover;" onerror="this.src='/images/pilotpower.jpg'" alt="Current Image">
                        </div>
                        <label for="image">Replace Image (Optional)</label>
                        <input type="file" id="image" name="image" class="form-control" accept="image/jpeg, image/png, image/webp" style="padding: 0.5rem 1rem;">
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="margin-top: 1rem;">Update Motorbike</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/footer.php'; ?>
