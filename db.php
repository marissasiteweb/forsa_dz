<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "forsa_dz";

// إنشاء الاتصال
$conn = new mysqli($servername, $username, $password, $dbname);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

function sendNotificationToAll($conn, $sender_id, $message, $link, $title = null, $type = "general"){

    $stmt = $conn->prepare("
        INSERT INTO notifications 
        (user_id, sender_id, message, link, title, type, status, created_at, is_read)
        SELECT id, ?, ?, ?, ?, ?, 'unread', NOW(), 0 FROM users
    ");

    $stmt->bind_param("issss", $sender_id, $message, $link, $title, $type);
    $stmt->execute();
}
?>