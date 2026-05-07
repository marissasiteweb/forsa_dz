<?php
if(isset($_SESSION['user_id'])){
    $user_id = $_SESSION['user_id'];

    $count = $conn->query("
        SELECT COUNT(*) as c 
        FROM notifications 
        WHERE user_id=$user_id AND is_read=0
    ")->fetch_assoc()['c'];
?>
    <a href="notifications.php">
        🔔 (<?php echo $count; ?>)
    </a>
<?php } ?>