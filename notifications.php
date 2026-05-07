<?php
session_start();
include "db.php";


$user_id = $_SESSION['user_id'];

$type = $_GET['type'] ?? 'all';

/* QUERY */
if($type == 'all'){
    $stmt = $conn->prepare("
        SELECT n.*, u.first_name, u.last_name, u.profile_image
        FROM notifications n
        LEFT JOIN users u ON u.id = n.sender_id
        WHERE n.user_id = ?
        ORDER BY n.created_at DESC
    ");
    $stmt->bind_param("i",$user_id);
}
else{
    $stmt = $conn->prepare("
        SELECT n.*, u.first_name, u.last_name, u.profile_image
        FROM notifications n
        LEFT JOIN users u ON u.id = n.sender_id
        WHERE n.user_id = ? AND n.type = ?
        ORDER BY n.created_at DESC
    ");
    $stmt->bind_param("is",$user_id,$type);
}

$stmt->execute();
$result = $stmt->get_result();

/* count */
$count = $conn->query("
SELECT COUNT(*) as total 
FROM notifications 
WHERE user_id=$user_id AND is_read=0
")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Notifications</title>

<style>
body{font-family:Arial;background:#f5f7f6;margin:0;}

.header{
background:#5fa18b;
color:white;
padding:15px;
display:flex;
justify-content:space-between;
}

.badge{background:red;padding:5px 10px;border-radius:50%;}

.tabs{
display:flex;
gap:10px;
padding:10px;
background:white;
}

.tab{
padding:8px 12px;
background:#eee;
border-radius:20px;
text-decoration:none;
color:black;
}

.active{background:#5fa18b;color:white;}

.card{
background:white;
margin:10px;
padding:12px;
border-radius:10px;
display:flex;
gap:10px;
}

.unread{border-left:5px solid #5fa18b;}

img{width:50px;height:50px;border-radius:50%;}
</style>
</head>

<body>

<div class="header">
<h3>🔔 Notifications</h3>
<div class="badge"><?= $count['total'] ?></div>
</div>

<!-- TABS -->
<div class="tabs">
<a class="tab <?= $type=='all'?'active':'' ?>" href="?type=all">All</a>
<a class="tab <?= $type=='offer'?'active':'' ?>" href="?type=offer">Offers</a>
<a class="tab <?= $type=='formation'?'active':'' ?>" href="?type=formation">Formations</a>
<a class="tab <?= $type=='message'?'active':'' ?>" href="?type=message">Messages</a>
</div>

<!-- LIST -->
<?php while($n=$result->fetch_assoc()){ ?>

<?php
if($n['type']=='offer'){
    $link = "offres.php?id=".$n['offer_id'];
}
elseif($n['type']=='formation'){
    $link = "formations.php?id=".$n['formation_id'];
}
else{
    $link = "chat.php?user_id=".$n['sender_id'];
}
?>

<a href="<?= $link ?>" style="text-decoration:none;color:black;">
<div class="card <?= $n['is_read']==0?'unread':'' ?>">

<img src="uploads/<?= $n['profile_image'] ?? 'default.png' ?>">

<div>

<b><?= $n['first_name']." ".$n['last_name'] ?></b><br>

<?= $n['message'] ?><br>

<?php if($n['title']){ ?>
<small><?= $n['title'] ?></small>
<?php } ?>

</div>

</div>
</a>

<?php } ?>

</body>
</html>