<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'] ?? 0;

/* إضافة بروفيل */
if(isset($_POST['add']) && $user_id){

    $first = htmlspecialchars($_POST['first_name']);
    $last = htmlspecialchars($_POST['last_name']);
    $desc = htmlspecialchars($_POST['description']);
    $skills = htmlspecialchars($_POST['skills']);
    $edu = htmlspecialchars($_POST['education']);
    $phone = htmlspecialchars($_POST['phone']);
    $wilaya = htmlspecialchars($_POST['wilaya']);

    $img = "";

    if(!empty($_FILES['image']['name'])){
        $allowed = ['jpg','jpeg','png'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if(in_array($ext,$allowed)){
            $img = time()."_".$_FILES['image']['name'];
            move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$img);
        }
    }

    $stmt = $conn->prepare("INSERT INTO demandeurs(user_id,first_name,last_name,description,skills,education,phone,wilaya,image) VALUES(?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("issssssss",$user_id,$first,$last,$desc,$skills,$edu,$phone,$wilaya,$img);
    $stmt->execute();
}

/* البحث */
$search = $_GET['search'] ?? "";

if($search){
    $like = "%$search%";
    $stmt = $conn->prepare("SELECT * FROM demandeurs 
    WHERE first_name LIKE ? OR last_name LIKE ? OR skills LIKE ? OR wilaya LIKE ?
    ORDER BY id DESC");
    $stmt->bind_param("ssss",$like,$like,$like,$like);
    $stmt->execute();
    $result = $stmt->get_result();
}else{
    $result = $conn->query("SELECT * FROM demandeurs ORDER BY id DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Demandeurs</title>

<style>
body{
    font-family:Segoe UI;
    background:#f4f7f6;
    margin:0;
}

/* HEADER */
.header{
    background:#83b89f;
    padding:15px;
    text-align:center;
    color:white;
}

/* SEARCH */
.search{
    padding:15px;
    text-align:center;
}
.search input{
    width:80%;
    padding:12px;
    border-radius:25px;
    border:1px solid #ccc;
}

/* ADD BUTTON */
.add-btn{
    position:fixed;
    bottom:20px;
    right:20px;
    background:#83b89f;
    color:white;
    width:60px;
    height:60px;
    border-radius:50%;
    font-size:30px;
    text-align:center;
    line-height:60px;
    cursor:pointer;
}

/* FORM */
.form{
    display:none;
    background:white;
    padding:20px;
    margin:20px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.form input, .form textarea{
    width:100%;
    padding:10px;
    margin-bottom:10px;
    border-radius:10px;
    border:1px solid #ccc;
}

/* CARDS */
.card{
    background:white;
    margin:15px;
    padding:15px;
    border-radius:15px;
    display:flex;
    gap:15px;
    align-items:flex-start;
    box-shadow:0 4px 10px rgba(0,0,0,0.05);
    transition:0.3s;
}
.card:hover{
    transform:translateY(-3px);
}

.card img{
    width:70px;
    height:70px;
    border-radius:50%;
    object-fit:cover;
}

.name{
    font-weight:bold;
    font-size:16px;
}

.desc{
    color:#555;
    font-size:14px;
    margin:5px 0;
}

.btn{
    display:inline-block;
    margin-top:5px;
    background:#83b89f;
    color:white;
    padding:8px 15px;
    border-radius:20px;
    text-decoration:none;
    font-size:14px;
}
</style>

</head>

<body>

<div class="header">
<h2>Demandeurs</h2>
</div>

<!-- SEARCH -->
<form class="search" method="GET">
<input type="text" name="search" placeholder="Rechercher..." value="<?php echo htmlspecialchars($search); ?>">
</form>

<!-- FORM -->
<div class="form" id="formBox">
<form method="POST" enctype="multipart/form-data">
<input type="text" name="first_name" placeholder="Nom" required>
<input type="text" name="last_name" placeholder="Prénom" required>
<textarea name="description" placeholder="Description"></textarea>
<input type="text" name="skills" placeholder="Compétences">
<input type="text" name="education" placeholder="Formation">
<input type="text" name="phone" placeholder="Téléphone">
<input type="text" name="wilaya" placeholder="Wilaya">
<input type="file" name="image">
<button name="add">Ajouter</button>
</form>
</div>

<!-- ADD BUTTON -->
<div class="add-btn" onclick="toggleForm()">+</div>

<!-- LIST -->
<?php while($row = $result->fetch_assoc()){ ?>
<div class="card">

<img src="uploads/<?php echo $row['image'] ?: 'default.png'; ?>">

<div>
<div class="name"><?php echo $row['first_name']." ".$row['last_name']; ?></div>

<div class="desc"><?php echo $row['description']; ?></div>

<div>💼 <?php echo $row['skills']; ?></div>
<div>📍 <?php echo $row['wilaya']; ?></div>

<a href="chat.php?user_id=<?php echo $row['user_id']; ?>" class="btn">💬 Message</a>
</div>

</div>
<?php } ?>

<script>
function toggleForm(){
    let f = document.getElementById("formBox");
    f.style.display = (f.style.display == "block") ? "none" : "block";
}
</script>

</body>
</html>