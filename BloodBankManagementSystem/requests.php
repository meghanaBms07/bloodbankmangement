<?php
require_once "config.php";
if(session_status()===PHP_SESSION_NONE)session_start();
if($_SERVER["REQUEST_METHOD"]==="POST"){
 try{
  $status=$_POST["request_status"];
  if(!in_array($status,["PENDING","APPROVED","FULFILLED","REJECTED"],true))throw new Exception("Invalid status.");
  $s=$pdo->prepare("UPDATE BLOOD_REQUEST SET request_status=? WHERE request_id=?");$s->execute([$status,(int)$_POST["request_id"]]);flash("Request status updated.");
 }catch(Throwable $e){flash("Could not update request: ".$e->getMessage(),"error");}
 redirect("requests.php");
}
if(isset($_GET["new"])){
 $hospitals=$pdo->query("SELECT hospital_id,hospital_name FROM HOSPITAL ORDER BY hospital_name")->fetchAll();
}
if($_SERVER["REQUEST_METHOD"]==="GET" && isset($_GET["create"])){
 try{$s=$pdo->prepare("INSERT INTO BLOOD_REQUEST (hospital_id,blood_group,units_requested,request_date,required_by,request_status) VALUES (?,?,?,?,?,'PENDING')");
 $s->execute([(int)$_GET["hospital_id"],$_GET["blood_group"],(int)$_GET["units_requested"],$_GET["request_date"],($_GET["required_by"]??"")?:null]);flash("Blood request created.");}
 catch(Throwable $e){flash("Could not create request. Check the dates and entered values.","error");}
 redirect("requests.php");
}
$rows=$pdo->query("SELECT br.*,h.hospital_name FROM BLOOD_REQUEST br JOIN HOSPITAL h ON h.hospital_id=br.hospital_id ORDER BY br.request_id DESC")->fetchAll();
$hospitals=$pdo->query("SELECT hospital_id,hospital_name FROM HOSPITAL ORDER BY hospital_name")->fetchAll();
$pageTitle="Blood Requests";require "header.php";
?>
<div class="panel form-panel"><div class="panel-heading"><div><h3>Create hospital request</h3><p>Record the blood group and number of units required by a hospital.</p></div></div>
<?php if(!$hospitals):?><p class="empty">Add a hospital before creating a request.</p><?php else:?>
<form method="get" class="form-grid">
<label class="span-2">Hospital *<select name="hospital_id" required><option value="">Select hospital</option><?php foreach($hospitals as $h):?><option value="<?=$h["hospital_id"]?>"><?=e($h["hospital_name"])?></option><?php endforeach;?></select></label>
<label>Blood group *<select name="blood_group" required><option value="">Select group</option><?php foreach(blood_groups() as $g):?><option><?=e($g)?></option><?php endforeach;?></select></label>
<label>Units requested *<input type="number" name="units_requested" min="1" value="1" required></label>
<label>Request date *<input type="date" name="request_date" value="<?=date("Y-m-d")?>" required></label>
<label>Required by<input type="date" name="required_by"></label>
<div class="span-2"><button class="button" name="create" value="1">Create request</button></div>
</form><?php endif;?></div>
<div class="panel table-panel"><div class="panel-heading"><div><h3>Hospital requests <span class="count"><?=count($rows)?></span></h3><p>Update the request status as it is processed.</p></div></div><div class="table-wrap"><table><thead><tr><th>ID</th><th>Hospital</th><th>Group</th><th>Units</th><th>Requested</th><th>Required by</th><th>Status</th><th>Update</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td>#<?=$r["request_id"]?></td><td><?=e($r["hospital_name"])?></td><td><span class="blood-pill"><?=e($r["blood_group"])?></span></td><td><?=$r["units_requested"]?></td><td><?=e($r["request_date"])?></td><td><?=e($r["required_by"])?></td><td><?=status_badge($r["request_status"])?></td><td><form method="post" class="inline-form"><input type="hidden" name="request_id" value="<?=$r["request_id"]?>"><select name="request_status"><?php foreach(["PENDING","APPROVED","FULFILLED","REJECTED"] as $s):?><option <?=$r["request_status"]===$s?"selected":""?>><?=$s?></option><?php endforeach;?></select><button class="button tiny">Save</button></form></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="8" class="empty">No requests found.</td></tr><?php endif;?>
</tbody></table></div></div>
<?php require "footer.php"; ?>
