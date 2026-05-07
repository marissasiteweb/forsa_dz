<?php
session_start();
include "db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* جلب العروض */
$result = $conn->query("
    SELECT id, title, company, wilaya, image, created_at, user_id 
    FROM offres 
    WHERE status='approved' AND payment_status='paid'
    ORDER BY created_at DESC
");

$total = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Nos Offres</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f4f7f6;
}

.header{
    background:linear-gradient(135deg,#83b89f,#5fa18b);
    padding:30px 20px;
    text-align:center;
    color:white;
    border-bottom-left-radius:30px;
    border-bottom-right-radius:30px;
}

.count{ font-size:14px; opacity:0.9; }

.search-box{
    margin:20px;
    background:white;
    padding:12px;
    border-radius:15px;
}

.search-box input{
    width:100%;
    border:none;
    outline:none;
}

.offers{ padding:15px; }

.card{
    background:white;
    padding:15px;
    border-radius:20px;
    margin-bottom:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    position:relative;
}

.card img{
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:15px;
}

.title{ font-weight:bold; font-size:18px; }

.company{ color:#777; }

.btn{
    display:inline-block;
    margin-top:10px;
    padding:10px 15px;
    border-radius:10px;
    color:white;
    text-decoration:none;
}

.add-btn{
    position:fixed;
    bottom:20px;
    right:20px;
    width:60px;
    height:60px;
    border-radius:50%;
    background:#83b89f;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size:30px;
}
</style>
</head>

<body>

<div class="header">
    <h1>Nos Offres</h1>
    <div class="count"><?php echo $total; ?> offres disponibles</div>
</div>

<div class="search-box">
    <input type="text" id="search" placeholder="Rechercher...">
</div>

<div class="offers">

<?php while($row = $result->fetch_assoc()){ ?>

<div class="card">

    <img src="uploads/<?php echo $row['image']; ?>">

    <div class="title"><?php echo $row['title']; ?></div>
    <div class="company">
        <?php echo $row['company']; ?> - <?php echo $row['wilaya']; ?>
    </div>

    <a href="offre_details.php?id=<?php echo $row['id']; ?>" 
       class="btn" style="background:#83b89f;">
        Consulter
    </a>

    <!-- 🔥 أزرار التعديل والحذف -->
    <?php if(!empty($row['user_id']) && intval($row['user_id']) === intval($user_id)){ ?>

        <br>

        <a href="edit_offer.php?id=<?php echo $row['id']; ?>" 
           class="btn" style="background:#3498db;">
            ✏️ Modifier
        </a>

        <a href="delete_offer.php?id=<?php echo $row['id']; ?>" 
           class="btn" style="background:#e74c3c;"
           onclick="return confirm('هل تريد حذف هذه العرض؟');">
            🗑 Supprimer
        </a>

    <?php } ?>

</div>

<?php } ?>

</div>

<a href="add_offer.php" class="add-btn">+</a>

<script>
document.getElementById("search").addEventListener("keyup", function(){
    let value = this.value.toLowerCase();
    let cards = document.querySelectorAll(".card");

    cards.forEach(card => {
        card.style.display = card.innerText.toLowerCase().includes(value) 
        ? "block" : "none";
    });
});
</script>

</body>
</html>