<?php
header('Content-Type: text/html; charset=utf-8');

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/SessionManager.php';
require_once __DIR__ . '/functions.php';

SessionManager::start();

if (SessionManager::has('user_id')) {
    header("Location: " . getBaseUrl() . "/dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        flash('error', 'Invalid request');
        redirect('login.php');
    }
    
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    
    $conn = db();
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            SessionManager::loginUser($user);
            flash('success', 'Welcome back, ' . $user['name'] . '!');
            redirect('dashboard.php');
        }
    }
    flash('error', 'Invalid email or password');
}
?>

<div class="auth-container">
    <div class="card">
        <h2>Login to Your Account</h2>
        <form method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn" style="width: 100%;">Login</button>
            <?php echo csrfField(); ?>
        </form>
        <p style="margin-top: 15px; text-align: center;">
            Don't have an account? <a href="register.php">Register</a>
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
