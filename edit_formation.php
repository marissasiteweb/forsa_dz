<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
$id = $_GET['id'];

// نجيب الفورماسيون
$stmt = $conn->prepare("SELECT * FROM formations WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if(!$row){
    echo "غير مسموح";
    exit;
}

// تحديث
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $title = $_POST['title'];
    $specialty = $_POST['specialty'];
    $duration = $_POST['duration'];
    $price = $_POST['price'];

    $stmt = $conn->prepare("
        UPDATE formations 
        SET title=?, specialty=?, duration=?, price=? 
        WHERE id=? AND user_id=?
    ");
    $stmt->bind_param("sssiii", $title, $specialty, $duration, $price, $id, $user_id);
    $stmt->execute();

    header("Location: formations.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Modifier Formation</title>
</head>
<body>

<h2>Modifier Formation</h2>

<form method="POST">
    <input type="text" name="title" value="<?php echo $row['title']; ?>"><br><br>
    <input type="text" name="specialty" value="<?php echo $row['specialty']; ?>"><br><br>
    <input type="text" name="duration" value="<?php echo $row['duration']; ?>"><br><br>
    <input type="number" name="price" value="<?php echo $row['price']; ?>"><br><br>

    <button type="submit">Modifier</button>
</form>

</body>
</html>