<?php
session_start();
include "db.php";

$user_id=$_SESSION['user_id'];
$other_id=$_GET['user_id'];

$res=$conn->query("
SELECT * FROM messages 
WHERE (sender_id=$user_id AND receiver_id=$other_id)
OR (sender_id=$other_id AND receiver_id=$user_id)
ORDER BY id ASC
");

while($m=$res->fetch_assoc()){

$class=$m['sender_id']==$user_id?"sent":"received";

if($m['type']=="image"){
echo "<div class='msg $class'><img src='uploads/".$m['file']."' style='max-width:200px'></div>";
}
else if($m['type']=="audio"){
echo "<div class='msg $class'><audio controls src='uploads/".$m['file']."'></audio></div>";
}
else{
echo "<div class='msg $class'>".$m['message']."</div>";
}

}
?>