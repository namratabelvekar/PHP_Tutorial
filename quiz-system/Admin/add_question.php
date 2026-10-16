<?php
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/SessionManager.php';
require_once __DIR__ . '/../includes/functions.php';

SessionManager::start();

if (!SessionManager::isAdminLoggedIn()) {
    redirect('login.php');
}

$conn = db();
$pageTitle = 'Add Questions';
$baseUrl = getBaseUrl();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        flash('error', 'Invalid request');
        redirect('add_question.php');
    }
    
    $quiz_id = (int)$_POST['quiz_id'];
    $question_text = sanitize($_POST['question_text']);
    $option_a = sanitize($_POST['option_a']);
    $option_b = sanitize($_POST['option_b']);
    $option_c = sanitize($_POST['option_c']);
    $option_d = sanitize($_POST['option_d']);
    $correct_answer = sanitize($_POST['correct_answer']);
    $marks = (int)$_POST['marks_per_question'];
    
    $stmt = $conn->prepare("INSERT INTO questions (quiz_id, question_text, option_a, option_b, option_c, option_d, correct_answer, marks_per_question) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssssi", $quiz_id, $question_text, $option_a, $option_b, $option_c, $option_d, $correct_answer, $marks);
    
    if ($stmt->execute()) {
        flash('success', 'Question added successfully!');
    } else {
        flash('error', 'Failed to add question');
    }
}

$quiz_id = isset($_GET['quiz_id']) ? (int)$_GET['quiz_id'] : null;
$quizzes = $conn->query("SELECT * FROM quizzes ORDER BY created_at DESC");
$selectedQuiz = $quiz_id ? $conn->query("SELECT * FROM quizzes WHERE quiz_id = $quiz_id")->fetch_assoc() : null;
$questions = $quiz_id ? $conn->query("SELECT * FROM questions WHERE quiz_id = $quiz_id") : null;
?>

<div class="card">
    <h2>Add Questions</h2>
    
    <div class="form-group">
        <label>Select Quiz</label>
        <select onchange="window.location.href='add_question.php?quiz_id='+this.value">
            <option value="">-- Select Quiz --</option>
            <?php while ($quiz = $quizzes->fetch_assoc()): ?>
                <option value="<?php echo $quiz['quiz_id']; ?>" <?php echo ($quiz_id == $quiz['quiz_id']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($quiz['quiz_title']); ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>
    
    <?php if ($selectedQuiz): ?>
        <h3>Adding to: <?php echo htmlspecialchars($selectedQuiz['quiz_title']); ?></h3>
        
        <form method="POST" style="margin-top: 20px;">
            <input type="hidden" name="quiz_id" value="<?php echo $quiz_id; ?>">
            
            <div class="form-group">
                <label>Question Text</label>
                <textarea name="question_text" rows="3" required></textarea>
            </div>
            
            <div class="form-group">
                <label>Option A</label>
                <input type="text" name="option_a" required>
            </div>
            
            <div class="form-group">
                <label>Option B</label>
                <input type="text" name="option_b" required>
            </div>
            
            <div class="form-group">
                <label>Option C</label>
                <input type="text" name="option_c" required>
            </div>
            
            <div class="form-group">
                <label>Option D</label>
                <input type="text" name="option_d" required>
            </div>
            
            <div class="form-group">
                <label>Correct Answer</label>
                <select name="correct_answer" required>
                    <option value="">-- Select --</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Marks per Question</label>
                <input type="number" name="marks_per_question" value="5" required>
            </div>
            
            <button type="submit" class="btn btn-success">Add Question</button>
            <?php echo csrfField(); ?>
        </form>
    <?php endif; ?>
</div>

<?php if ($questions && $questions->num_rows > 0): ?>
<div class="card">
    <h2>Questions in this Quiz (<?php echo $questions->num_rows; ?>)</h2>
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Question</th>
                <th>Correct Answer</th>
                <th>Marks</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; while ($q = $questions->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td><?php echo htmlspecialchars($q['question_text']); ?></td>
                    <td><?php echo $q['correct_answer']; ?></td>
                    <td><?php echo $q['marks_per_question']; ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
