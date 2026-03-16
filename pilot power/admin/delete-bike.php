<?php
require_once dirname(__DIR__) . '/includes/db.php';
require_once dirname(__DIR__) . '/includes/auth.php';

requireAdmin();

if (!isset($_GET['id'])) {
    header("Location: /pilot%20power/admin/bikes.php");
    exit;
}

$id = $_GET['id'];

// Get the image name so we can delete the file
$stmt = $pdo->prepare("SELECT image FROM motorbikes WHERE id = ?");
$stmt->execute([$id]);
$bike = $stmt->fetch();

if ($bike) {
    if (!empty($bike['image']) && $bike['image'] !== 'default.jpg') {
        $file_path = dirname(__DIR__) . '/uploads/' . $bike['image'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    
    $stmt = $pdo->prepare("DELETE FROM motorbikes WHERE id = ?");
    if ($stmt->execute([$id])) {
        header("Location: /pilot%20power/admin/bikes.php?success=1");
        exit;
    }
}

header("Location: /pilot%20power/admin/bikes.php?error=1");
exit;
?>
