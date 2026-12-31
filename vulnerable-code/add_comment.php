<?php
include 'db.php';

$username = $_POST['username'];
$comment  = $_POST['comment'];

// NOTE: Prepared statements prevent SQLi, but DO NOT stop XSS (DB stores JS as safe text).
$stmt = $conn->prepare("INSERT INTO comments (username, comment) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $comment);
$stmt->execute();

header("Location: index.php");
exit;
?>