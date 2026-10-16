<?php
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/SessionManager.php';
require_once __DIR__ . '/../includes/functions.php';

SessionManager::start();
$conn = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        flash('error', 'Invalid request');
        redirect('login.php');
    }
    
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            SessionManager::loginAdmin($admin);
            redirect('dashboard.php');
        }
    }
    flash('error', 'Invalid username or password');
}
?>

<div class="auth-container">
    <div class="card">
        <h2>Admin Login</h2>
        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn">Login</button>
            <?php echo csrfField(); ?>
        </form>
        <p style="margin-top: 15px; text-align: center;">
            <a href="<?php echo getBaseUrl(); ?>/index.php">Back to Home</a>
        </p>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
