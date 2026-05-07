<?php
include "db.php";

$id = $_GET['id'] ?? 0;

$stmt = $conn->prepare("SELECT * FROM formations WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if(!$row){
    die("Formation introuvable");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Détails Formation</title>

<style>
body{font-family:Segoe UI;background:#f4f7f6;margin:0;}
.header{background:linear-gradient(135deg,#83b89f,#5fa18b);padding:20px;color:white;}
.card{margin:20px;background:white;padding:20px;border-radius:20px;}
.title{font-size:22px;font-weight:bold;}
.actions{margin-top:20px;display:flex;gap:10px;}
.btn{flex:1;padding:12px;text-align:center;border-radius:10px;background:#83b89f;color:white;text-decoration:none;}
</style>

</head>
<body>

<div class="header">
    <h2>Détails Formation</h2>
</div>

<div class="card">
    <div class="title"><?php echo $row['title']; ?></div>

    <p>📚 <?php echo $row['specialty']; ?></p>
    <p>⏳ <?php echo $row['duration']; ?></p>
    <p>💰 <?php echo ($row['price']==0) ? "Gratuit" : $row['price']." DA"; ?></p>

    <div class="actions">
        <a href="tel:0555555555" class="btn">📞 Appeler</a>
        <a href="https://t.me/" class="btn">💬 Telegram</a>
    </div>
</div>

</body>
</html>