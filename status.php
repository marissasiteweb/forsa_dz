<?php
include "db.php";

$id = intval($_GET['user_id']);

$res = $conn->query("SELECT is_typing,last_seen FROM users WHERE id=$id");
$row = $res->fetch_assoc();

if($row['is_typing']==1){
 echo "✍️ typing...";
}else{
 echo "🟢 online";
}
?>