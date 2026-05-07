<?php
session_start();
include "db.php";


if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$showPayment = false;
$paid = false;
$offre_id = 0;

// عند إضافة العرض
if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $company = $_POST['company'];
    $wilaya = $_POST['wilaya'];
    $phone = $_POST['phone'];
    $price = 20000;

    // رفع الصورة
    $imageName = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmpName, "uploads/".$imageName);

    $status = "pending";
    $payment_status = "unpaid";

    $stmt = $conn->prepare("
        INSERT INTO offres 
        (user_id, title, description, company, wilaya, phone, image, price, status, payment_status)
        VALUES (?,?,?,?,?,?,?,?,?,?)
    ");

    $stmt->bind_param(
        "isssssssss",
        $user_id,
        $title,
        $description,
        $company,
        $wilaya,
        $phone,
        $imageName,
        $price,
        $status,
        $payment_status
    );

    $stmt->execute();
    $offre_id = $conn->insert_id;

    // نخزن id في session باش يبقى بعد POST
    $_SESSION['offre_id'] = $offre_id;

    $showPayment = true;
}



/* تأكيد الدفع */
if(isset($_POST['confirm_payment'])){

    if(isset($_SESSION['offre_id'])){

        $offre_id = $_SESSION['offre_id'];

        /* تحديث الدفع */
        $stmt = $conn->prepare("
            UPDATE offres 
            SET payment_status='paid' 
            WHERE id=?
        ");

        $stmt->bind_param("i", $offre_id);
        $stmt->execute();

        /* جلب معلومات الأوفر */
        $offer = $conn->query("
            SELECT title 
            FROM offres 
            WHERE id=$offre_id
        ")->fetch_assoc();

        $title_offer = $offer['title'];

        /* جلب جميع المستخدمين */
        $users = $conn->query("
            SELECT id FROM users 
            WHERE id != $user_id
        ");

        /* إرسال notification للجميع */
        while($u = $users->fetch_assoc()){

            $receiver = $u['id'];

            $message = "📢 Nouvelle offre ajoutée";
            $type = "offer";
            $status = "unread";
            $is_read = 0;

            $link = "offre_details.php?id=".$offre_id;

            $stmtNotif = $conn->prepare("
                INSERT INTO notifications
                (user_id, sender_id, message, type, status, created_at, is_read, link, title)
                VALUES(?,?,?,?,?,NOW(),?,?,?)
            ");

            $stmtNotif->bind_param(
                "iisssiss",
                $receiver,
                $user_id,
                $message,
                $type,
                $status,
                $is_read,
                $link,
                $title_offer
            );

            $stmtNotif->execute();
        }

        $paid = true;

        unset($_SESSION['offre_id']);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Ajouter Offre</title>

<style>
body{font-family:'Segoe UI',sans-serif;background:#e6f5f2;color:#222;padding:50px;}
h2{color:#83b89f}
form{
    background:white;
    padding:20px;
    border-radius:15px;
}
input, textarea{
    width:100%;
    margin-bottom:10px;
    padding:10px;
    border-radius:8px;
    border:1px solid #ccc;
}
button{
    padding:12px;
    background:#83b89f;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
}

/* POPUP */
.popup{
    position:fixed;
    top:0;left:0;
    width:100%;height:100%;
    background:rgba(0,0,0,0.6);
    display:flex;
    justify-content:center;
    align-items:center;
}
.box{
    background:white;
    padding:30px;
    border-radius:20px;
    text-align:center;
}
.pay{
    background:#5fa18b;
    margin-top:15px;
}
</style>
</head>
<body>

<h2>Ajouter une offre</h2>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Titre" required>
    <textarea name="description" placeholder="Description" required></textarea>
    <input type="text" name="company" placeholder="Entreprise" required>
    <input type="text" name="wilaya" placeholder="Wilaya" required>
    <input type="text" name="phone" placeholder="phone" required>
    <input type="file" name="image" required>
    <button name="submit">Ajouter</button>
</form>

<!-- 💳 PAYMENT POPUP -->
<?php if($showPayment && !$paid){ ?>
<div class="popup">
    <div class="box">
        <h3>💳 Paiement via BaridiMob</h3>
        <p>Vous devez payer <b>20000 DA</b></p>

        <p>Numéro: <b>1234-5678-9012</b></p>

        <img src="baridimob_qr.png" style="width:130px;margin:10px 0;">

        <form method="POST">
            <button name="confirm_payment" class="pay">✔ Confirmer paiement</button>
        </form>
    </div>
</div>
<?php } ?>

<!-- ✅ SUCCESS -->
<?php if($paid){ ?>
<div class="popup">
    <div class="box">
        <h3 style="color:green;">✅ Paiement réussi</h3>
        <p>Votre offre est en attente de validation Admin</p>
    </div>
</div>
<?php } ?>

</body>
</html>