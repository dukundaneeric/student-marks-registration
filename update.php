<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirectWithMessage('error', 'Invalid request method.');
$csrfInput = $_POST['csrf_token'] ?? null;
if (!verifyCsrfToken(is_string($csrfInput) ? $csrfInput : null)) redirectWithMessage('error', 'Your form session expired. Please try again.');

$markIdInput = $_POST['mark_id'] ?? '';
$markRawInput = $_POST['mark'] ?? null;
$feedbackInput = $_POST['feedback'] ?? null;
$markInput = is_string($markRawInput) ? trim($markRawInput) : '';
$feedback = is_string($feedbackInput) ? trim($feedbackInput) : '';
if (!is_string($markIdInput) || !ctype_digit($markIdInput) || (int) $markIdInput < 1) redirectWithMessage('error', 'Invalid mark ID.');
$markId = (int) $markIdInput;
if ($markInput === '' || !is_numeric($markInput) || (float) $markInput < 0 || (float) $markInput > 100) redirectWithMessage('error', 'Mark must be a number between 0 and 100 inclusive.');

$exists = $pdo->prepare('SELECT mark_id FROM student_marks WHERE mark_id = :mark_id');
$exists->execute(['mark_id' => $markId]);
if ($exists->fetchColumn() === false) redirectWithMessage('error', 'The selected mark record does not exist.');

try {
    $statement = $pdo->prepare('UPDATE student_marks SET mark = :mark, feedback = :feedback WHERE mark_id = :mark_id');
    $statement->execute(['mark' => (float) $markInput, 'feedback' => $feedback !== '' ? $feedback : null, 'mark_id' => $markId]);
    redirectWithMessage('success', 'Student mark updated successfully.');
} catch (PDOException $exception) {
    error_log('Could not update student mark: ' . $exception->getMessage());
    redirectWithMessage('error', 'The mark could not be updated. Please try again.');
}
