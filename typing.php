<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
$typing = intval($_GET['typing']);

$conn->query("UPDATE users SET is_typing=$typing WHERE id=$user_id");
?>