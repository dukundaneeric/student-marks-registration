<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

$records = [];
$pageError = null;

try {
    $statement = $pdo->query(
        'SELECT mark_id, registration_number, student_name, module_name, assessment_type, mark, feedback
         FROM student_marks ORDER BY mark_id DESC'
    );
    $records = $statement->fetchAll();
} catch (PDOException $exception) {
    error_log('Could not retrieve student marks: ' . $exception->getMessage());
    $pageError = 'Saved records could not be loaded. Please check the database setup.';
}

$successMessage = consumeFlash('success');
$errorMessage = consumeFlash('error');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Marks Registration</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<main class="container">
    <header class="page-header">
        <p class="eyebrow">SWE 2304 · Advanced Web Technology</p>
        <h1>Student Marks Registration</h1>
        <p>Register assessment results and manage saved marks.</p>
    </header>

    <?php if ($successMessage !== null): ?><div class="alert success" role="status"><?= escapeHtml($successMessage) ?></div><?php endif; ?>
    <?php if ($errorMessage !== null): ?><div class="alert error" role="alert"><?= escapeHtml($errorMessage) ?></div><?php endif; ?>
    <?php if ($pageError !== null): ?><div class="alert error" role="alert"><?= escapeHtml($pageError) ?></div><?php endif; ?>

    <section class="card" aria-labelledby="registration-heading">
        <h2 id="registration-heading">Register a mark</h2>
        <form method="post" action="insert.php" class="marks-form">
            <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>">
            <div class="form-grid">
                <div class="form-group"><label for="registration_number">Registration number</label><input id="registration_number" name="registration_number" type="text" maxlength="50" required></div>
                <div class="form-group"><label for="student_name">Student name</label><input id="student_name" name="student_name" type="text" maxlength="150" required></div>
                <div class="form-group"><label for="module_name">Module name</label><input id="module_name" name="module_name" type="text" maxlength="150" required></div>
                <div class="form-group"><label for="assessment_type">Assessment type</label><select id="assessment_type" name="assessment_type" required><option value="">Select assessment</option><option value="Quiz">Quiz</option><option value="Assignment">Assignment</option><option value="Examination">Examination</option></select></div>
                <div class="form-group"><label for="mark">Mark (%)</label><input id="mark" name="mark" type="number" min="0" max="100" step="0.01" required></div>
                <div class="form-group full-width"><label for="feedback">Feedback <span>(optional)</span></label><textarea id="feedback" name="feedback" rows="3" maxlength="500"></textarea></div>
            </div>
            <button class="button primary" type="submit">Save mark</button>
        </form>
    </section>

    <section class="card" aria-labelledby="records-heading">
        <h2 id="records-heading">Saved records</h2>
        <?php if ($records === []): ?>
            <p class="empty-state">No marks have been registered yet.</p>
        <?php else: ?>
            <div class="table-wrapper"><table><thead><tr><th>Registration number</th><th>Student name</th><th>Module name</th><th>Assessment type</th><th>Mark</th><th>Feedback</th><th>Action</th></tr></thead><tbody>
            <?php foreach ($records as $record): ?>
                <tr><td><?= escapeHtml($record['registration_number']) ?></td><td><?= escapeHtml($record['student_name']) ?></td><td><?= escapeHtml($record['module_name']) ?></td><td><?= escapeHtml($record['assessment_type']) ?></td><td><?= number_format((float) $record['mark'], 2) ?></td><td><?= escapeHtml($record['feedback']) ?: '<span class="muted">None</span>' ?></td><td><a class="button small" href="edit.php?mark_id=<?= (int) $record['mark_id'] ?>">Edit</a></td></tr>
            <?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
