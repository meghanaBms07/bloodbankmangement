<?php
require_once "config.php";
if(session_status()===PHP_SESSION_NONE)session_start();
if($_SERVER["REQUEST_METHOD"]==="POST"){
 try{$s=$pdo->prepare("INSERT INTO HOSPITAL (hospital_name,phone,email,address) VALUES (?,?,?,?)");$s->execute([trim($_POST["hospital_name"]),trim($_POST["phone"]),trim($_POST["email"]),trim($_POST["address"])]);flash("Hospital added.");}
 catch(PDOException $e){flash("Could not add hospital. Please check the entered details.","error");}
 redirect("hospitals.php");
}
$rows=$pdo->query("SELECT h.*,COUNT(br.request_id) AS request_count FROM HOSPITAL h LEFT JOIN BLOOD_REQUEST br ON br.hospital_id=h.hospital_id GROUP BY h.hospital_id ORDER BY h.hospital_id DESC")->fetchAll();
$pageTitle="Hospital Management";require "header.php";
?>
<div class="panel form-panel"><div class="panel-heading"><div><h3>Register hospital</h3><p>Add a hospital or medical centre that can request blood.</p></div></div>
<form method="post" class="form-grid"><label>Hospital name *<input name="hospital_name" required maxlength="100"></label><label>Phone<input name="phone" maxlength="15"></label><label>Email<input type="email" name="email" maxlength="100"></label><label>Address<input name="address" maxlength="200"></label><div class="span-2"><button class="button">Save hospital</button></div></form></div>
<div class="panel table-panel"><div class="panel-heading"><div><h3>Registered hospitals</h3><p>Hospital contact details and request count.</p></div></div><div class="table-wrap"><table><thead><tr><th>ID</th><th>Hospital</th><th>Phone</th><th>Email</th><th>Address</th><th>Requests</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><?=$r["hospital_id"]?></td><td><b><?=e($r["hospital_name"])?></b></td><td><?=e($r["phone"])?></td><td><?=e($r["email"])?></td><td><?=e($r["address"])?></td><td><?=$r["request_count"]?></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="6" class="empty">No hospitals registered.</td></tr><?php endif;?>
</tbody></table></div></div>
<?php require "footer.php"; ?>
