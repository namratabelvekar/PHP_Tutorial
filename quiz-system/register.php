<?php
header('Content-Type: text/html; charset=utf-8');

require_once __DIR__ . '/includes/Database.php';
require_once __DIR__ . '/includes/SessionManager.php';
require_once __DIR__ . '/includes/functions.php';

SessionManager::start();

if (SessionManager::has('user_id')) {
    header("Location: " . getBaseUrl() . "/dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        flash('error', 'Invalid request');
        redirect('register.php');
    }
    
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if ($password !== $confirm_password) {
        flash('error', 'Passwords do not match');
    } elseif (strlen($password) < 6) {
        flash('error', 'Password must be at least 6 characters');
    } else {
        $conn = db();
        $check = $conn->prepare("SELECT id FROM users WHERE email = ? OR username = ?");
        $check->bind_param("ss", $email, $username);
        $check->execute();
        
        if ($check->get_result()->num_rows > 0) {
            flash('error', 'Email or Username already exists');
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (name, email, username, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $name, $email, $username, $hashedPassword);
            
            if ($stmt->execute()) {
                flash('success', 'Registration successful! Please login.');
                redirect('login.php');
            } else {
                flash('error', 'Registration failed');
            }
        }
    }
}
?>

<div class="auth-container">
    <div class="card">
        <h2>Create Account</h2>
        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required minlength="6">
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" required>
            </div>
            <button type="submit" class="btn btn-success" style="width: 100%;">Register</button>
            <?php echo csrfField(); ?>
        </form>
        <p style="margin-top: 15px; text-align: center;">
            Already have an account? <a href="login.php">Login</a>
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
