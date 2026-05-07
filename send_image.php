<?php
session_start();
include "db.php";

$user_id=$_SESSION['user_id'];
$other_id=$_POST['user_id'];

$name=$_FILES['image']['name'];
$tmp=$_FILES['image']['tmp_name'];

move_uploaded_file($tmp,"uploads/".$name);

$conn->query("INSERT INTO messages(sender_id,receiver_id,message,type,file)
VALUES($user_id,$other_id,'','image','$name')");
?>