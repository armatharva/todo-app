<?php
header('Content-Type: application/json');

$db = new mysqli('localhost', 'root', '', 'todo_app');
if ($db->connect_error) {
  http_response_code(500);
  echo json_encode(['error' => 'DB connection failed']);
  exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? 'list';

if ($action === 'add') {
  $stmt = $db->prepare('INSERT INTO tasks (title) VALUES (?)');
  $stmt->bind_param('s', $_POST['title']);
  $stmt->execute();
} elseif ($action === 'toggle') {
  $stmt = $db->prepare('UPDATE tasks SET is_done = 1 - is_done WHERE id = ?');
  $stmt->bind_param('i', $_POST['id']);
  $stmt->execute();
} elseif ($action === 'delete') {
  $stmt = $db->prepare('DELETE FROM tasks WHERE id = ?');
  $stmt->bind_param('i', $_POST['id']);
  $stmt->execute();
}

$result = $db->query('SELECT id, title, is_done FROM tasks ORDER BY id DESC');
echo json_encode($result->fetch_all(MYSQLI_ASSOC));