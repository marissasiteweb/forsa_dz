<?php

session_start();
include "db.php";


if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* جلب المستخدم */
$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

/* صورة افتراضية */
$profileImage = !empty($user['profile_image']) 
    ? "uploads/".$user['profile_image'] 
    : "uploads/default.png";

/* رفع الصورة */
if(isset($_POST['upload_image'])){

    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){

        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

        $imageName = "profile_".$user_id."_".time().".".$ext;

        $tmp = $_FILES['image']['tmp_name'];

        if(!is_dir("uploads")){
            mkdir("uploads",0777,true);
        }

        move_uploaded_file($tmp, "uploads/".$imageName);

        $stmt = $conn->prepare("
            UPDATE users 
            SET profile_image=? 
            WHERE id=?
        ");

        $stmt->bind_param("si", $imageName, $user_id);
        $stmt->execute();

        header("Location: profile.php");
        exit();
    }
}

/* تغيير كلمة السر */
if(isset($_POST['change_password'])){

    $newpass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
        UPDATE users 
        SET password=? 
        WHERE id=?
    ");

    $stmt->bind_param("si", $newpass, $user_id);
    $stmt->execute();
}

/* CV */
if(isset($_POST['save_cv'])){

    $stmt = $conn->prepare("
        UPDATE users SET 
        phone=?, address=?, skills=?, education=?, experience=?
        WHERE id=?
    ");

    $stmt->bind_param(
        "sssssi",
        $_POST['phone'],
        $_POST['address'],
        $_POST['skills'],
        $_POST['education'],
        $_POST['experience'],
        $user_id
    );

    $stmt->execute();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Profile</title>

<style>
body{
    font-family:Arial;
    background:#f4f9f8;
    padding:40px;
}

.container{
    max-width:800px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    text-align:center;
}

img{
    width:130px;
    height:130px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid #83b89f;
    margin-bottom:10px;
}

input,textarea{
    width:100%;
    padding:10px;
    margin:8px 0;
    border-radius:8px;
    border:1px solid #ccc;
}

button{
    background:#83b89f;
    color:white;
    padding:10px 20px;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

button:hover{
    background:#5fa18b;
}

.section{
    margin-top:30px;
}body.dark{
    background:#121212 !important;
    color:white !important;
}

body.dark .card,
body.dark .container,
body.dark .chat,
body.dark .section,
body.dark .header{
    background:#1e1e1e !important;
    color:white !important;
}

body.dark input,
body.dark textarea{
    background:#2a2a2a;
    color:white;
    border:1px solid #444;
}

body.dark button{
    background:#5fa18b;
    color:white;
}

body.dark a{
    color:#9be7c4;
}
</style>
</head>

<body>

<div class="container">

<h2>Profil</h2>

<!-- الصورة -->
<img id="previewImg" src="<?= $profileImage ?>">

<!-- رفع الصورة -->
<form method="POST" enctype="multipart/form-data">

    <input type="file" name="image" onchange="previewFile(this)" required>

    <button type="submit" name="upload_image">
        Changer Image
    </button>

</form>

<!-- password -->
<div class="section">
<h3>Changer mot de passe</h3>

<form method="POST">
    <input type="password" name="new_password" required>
    <button name="change_password">Modifier</button>
</form>
</div>

<!-- CV -->
<div class="section">
<h3>CV</h3>

<form method="POST">

    <input type="text" name="phone" value="<?= $user['phone'] ?? '' ?>" placeholder="Téléphone">
    <input type="text" name="address" value="<?= $user['address'] ?? '' ?>" placeholder="Adresse">

    <textarea name="skills" placeholder="Compétences"><?= $user['skills'] ?? '' ?></textarea>
    <textarea name="education" placeholder="Education"><?= $user['education'] ?? '' ?></textarea>
    <textarea name="experience" placeholder="Expérience"><?= $user['experience'] ?? '' ?></textarea>

    <button name="save_cv">Enregistrer</button>

</form>
</div>

</div>

<!-- preview image -->
<script>
function previewFile(input){
    let file = input.files[0];
    if(file){
        let reader = new FileReader();

        reader.onload = function(e){
            document.getElementById("previewImg").src = e.target.result;
        }

        reader.readAsDataURL(file);
    }
}
</script>

</body>
</html>