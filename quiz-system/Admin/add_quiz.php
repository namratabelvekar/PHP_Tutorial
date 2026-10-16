<?php
require_once __DIR__ . '/../includes/Database.php';
require_once __DIR__ . '/../includes/SessionManager.php';
require_once __DIR__ . '/../includes/functions.php';

SessionManager::start();

if (!SessionManager::isAdminLoggedIn()) {
    redirect('login.php');
}

$conn = db();
$pageTitle = 'Add Quiz';
$baseUrl = getBaseUrl();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        flash('error', 'Invalid request');
        redirect('add_quiz.php');
    }
    
    $quiz_title = sanitize($_POST['quiz_title']);
    $subject = sanitize($_POST['subject']);
    $description = sanitize($_POST['description']);
    $total_marks = (int)$_POST['total_marks'];
    $time_duration = (int)$_POST['time_duration'];
    $num_questions = (int)$_POST['num_questions'];
    $status = sanitize($_POST['status']);
    
    $stmt = $conn->prepare("INSERT INTO quizzes (quiz_title, subject, description, total_marks, time_duration, num_questions, status, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssiisis", $quiz_title, $subject, $description, $total_marks, $time_duration, $num_questions, $status, SessionManager::getAdminId());
    
    if ($stmt->execute()) {
        flash('success', 'Quiz created successfully! Add questions now.');
        redirect('add_question.php?quiz_id=' . $conn->insert_id);
    } else {
        flash('error', 'Failed to create quiz');
    }
}

$quizzes = $conn->query("SELECT * FROM quizzes ORDER BY created_at DESC");
?>

<div class="card">
    <h2>Add New Quiz</h2>
    <form method="POST">
        <div class="form-group">
            <label>Quiz Title</label>
            <input type="text" name="quiz_title" required>
        </div>
        <div class="form-group">
            <label>Subject / Category</label>
            <input type="text" name="subject" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="3"></textarea>
        </div>
        <div class="form-group">
            <label>Total Marks</label>
            <input type="number" name="total_marks" value="100" required>
        </div>
        <div class="form-group">
            <label>Time Duration (minutes)</label>
            <input type="number" name="time_duration" value="30" required>
        </div>
        <div class="form-group">
            <label>Number of Questions</label>
            <input type="number" name="num_questions" value="10" required>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status">
                <option value="draft">Draft</option>
                <option value="published">Published</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Create Quiz</button>
        <?php echo csrfField(); ?>
    </form>
</div>

<?php if ($quizzes->num_rows > 0): ?>
<div class="card">
    <h2>Existing Quizzes</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Subject</th>
                <th>Questions</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($quiz = $quizzes->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($quiz['quiz_title']); ?></td>
                    <td><?php echo htmlspecialchars($quiz['subject']); ?></td>
                    <td><?php echo $quiz['num_questions']; ?></td>
                    <td><span class="badge <?php echo $quiz['status']; ?>"><?php echo ucfirst($quiz['status']); ?></span></td>
                    <td>
                        <a href="add_question.php?quiz_id=<?php echo $quiz['quiz_id']; ?>" class="btn">Add Questions</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
