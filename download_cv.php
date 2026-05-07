<?php
require_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;

session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT * FROM users WHERE id=$user_id");
$user = $result->fetch_assoc();

$html = "
<h1>".$user['first_name']." ".$user['last_name']."</h1>
<p>Téléphone: ".$user['phone']."</p>
<p>Adresse: ".$user['address']."</p>

<h3>Compétences</h3>
<p>".$user['skills']."</p>
";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->render();
$dompdf->stream("cv.pdf");
?>