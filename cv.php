<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM users WHERE id=$user_id");
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Mon CV</title>

<style>
body{margin:0;font-family:'Segoe UI';background:#f4f7f6;}

.header{
background:linear-gradient(135deg,#83b89f,#5fa18b);
color:white;
padding:30px;
text-align:center;
border-bottom-left-radius:30px;
border-bottom-right-radius:30px;
}

.cv{
max-width:700px;
margin:30px auto;
background:white;
padding:25px;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

h1{color:#83b89f;}

.section{margin-top:20px;}

.btn{
display:block;
padding:12px;
text-align:center;
border-radius:12px;
color:white;
text-decoration:none;
margin-top:10px;
font-weight:bold;
}

.edit{background:#83b89f;}
.pdf{background:#5fa18b;}

</style>
</head>

<body>

<div class="header">
<h2>Mon CV</h2>
</div>

<div class="cv">

<h1><?= $user['first_name']." ".$user['last_name'] ?></h1>

<p><b>📞 Téléphone:</b> <?= $user['phone'] ?></p>
<p><b>📍 Adresse:</b> <?= $user['address'] ?></p>

<div class="section">
<h3>💡 Compétences</h3>
<p><?= $user['skills'] ?></p>
</div>

<div class="section">
<h3>🎓 Education</h3>
<p><?= $user['education'] ?></p>
</div>

<div class="section">
<h3>💼 Expérience</h3>
<p><?= $user['experience'] ?></p>
</div>

<a href="edit_cv.php" class="btn edit">✏️ Modifier CV</a>


</div>

</body>
</html>