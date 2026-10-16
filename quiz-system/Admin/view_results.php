<?php
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/SessionManager.php';
require_once __DIR__ . '/../includes/functions.php';

SessionManager::start();

if (!SessionManager::isAdminLoggedIn()) {
    redirect('login.php');
}

$conn = db();
$pageTitle = 'View Results';
$baseUrl = getBaseUrl();

$results = $conn->query("
    SELECT r.*, u.name, u.email, q.quiz_title 
    FROM results r 
    JOIN users u ON r.user_id = u.id 
    JOIN quizzes q ON r.quiz_id = q.quiz_id 
    ORDER BY r.attempt_date DESC
");

$quizFilter = isset($_GET['quiz_id']) ? (int)$_GET['quiz_id'] : null;
if ($quizFilter) {
    $results = $conn->query("
        SELECT r.*, u.name, u.email, q.quiz_title 
        FROM results r 
        JOIN users u ON r.user_id = u.id 
        JOIN quizzes q ON r.quiz_id = q.quiz_id 
        WHERE r.quiz_id = $quizFilter
        ORDER BY r.attempt_date DESC
    ");
}

$quizzes = $conn->query("SELECT * FROM quizzes ORDER BY quiz_title");
?>

<div class="card">
    <h2>Quiz Results</h2>
    
    <div class="form-group">
        <label>Filter by Quiz</label>
        <select onchange="window.location.href='view_results.php?quiz_id='+this.value">
            <option value="">All Quizzes</option>
            <?php while ($quiz = $quizzes->fetch_assoc()): ?>
                <option value="<?php echo $quiz['quiz_id']; ?>" <?php echo ($quizFilter == $quiz['quiz_id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($quiz['quiz_title']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>
    
    <?php if ($results->num_rows > 0): ?>
        <table class="table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Quiz</th>
                    <th>Score</th>
                    <th>Percentage</th>
                    <th>Time Taken</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $results->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['quiz_title']); ?></td>
                        <td><?php echo $row['score'] . '/' . $row['total_questions']; ?></td>
                        <td><?php echo $row['percentage']; ?>%</td>
                        <td><?php echo $row['time_taken'] ?: 'N/A'; ?></td>
                        <td><?php echo formatDate($row['attempt_date']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No results found.</p>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
