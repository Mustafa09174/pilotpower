<?php
require_once __DIR__ . '/includes/db.php';

$email = 'admin@pilotpower.com';
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user) {
    $updateStmt = $pdo->prepare("UPDATE users SET password = ?, role = 'admin' WHERE email = ?");
    $updateStmt->execute([$hashed_password, $email]);
    echo "Updated existing admin user. Try logging in now.";
} else {
    $insertStmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $insertStmt->execute(['Admin', $email, $hashed_password, 'admin']);
    echo "Created new admin user. Try logging in now.";
}
?>

<?php
require_once __DIR__ . '/includes/db.php';

$email = 'admin@pilotpower.com';
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if ($user) {
    $updateStmt = $pdo->prepare("UPDATE users SET password = ?, role = 'admin' WHERE email = ?");
    $updateStmt->execute([$hashed_password, $email]);
    echo "Updated existing admin user. Try logging in now.";
} else {
    $insertStmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $insertStmt->execute(['Admin', $email, $hashed_password, 'admin']);
    echo "Created new admin user. Try logging in now.";
}
?>
