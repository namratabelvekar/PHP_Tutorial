<?php
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/SessionManager.php';
require_once __DIR__ . '/../includes/functions.php';

SessionManager::start();

if (!SessionManager::isAdminLoggedIn()) {
    redirect('login.php');
}

$conn = db();
$pageTitle = 'Admin Dashboard';
$baseUrl = getBaseUrl();

$quizCount = $conn->query("SELECT COUNT(*) as count FROM quizzes")->fetch_assoc()['count'];
$userCount = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$resultCount = $conn->query("SELECT COUNT(*) as count FROM results")->fetch_assoc()['count'];

$recentResults = $conn->query("
    SELECT r.*, u.name, u.email, q.quiz_title 
    FROM results r 
    JOIN users u ON r.user_id = u.id 
    JOIN quizzes q ON r.quiz_id = q.quiz_id 
    ORDER BY r.attempt_date DESC 
    LIMIT 10
");
?>

<div class="card">
    <h2>Admin Dashboard</h2>
    <div class="quiz-grid">
        <div class="quiz-card">
            <h3><?php echo $quizCount; ?></h3>
            <p>Total Quizzes</p>
        </div>
        <div class="quiz-card">
            <h3><?php echo $userCount; ?></h3>
            <p>Total Users</p>
        </div>
        <div class="quiz-card">
            <h3><?php echo $resultCount; ?></h3>
            <p>Total Attempts</p>
        </div>
    </div>
</div>

<div class="card">
    <h2>Quick Actions</h2>
    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
        <a href="add_quiz.php" class="btn btn-success">Add New Quiz</a>
        <a href="add_question.php" class="btn">Add Questions</a>
        <a href="view_results.php" class="btn">View All Results</a>
        <a href="view_users.php" class="btn">View Users</a>
    </div>
</div>

<div class="card">
    <h2>Recent Attempts</h2>
    <?php if ($recentResults->num_rows > 0): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Quiz</th>
                    <th>Score</th>
                    <th>Percentage</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $recentResults->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['quiz_title']); ?></td>
                        <td><?php echo $row['score'] . '/' . $row['total_questions']; ?></td>
                        <td><?php echo $row['percentage']; ?>%</td>
                        <td><?php echo formatDate($row['attempt_date']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No attempts yet.</p>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
