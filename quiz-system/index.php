<?php
$pageTitle = 'Welcome';
require_once 'includes/header.php';
?>

<div class="hero">
    <h1>Welcome to Quiz System</h1>
    <p>Test your knowledge with our interactive quizzes</p>
    <div class="landing-buttons">
        <a href="register.php" class="btn btn-success">Get Started</a>
        <a href="login.php" class="btn">Login</a>
    </div>
</div>

<div class="quiz-grid">
    <div class="quiz-card">
        <h3>Take Quizzes</h3>
        <p>Choose from a variety of subjects and test your knowledge</p>
    </div>
    <div class="quiz-card">
        <h3>Track Progress</h3>
        <p>View your scores and see how you improve over time</p>
    </div>
    <div class="quiz-card">
        <h3>Timed Challenges</h3>
        <p>Challenge yourself with time-limited quizzes</p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
