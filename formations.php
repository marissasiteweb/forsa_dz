<?php

session_start();
include "db.php";
include "layout.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
/* جلب الفورماسيون المقبولة والمدفوعة فقط */
$result = $conn->query("
    SELECT * FROM formations 
    WHERE status='approved' 
    ORDER BY created_at DESC
");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Formations</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:linear-gradient(135deg,#e6f5f2,#ffffff);
}

/* HEADER */
.header{
    background:linear-gradient(135deg,#83b89f,#5fa18b);
    padding:30px;
    text-align:center;
    color:white;
    border-bottom-left-radius:30px;
    border-bottom-right-radius:30px;
}

/* SEARCH */
.search-box{
    margin:20px;
    background:white;
    padding:12px;
    border-radius:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    display:flex;
}
.search-box input{
    border:none;
    width:100%;
    font-size:16px;
    outline:none;
}

/* CARDS */
.container{
    padding:20px;
}

.card{
    background:white;
    padding:20px;
    border-radius:20px;
    margin-bottom:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    transition:0.3s;
    animation:fadeUp 0.6s ease;
}
.card:hover{
    transform:scale(1.03);
}

.title{
    font-size:20px;
    font-weight:bold;
    color:#333;
}

.info{
    color:#777;
    margin:5px 0;
}

.price{
    color:#5fa18b;
    font-weight:bold;
}

/* BUTTON */
.btn{
    display:inline-block;
    margin-top:10px;
    padding:10px 20px;
    background:#83b89f;
    color:white;
    border-radius:10px;
    text-decoration:none;
}

/* ADD BUTTON */
.add-btn{
    position:fixed;
    bottom:25px;
    right:25px;
    width:60px;
    height:60px;
    border-radius:50%;
    background:#83b89f;
    color:white;
    font-size:30px;
    display:flex;
    justify-content:center;
    align-items:center;
    text-decoration:none;
    box-shadow:0 10px 20px rgba(0,0,0,0.2);
}

/* ANIMATION */
@keyframes fadeUp{
    from{opacity:0; transform:translateY(40px);}
    to{opacity:1; transform:translateY(0);}
}
</style>

</head>
<body>

<!-- HEADER -->
<div class="header">
    <h1>🎓 Nos Formations</h1>
</div>

<!-- SEARCH -->
<div class="search-box">
    🔍 <input type="text" id="search" placeholder="Rechercher formation...">
</div>

<!-- LIST -->
<div class="container" id="list">

<?php if($result->num_rows == 0){ ?>
    <p style="text-align:center;color:#777;">Aucune formation disponible</p>
<?php } ?>

<?php while($row = $result->fetch_assoc()){ ?>

<div class="card">
    <div class="title"><?php echo $row['title']; ?></div>

    <div class="info">📚 Spécialité: <?php echo $row['specialty']; ?></div>
    <div class="info">⏳ Durée: <?php echo $row['duration']; ?></div>

    <div class="price">
        💰 <?php echo ($row['price'] == 0) ? "Gratuit" : $row['price']." DA"; ?>
    </div>

    <a href="formation_details.php?id=<?php echo $row['id']; ?>" class="btn">
        Voir plus
    </a>

    <!-- يظهر غير لصاحب الفورماسيون -->
    <?php if($row['user_id'] == $user_id){ ?>
        <br><br>

        <a href="edit_formation.php?id=<?php echo $row['id']; ?>" class="btn" style="background:#3498db;">
            ✏️ Modifier
        </a>

        <a href="delete_formation.php?id=<?php echo $row['id']; ?>" class="btn" style="background:#e74c3c;" 
           onclick="return confirm('هل تريد الحذف؟');">
            🗑 Supprimer
        </a>
    <?php } ?>

</div>

<?php } ?>



</div>

<!-- ADD BUTTON -->
<a href="nouveau_formation.php" class="add-btn">+</a>

<!-- SEARCH SCRIPT -->
<script>
document.getElementById("search").addEventListener("keyup", function(){
    let value = this.value.toLowerCase();
    let cards = document.querySelectorAll(".card");

    cards.forEach(card => {
        let text = card.innerText.toLowerCase();
        card.style.display = text.includes(value) ? "block" : "none";
    });
});
</script>

</body>
</html>