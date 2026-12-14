<?php
require_once "config.php";
if(session_status()===PHP_SESSION_NONE)session_start();
if($_SERVER["REQUEST_METHOD"]==="POST"){
 try{
  $pdo->beginTransaction();
  $bagId=(int)$_POST["bag_id"];$requestId=(int)$_POST["request_id"];
  $bag=$pdo->prepare("SELECT blood_group,status,expiry_date FROM BLOOD_BAG WHERE bag_id=? FOR UPDATE");$bag->execute([$bagId]);$b=$bag->fetch();
  $req=$pdo->prepare("SELECT blood_group,request_status FROM BLOOD_REQUEST WHERE request_id=?");$req->execute([$requestId]);$r=$req->fetch();
  if(!$b||!$r)throw new Exception("Select a valid request and blood bag.");
  if($b["status"]!=="AVAILABLE"||$b["expiry_date"]<date("Y-m-d"))throw new Exception("The selected bag is not available or has expired.");
  if($b["blood_group"]!==$r["blood_group"])throw new Exception("Blood group of the bag must match the request.");
  $ins=$pdo->prepare("INSERT INTO BLOOD_ISSUE (request_id,bag_id,issue_date,issued_by) VALUES (?,?,?,?)");
  $ins->execute([$requestId,$bagId,$_POST["issue_date"],trim($_POST["issued_by"])]);
  $upd=$pdo->prepare("UPDATE BLOOD_BAG SET status='ISSUED' WHERE bag_id=?");$upd->execute([$bagId]);
  $pdo->commit();flash("Blood bag issued and stock status updated.");
 }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();flash("Issue not recorded: ".$e->getMessage(),"error");}
 redirect("issues.php");
}
$requests=$pdo->query("SELECT br.request_id,br.blood_group,h.hospital_name FROM BLOOD_REQUEST br JOIN HOSPITAL h ON h.hospital_id=br.hospital_id WHERE br.request_status IN ('PENDING','APPROVED') ORDER BY br.request_id DESC")->fetchAll();
$bags=$pdo->query("SELECT bag_id,blood_group,expiry_date FROM BLOOD_BAG WHERE status='AVAILABLE' AND expiry_date>=CURRENT_DATE() ORDER BY expiry_date")->fetchAll();
$rows=$pdo->query("SELECT bi.*,h.hospital_name,bb.blood_group,bb.volume_ml FROM BLOOD_ISSUE bi JOIN BLOOD_REQUEST br ON br.request_id=bi.request_id JOIN HOSPITAL h ON h.hospital_id=br.hospital_id JOIN BLOOD_BAG bb ON bb.bag_id=bi.bag_id ORDER BY bi.issue_id DESC")->fetchAll();
$pageTitle="Blood Issues";require "header.php";
?>
<div class="panel form-panel"><div class="panel-heading"><div><h3>Issue a blood bag</h3><p>The bag blood group must match the selected request.</p></div></div>
<?php if(!$requests||!$bags):?><p class="empty">You need at least one pending/approved request and one available, non-expired bag to record an issue.</p><?php else:?>
<form method="post" class="form-grid">
<label class="span-2">Hospital request *<select name="request_id" required><option value="">Select request</option><?php foreach($requests as $r):?><option value="<?=$r["request_id"]?>">#<?=$r["request_id"]?> · <?=e($r["hospital_name"])?> · <?=e($r["blood_group"])?></option><?php endforeach;?></select></label>
<label class="span-2">Available blood bag *<select name="bag_id" required><option value="">Select bag</option><?php foreach($bags as $b):?><option value="<?=$b["bag_id"]?>">Bag #<?=$b["bag_id"]?> · <?=e($b["blood_group"])?> · expires <?=e($b["expiry_date"])?></option><?php endforeach;?></select></label>
<label>Issue date *<input type="date" name="issue_date" value="<?=date("Y-m-d")?>" required></label><label>Issued by<input name="issued_by" value="Admin Staff" maxlength="100"></label>
<div class="span-2"><button class="button">Record issue</button></div></form><?php endif;?></div>
<div class="panel table-panel"><div class="panel-heading"><div><h3>Issue history</h3><p>Blood bags already issued to hospitals.</p></div></div><div class="table-wrap"><table><thead><tr><th>Issue ID</th><th>Hospital</th><th>Request</th><th>Bag</th><th>Blood group</th><th>Volume</th><th>Issue date</th><th>Issued by</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><?=$r["issue_id"]?></td><td><?=e($r["hospital_name"])?></td><td>#<?=$r["request_id"]?></td><td>#<?=$r["bag_id"]?></td><td><span class="blood-pill"><?=e($r["blood_group"])?></span></td><td><?=$r["volume_ml"]?> ml</td><td><?=e($r["issue_date"])?></td><td><?=e($r["issued_by"])?></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="8" class="empty">No issue records found.</td></tr><?php endif;?>
</tbody></table></div></div>
<?php require "footer.php"; ?>
