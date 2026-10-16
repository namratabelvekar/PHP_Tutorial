<?php
require_once __DIR__ . '/includes/Database.php';
require_once __DIR__ . '/includes/SessionManager.php';
require_once __DIR__ . '/includes/functions.php';

SessionManager::start();

if (!SessionManager::isLoggedIn()) {
    redirect('login.php');
}

if (!isset($_SESSION['last_score'])) {
    redirect('dashboard.php');
}

$score = $_SESSION['last_score'];
$total = $_SESSION['last_total'];
$percentage = $_SESSION['last_percentage'];
$quiz_id = $_SESSION['last_quiz_id'];
$quiz_title = $_SESSION['last_quiz_title'];
$time_taken = $_SESSION['last_time_taken'];

unset($_SESSION['last_score'], $_SESSION['last_total'], $_SESSION['last_percentage'], $_SESSION['last_quiz_title'], $_SESSION['last_time_taken'], $_SESSION['last_quiz_id']);

$pageTitle = 'Result';
$baseUrl = getBaseUrl();
?>

<div class="card result-box">
    <h2>Quiz Completed!</h2>
    <h3><?php echo htmlspecialchars($quiz_title); ?></h3>
    
    <div class="score-display">
        <?php echo $score; ?>/<?php echo $total; ?>
    </div>
    
    <p style="font-size: 24px;">Your Score</p>
    
    <div class="score-details">
        <div class="score-item">
            <div class="number" style="color: #27ae60;">
                <?php echo round(($score / $total) * 100); ?>%
            </div>
            <div class="label">Percentage</div>
        </div>
        <div class="score-item">
            <div class="number" style="color: #e74c3c;">
                <?php echo $total - $score; ?>
            </div>
            <div class="label">Wrong Answers</div>
        </div>
        <div class="score-item">
            <div class="number">
                <?php echo $time_taken ?: 'N/A'; ?>
            </div>
            <div class="label">Time Taken</div>
        </div>
    </div>
    
    <div style="margin-top: 30px;">
        <?php
        $statusMsg = '';
        $statusColor = '';
        if ($percentage >= 80) {
            $statusMsg = 'Excellent! You nailed it!';
            $statusColor = '#27ae60';
        } elseif ($percentage >= 60) {
            $statusMsg = 'Good job! Keep it up!';
            $statusColor = '#3498db';
        } elseif ($percentage >= 40) {
            $statusMsg = 'Not bad, but you can do better!';
            $statusColor = '#f39c12';
        } else {
            $statusMsg = 'Keep practicing!';
            $statusColor = '#e74c3c';
        }
        ?>
        <p style="font-size: 20px; color: <?php echo $statusColor; ?>;"><?php echo $statusMsg; ?></p>
    </div>
    
    <div style="margin-top: 30px;">
        <a href="dashboard.php" class="btn">Back to Dashboard</a>
        <a href="quiz.php?quiz_id=<?php echo $quiz_id; ?>" class="btn btn-success">Retake Quiz</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
