<?php
session_start();
include "db.php";

$user_id=$_SESSION['user_id'];
$other_id=$_POST['user_id'];
$msg=$_POST['message'];

if($msg!=""){

$conn->query("INSERT INTO messages(sender_id,receiver_id,message,type) 
VALUES($user_id,$other_id,'$msg','text')");

$conn->query("INSERT INTO notifications(user_id,sender_id,message,type,is_read,created_at)
VALUES($other_id,$user_id,'$msg','message',0,NOW())");
}
?>