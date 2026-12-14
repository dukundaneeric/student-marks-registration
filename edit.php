<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

$markIdInput = $_GET['mark_id'] ?? '';
if (!is_string($markIdInput) || !ctype_digit($markIdInput) || (int) $markIdInput < 1) {
    http_response_code(400);
    exit('Invalid mark ID. Please return to the records page and choose a valid record.');
}
$markId = (int) $markIdInput;
$statement = $pdo->prepare('SELECT mark_id, registration_number, student_name, module_name, assessment_type, mark, feedback FROM student_marks WHERE mark_id = :mark_id');
$statement->execute(['mark_id' => $markId]);
$record = $statement->fetch();
if ($record === false) {
    http_response_code(404);
    exit('The selected mark record could not be found.');
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Student Mark</title><link rel="stylesheet" href="styles.css"></head><body><main class="container"><header class="page-header"><p class="eyebrow">SWE 2304 · Advanced Web Technology</p><h1>Edit Student Mark</h1><p>Update only the mark and feedback for this assessment.</p></header><section class="card"><dl class="record-summary"><dt>Registration number</dt><dd><?= escapeHtml($record['registration_number']) ?></dd><dt>Student name</dt><dd><?= escapeHtml($record['student_name']) ?></dd><dt>Module name</dt><dd><?= escapeHtml($record['module_name']) ?></dd><dt>Assessment type</dt><dd><?= escapeHtml($record['assessment_type']) ?></dd></dl><form method="post" action="update.php" class="marks-form"><input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>"><input type="hidden" name="mark_id" value="<?= $markId ?>"><div class="form-group"><label for="mark">Mark (%)</label><input id="mark" name="mark" type="number" min="0" max="100" step="0.01" value="<?= escapeHtml((string) $record['mark']) ?>" required></div><div class="form-group"><label for="feedback">Feedback <span>(optional)</span></label><textarea id="feedback" name="feedback" rows="5" maxlength="500"><?= escapeHtml($record['feedback']) ?></textarea></div><button class="button primary" type="submit">Save changes</button> <a class="button secondary" href="index.php">Cancel</a></form></section></main></body></html>
