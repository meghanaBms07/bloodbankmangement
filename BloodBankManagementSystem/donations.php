<?php
require_once "config.php";
if (session_status() === PHP_SESSION_NONE) session_start();
if ($_SERVER["REQUEST_METHOD"]==="POST") {
 try {
  $pdo->beginTransaction();
  $donor=$pdo->prepare("SELECT blood_group FROM DONOR WHERE donor_id=?"); $donor->execute([(int)$_POST["donor_id"]]); $blood=$donor->fetchColumn();
  if (!$blood) throw new Exception("Please select a valid donor.");
  $date=$_POST["donation_date"]; $expiry=$_POST["expiry_date"];
  if ($expiry <= $date) throw new Exception("Expiry date must be later than collection date.");
  $ins=$pdo->prepare("INSERT INTO DONATION (donor_id,donation_date,quantity_ml,remarks) VALUES (?,?,?,?)");
  $ins->execute([(int)$_POST["donor_id"],$date,(int)$_POST["quantity_ml"],trim($_POST["remarks"])]);
  $donationId=(int)$pdo->lastInsertId();
  $bag=$pdo->prepare("INSERT INTO BLOOD_BAG (donation_id,blood_group,collection_date,expiry_date,volume_ml,status) VALUES (?,?,?,?,?,'AVAILABLE')");
  $bag->execute([$donationId,$blood,$date,$expiry,(int)$_POST["quantity_ml"]]);
  $pdo->commit(); flash("Donation recorded and a blood bag was added to stock.");
 } catch(Throwable $e) { if($pdo->inTransaction()) $pdo->rollBack(); flash("Donation not saved: ".$e->getMessage(),"error"); }
 redirect("donations.php");
}
$donors=$pdo->query("SELECT donor_id,donor_name,blood_group FROM DONOR ORDER BY donor_name")->fetchAll();
$rows=$pdo->query("SELECT dn.*,d.donor_name,d.blood_group FROM DONATION dn JOIN DONOR d ON d.donor_id=dn.donor_id ORDER BY dn.donation_id DESC")->fetchAll();
$pageTitle="Donation Management"; require "header.php";
?>
<div class="page-actions"><p>Record a donation. The system creates a matching blood bag automatically.</p></div>
<div class="panel form-panel"><div class="panel-heading"><div><h3>Record new donation</h3><p>Select the donor; their blood group will be used for the stock bag.</p></div></div>
<?php if(!$donors):?><p class="empty">Register a donor before recording a donation.</p><?php else:?>
<form method="post" class="form-grid">
<label class="span-2">Donor *<select name="donor_id" required><option value="">Select donor</option><?php foreach($donors as $d):?><option value="<?=$d["donor_id"]?>"><?=e($d["donor_name"])?> — <?=e($d["blood_group"])?></option><?php endforeach;?></select></label>
<label>Donation date *<input type="date" name="donation_date" value="<?=date("Y-m-d")?>" required></label>
<label>Quantity (ml) *<input type="number" name="quantity_ml" min="1" value="450" required></label>
<label>Blood bag expiry date *<input type="date" name="expiry_date" required></label>
<label>Remarks<input name="remarks" maxlength="200"></label>
<div class="span-2"><button class="button">Save donation & create bag</button></div>
</form><?php endif;?></div>
<div class="panel table-panel"><div class="panel-heading"><div><h3>Donation history</h3><p>Donations recorded in the database.</p></div></div><div class="table-wrap"><table><thead><tr><th>ID</th><th>Donor</th><th>Blood group</th><th>Date</th><th>Quantity</th><th>Remarks</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><?=$r["donation_id"]?></td><td><?=e($r["donor_name"])?></td><td><span class="blood-pill"><?=e($r["blood_group"])?></span></td><td><?=e($r["donation_date"])?></td><td><?=number_format($r["quantity_ml"])?> ml</td><td><?=e($r["remarks"])?></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="6" class="empty">No donations found.</td></tr><?php endif;?>
</tbody></table></div></div>
<?php require "footer.php"; ?>
