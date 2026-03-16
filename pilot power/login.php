<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

if (isLoggedIn()) {
    header("Location: /pilot%20power/index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'];

            if ($user['role'] === 'admin') {
                header("Location: /pilot%20power/admin/dashboard.php");
            } else {
                header("Location: /pilot%20power/index.php");
            }
            exit;
        } else {
            $error = "Invalid email or password.";
        }
    }
}
?>

<?php include __DIR__ . '/includes/header.php'; ?>

<main class="container py-5" style="max-width: 500px;">
    <div class="card">
        <div class="card-body">
            <h2 class="card-title text-center text-primary mb-2">Welcome Back</h2>
            
            <?php if ($error): ?>
                <div class="alert badge badge-rented text-center mb-1" style="display:block;"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="/pilot%20power/login.php">
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%;">Login</button>
            </form>
            <p class="text-center mt-1">Don't have an account? <a href="/pilot%20power/register.php" class="text-primary">Register right now</a></p>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
