<?php
require_once __DIR__ . '/includes/Database.php';
require_once __DIR__ . '/includes/SessionManager.php';
require_once __DIR__ . '/includes/functions.php';

SessionManager::start();
$conn = db();

if (!SessionManager::isLoggedIn()) {
    redirect('login.php');
}

$quiz_id = isset($_GET['quiz_id']) ? (int)$_GET['quiz_id'] : null;

if (!$quiz_id) {
    flash('error', 'Invalid quiz');
    redirect('dashboard.php');
}

$quiz = $conn->query("SELECT * FROM quizzes WHERE quiz_id = $quiz_id AND status = 'published'")->fetch_assoc();

if (!$quiz) {
    flash('error', 'Quiz not found');
    redirect('dashboard.php');
}

$questions = $conn->query("SELECT * FROM questions WHERE quiz_id = $quiz_id");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        flash('error', 'Invalid request');
        redirect('dashboard.php');
    }
    
    $score = 0;
    $total = $questions->num_rows;
    
    $questions = $conn->query("SELECT * FROM questions WHERE quiz_id = $quiz_id");
    while ($q = $questions->fetch_assoc()) {
        $qid = $q['question_id'];
        $correct = $q['correct_answer'];
        if (isset($_POST['answer_' . $qid]) && $_POST['answer_' . $qid] === $correct) {
            $score++;
        }
    }
    
    $percentage = calculatePercentage($score, $total);
    $time_taken = isset($_POST['time_taken']) && $_POST['time_taken'] !== '' ? sanitize($_POST['time_taken']) : 'N/A';
    
    $stmt = $conn->prepare("INSERT INTO results (user_id, quiz_id, score, total_questions, percentage, time_taken) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiids", SessionManager::getUserId(), $quiz_id, $score, $total, $percentage, $time_taken);
    $stmt->execute();
    
    $_SESSION['last_score'] = $score;
    $_SESSION['last_total'] = $total;
    $_SESSION['last_percentage'] = $percentage;
    $_SESSION['last_quiz_title'] = $quiz['quiz_title'];
    $_SESSION['last_time_taken'] = $time_taken;
    $_SESSION['last_quiz_id'] = $quiz_id;
    
    redirect('result.php');
}

$questions = $conn->query("SELECT * FROM questions WHERE quiz_id = $quiz_id");
$totalQuestions = $questions->num_rows;
$pageTitle = $quiz['quiz_title'];
$baseUrl = getBaseUrl();
?>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2><?php echo htmlspecialchars($quiz['quiz_title']); ?></h2>
        <div class="timer" id="timer"><?php echo $quiz['time_duration']; ?>:00</div>
    </div>
    <div class="progress-bar">
        <div class="fill" id="progressFill" style="width: 0%; background: #3498db;"></div>
    </div>
</div>

<form method="POST" id="quizForm">
    <input type="hidden" name="time_taken" id="timeTaken" value="">
    <?php echo csrfField(); ?>
    
    <?php $qNum = 1; while ($row = $questions->fetch_assoc()): ?>
        <div class="question-container" id="question_<?php echo $qNum; ?>">
            <div class="question-text">
                <span style="color: #888;">Question <?php echo $qNum; ?> of <?php echo $totalQuestions; ?></span>
                <h3 style="margin-top: 10px;"><?php echo htmlspecialchars($row['question_text']); ?></h3>
            </div>
            
            <div class="options">
                <label class="option">
                    <input type="radio" name="answer_<?php echo $row['question_id']; ?>" value="A" required>
                    <span>A. <?php echo htmlspecialchars($row['option_a']); ?></span>
                </label>
                <label class="option">
                    <input type="radio" name="answer_<?php echo $row['question_id']; ?>" value="B">
                    <span>B. <?php echo htmlspecialchars($row['option_b']); ?></span>
                </label>
                <label class="option">
                    <input type="radio" name="answer_<?php echo $row['question_id']; ?>" value="C">
                    <span>C. <?php echo htmlspecialchars($row['option_c']); ?></span>
                </label>
                <label class="option">
                    <input type="radio" name="answer_<?php echo $row['question_id']; ?>" value="D">
                    <span>D. <?php echo htmlspecialchars($row['option_d']); ?></span>
                </label>
            </div>
        </div>
    <?php $qNum++; endwhile; ?>
    
    <div style="text-align: center; margin-top: 20px;">
        <button type="submit" class="btn btn-success btn-lg">Submit Quiz</button>
    </div>
</form>

<script>
const duration = <?php echo $quiz['time_duration']; ?> * 60;
let timeLeft = duration;
const startTime = Date.now();
const totalDuration = duration;

function formatTime(seconds) {
    const m = Math.floor(seconds / 60);
    const s = seconds % 60;
    return (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
}

const timerEl = document.getElementById('timer');
const timeTakenEl = document.getElementById('timeTaken');

function updateProgress() {
    const elapsed = totalDuration - timeLeft;
    const percent = (elapsed / totalDuration) * 100;
    document.getElementById('progressFill').style.width = percent + '%';
}

const interval = setInterval(() => {
    timeLeft--;
    timerEl.textContent = formatTime(timeLeft);
    updateProgress();
    
    if (timeLeft <= 60) {
        timerEl.style.color = '#e74c3c';
    }
    
    if (timeLeft <= 0) {
        clearInterval(interval);
        timeTakenEl.value = formatTime(totalDuration);
        document.getElementById('quizForm').submit();
    }
}, 1000);

document.getElementById('quizForm').addEventListener('submit', function() {
    const elapsed = Math.floor((Date.now() - startTime) / 1000);
    timeTakenEl.value = formatTime(elapsed);
});
</script>

<?php require_once 'includes/footer.php'; ?>
