<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];

if(isset($_POST['update'])){
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $skills = $_POST['skills'];
    $education = $_POST['education'];
    $experience = $_POST['experience'];

    $stmt=$conn->prepare("
    UPDATE users SET 
    phone=?, address=?, skills=?, education=?, experience=? 
    WHERE id=?
    ");

    $stmt->bind_param("sssssi",
    $phone,$address,$skills,$education,$experience,$user_id);

    $stmt->execute();

    header("Location: cv.php");
}

$result = $conn->query("SELECT * FROM users WHERE id=$user_id");
$user = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Edit CV</title>

<style>
body{font-family:'Segoe UI';background:#f4f7f6;padding:20px;}

form{
background:white;
padding:20px;
border-radius:15px;
max-width:600px;
margin:auto;
}

input,textarea{
width:100%;
padding:10px;
margin-bottom:10px;
border-radius:8px;
border:1px solid #ccc;
}

button{
background:#83b89f;
color:white;
padding:12px;
border:none;
border-radius:10px;
width:100%;
}
</style>
</head>

<body>

<form method="POST">

<input name="phone" value="<?= $user['phone'] ?>" placeholder="Téléphone">
<input name="address" value="<?= $user['address'] ?>" placeholder="Adresse">

<textarea name="skills"><?= $user['skills'] ?></textarea>
<textarea name="education"><?= $user['education'] ?></textarea>
<textarea name="experience"><?= $user['experience'] ?></textarea>

<button name="update">💾 Sauvegarder</button>

</form>

</body>
</html>