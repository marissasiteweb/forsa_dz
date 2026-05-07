<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$id = $_GET['id'] ?? 0;

/* جلب العرض */
$stmt = $conn->prepare("SELECT * FROM offres WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if(!$row){
    echo "غير مسموح";
    exit;
}

/* update */
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $title = $_POST['title'];
    $company = $_POST['company'];
    $wilaya = $_POST['wilaya'];

    $stmt = $conn->prepare("
        UPDATE offres 
        SET title=?, company=?, wilaya=? 
        WHERE id=? AND user_id=?
    ");
    $stmt->bind_param("sssii", $title, $company, $wilaya, $id, $user_id);
    $stmt->execute();

    header("Location: offres.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Modifier Offre</title>
</head>
<body>

<h2>Modifier Offre</h2>

<form method="POST">
    <input type="text" name="title" value="<?= $row['title'] ?>"><br><br>
    <input type="text" name="company" value="<?= $row['company'] ?>"><br><br>
    <input type="text" name="wilaya" value="<?= $row['wilaya'] ?>"><br><br>

    <button>Modifier</button>
</form>

</body>
</html>