<?php
require_once __DIR__ . '/includes/Database.php';
require_once __DIR__ . '/includes/SessionManager.php';
require_once __DIR__ . '/includes/functions.php';

SessionManager::start();

if (!SessionManager::isLoggedIn()) {
    redirect('login.php');
}

$conn = db();
$pageTitle = 'Dashboard';
$baseUrl = getBaseUrl();

$publishedQuizzes = $conn->query("SELECT * FROM quizzes WHERE status = 'published' ORDER BY created_at DESC");

$userId = SessionManager::getUserId();
$myResults = $conn->query("
    SELECT r.*, q.quiz_title 
    FROM results r 
    JOIN quizzes q ON r.quiz_id = q.quiz_id 
    WHERE r.user_id = $userId 
    ORDER BY r.attempt_date DESC 
    LIMIT 5
");

$statsQuery = $conn->query("
    SELECT COUNT(*) as total, 
           SUM(score) as total_score, 
           AVG(percentage) as avg_percentage 
    FROM results 
    WHERE user_id = $userId
")->fetch_assoc();
?>

<div class="card">
    <h2>Welcome, <?php echo htmlspecialchars(SessionManager::get('name')); ?>!</h2>
</div>

<div class="quiz-grid">
    <div class="quiz-card">
        <h3><?php echo $statsQuery['total']; ?></h3>
        <p>Quizzes Attempted</p>
    </div>
    <div class="quiz-card">
        <h3><?php echo $statsQuery['total_score'] ?? 0; ?></h3>
        <p>Total Score</p>
    </div>
    <div class="quiz-card">
        <h3><?php echo round($statsQuery['avg_percentage'] ?? 0, 1); ?>%</h3>
        <p>Average Score</p>
    </div>
</div>

<div class="card">
    <h2>Available Quizzes</h2>
    <?php if ($publishedQuizzes->num_rows > 0): ?>
        <div class="quiz-grid">
            <?php while ($quiz = $publishedQuizzes->fetch_assoc()): ?>
                <div class="quiz-card">
                    <h3><?php echo htmlspecialchars($quiz['quiz_title']); ?></h3>
                    <p><?php echo htmlspecialchars($quiz['description']); ?></p>
                    <div class="quiz-meta">
                        <span><?php echo $quiz['num_questions']; ?> Questions</span>
                        <span><?php echo $quiz['time_duration']; ?> mins</span>
                        <span><?php echo $quiz['total_marks']; ?> marks</span>
                    </div>
                    <a href="quiz.php?quiz_id=<?php echo $quiz['quiz_id']; ?>" class="btn">Start Quiz</a>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>No quizzes available at the moment.</p>
    <?php endif; ?>
</div>

<?php if ($myResults->num_rows > 0): ?>
<div class="card">
    <h2>Your Recent Attempts</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Quiz</th>
                <th>Score</th>
                <th>Percentage</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($result = $myResults->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($result['quiz_title']); ?></td>
                    <td><?php echo $result['score'] . '/' . $result['total_questions']; ?></td>
                    <td><?php echo $result['percentage']; ?>%</td>
                    <td><?php echo formatDate($result['attempt_date']); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
