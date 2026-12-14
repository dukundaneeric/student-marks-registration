<?php
declare(strict_types=1);
require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithMessage('error', 'Invalid request method. Please submit the registration form.');
}

$csrfInput = $_POST['csrf_token'] ?? null;
if (!verifyCsrfToken(is_string($csrfInput) ? $csrfInput : null)) {
    redirectWithMessage('error', 'Your form session expired. Please try again.');
}

$registrationInput = $_POST['registration_number'] ?? null;
$studentInput = $_POST['student_name'] ?? null;
$moduleInput = $_POST['module_name'] ?? null;
$assessmentInput = $_POST['assessment_type'] ?? null;
$markRawInput = $_POST['mark'] ?? null;
$feedbackInput = $_POST['feedback'] ?? null;
$registrationNumber = is_string($registrationInput) ? trim($registrationInput) : '';
$studentName = is_string($studentInput) ? trim($studentInput) : '';
$moduleName = is_string($moduleInput) ? trim($moduleInput) : '';
$assessmentType = is_string($assessmentInput) ? $assessmentInput : '';
$markInput = is_string($markRawInput) ? trim($markRawInput) : '';
$feedback = is_string($feedbackInput) ? trim($feedbackInput) : '';
$allowedTypes = ['Quiz', 'Assignment', 'Examination'];

$errors = [];
if ($registrationNumber === '') $errors[] = 'Registration number is required.';
if ($studentName === '') $errors[] = 'Student name is required.';
if ($moduleName === '') $errors[] = 'Module name is required.';
if (!in_array($assessmentType, $allowedTypes, true)) $errors[] = 'Please select a valid assessment type.';
if ($markInput === '' || !is_numeric($markInput)) {
    $errors[] = 'Mark must be a number between 0 and 100.';
} elseif ((float) $markInput < 0 || (float) $markInput > 100) {
    $errors[] = 'Mark must be between 0 and 100 inclusive.';
}

if ($errors !== []) redirectWithMessage('error', implode(' ', $errors));

try {
    $statement = $pdo->prepare('INSERT INTO student_marks (registration_number, student_name, module_name, assessment_type, mark, feedback) VALUES (:registration_number, :student_name, :module_name, :assessment_type, :mark, :feedback)');
    $statement->execute(['registration_number' => $registrationNumber, 'student_name' => $studentName, 'module_name' => $moduleName, 'assessment_type' => $assessmentType, 'mark' => (float) $markInput, 'feedback' => $feedback !== '' ? $feedback : null]);
    redirectWithMessage('success', 'Student mark saved successfully.');
} catch (PDOException $exception) {
    error_log('Could not insert student mark: ' . $exception->getMessage());
    redirectWithMessage('error', 'The mark could not be saved. Please try again.');
}
