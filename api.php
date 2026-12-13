<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function respond(int $status, $payload): void {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

$db = new mysqli('localhost', 'root', '', 'todo_app');
if ($db->connect_errno) {
    respond(500, ['error' => 'Database connection failed. Check that MySQL is running and import database.sql in phpMyAdmin.']);
}
$db->set_charset('utf8mb4');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$input = [];
if ($method === 'POST') {
    $raw = file_get_contents('php://input');
    $input = json_decode($raw ?: '', true);
    if (!is_array($input)) respond(400, ['error' => 'Send a valid JSON request.']);
}
$action = $method === 'GET' ? ($_GET['action'] ?? 'list') : ($input['action'] ?? '');

if ($method === 'GET' && $action === 'list') {
    $result = $db->query('SELECT id, title, is_done, due_date FROM tasks ORDER BY is_done ASC, (due_date IS NULL) ASC, due_date ASC, id DESC');
    if (!$result) respond(500, ['error' => 'Could not load tasks.']);
    respond(200, $result->fetch_all(MYSQLI_ASSOC));
}
if ($method !== 'POST') respond(405, ['error' => 'Use GET to list tasks or POST to change them.']);

if ($action === 'add') {
    $title = trim((string)($input['title'] ?? ''));
    $dueDate = $input['due_date'] ?? null;
    if ($title === '' || mb_strlen($title) > 255) respond(422, ['error' => 'Enter a task title with 1 to 255 characters.']);
    if ($dueDate !== null && $dueDate !== '') {
        $date = DateTime::createFromFormat('!Y-m-d', (string)$dueDate);
        if (!$date || $date->format('Y-m-d') !== $dueDate) respond(422, ['error' => 'Choose a valid due date.']);
    } else $dueDate = null;
    $stmt = $db->prepare('INSERT INTO tasks (title, due_date) VALUES (?, ?)');
    if (!$stmt) respond(500, ['error' => 'Could not prepare the new task.']);
    $stmt->bind_param('ss', $title, $dueDate);
    if (!$stmt->execute()) respond(500, ['error' => 'Could not save the new task.']);
} elseif ($action === 'toggle' || $action === 'delete') {
    $id = filter_var($input['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (!$id) respond(422, ['error' => 'Choose a valid task.']);
    $sql = $action === 'toggle' ? 'UPDATE tasks SET is_done = 1 - is_done WHERE id = ?' : 'DELETE FROM tasks WHERE id = ?';
    $stmt = $db->prepare($sql);
    if (!$stmt) respond(500, ['error' => 'Could not prepare the task update.']);
    $stmt->bind_param('i', $id);
    if (!$stmt->execute()) respond(500, ['error' => 'Could not update the task.']);
} else {
    respond(400, ['error' => 'Unknown action.']);
}

$result = $db->query('SELECT id, title, is_done, due_date FROM tasks ORDER BY is_done ASC, (due_date IS NULL) ASC, due_date ASC, id DESC');
if (!$result) respond(500, ['error' => 'The task changed but the list could not reload.']);
respond(200, $result->fetch_all(MYSQLI_ASSOC));

