<?php
$conn = new mysqli('localhost', 'root', '', 'todo_app');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if ($conn->query("ALTER TABLE tasks DROP COLUMN status")) {
    echo "Success: Column status dropped!";
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
