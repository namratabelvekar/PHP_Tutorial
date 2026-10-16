<?php
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/SessionManager.php';
require_once __DIR__ . '/../includes/functions.php';

SessionManager::start();

if (!SessionManager::isAdminLoggedIn()) {
    redirect('login.php');
}

$conn = db();
$pageTitle = 'View Users';
$baseUrl = getBaseUrl();

$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
?>

<div class="card">
    <h2>Registered Users</h2>
    
    <?php if ($users->num_rows > 0): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Username</th>
                    <th>Registered On</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo formatDate($user['created_at']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No users registered yet.</p>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
