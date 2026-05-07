<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
$id = $_GET['id'];

// حماية: يحذف غير صاحب الفورماسيون
$stmt = $conn->prepare("DELETE FROM formations WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();

header("Location: formations.php");
exit;
?>