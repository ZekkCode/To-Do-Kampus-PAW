<?php
require_once __DIR__ . '/auth.php';
if (me()) {
  header('Location: /app/todo_list.php');
} else {
  header('Location: /app/login.php');
}
exit;
