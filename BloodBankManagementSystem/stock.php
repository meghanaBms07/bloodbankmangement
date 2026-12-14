<?php
require_once "config.php";
$filter=$_GET["group"]??"";
$sql="SELECT bb.*,d.donor_name FROM BLOOD_BAG bb JOIN DONATION dn ON dn.donation_id=bb.donation_id JOIN DONOR d ON d.donor_id=dn.donor_id";
$params=[];
if($filter!==""){ $sql.=" WHERE bb.blood_group=?"; $params[]=$filter; }
$sql.=" ORDER BY bb.expiry_date ASC";
$stmt=$pdo->prepare($sql);$stmt->execute($params);$rows=$stmt->fetchAll();
$pageTitle="Blood Stock";require "header.php";
?>
<div class="page-actions"><p>Track blood bags, their status and expiry dates. Expired bags are not counted as available stock on the dashboard.</p></div>
<div class="panel table-panel"><div class="panel-heading"><div><h3>Blood inventory <span class="count"><?=count($rows)?></span></h3><p>Filter the inventory by blood group.</p></div><form class="search-form"><select name="group"><option value="">All groups</option><?php foreach(blood_groups() as $g):?><option value="<?=e($g)?>" <?=$filter===$g?"selected":""?>><?=e($g)?></option><?php endforeach;?></select><button class="button secondary">Filter</button></form></div>
<div class="table-wrap"><table><thead><tr><th>Bag ID</th><th>Donor</th><th>Blood group</th><th>Collection date</th><th>Expiry date</th><th>Volume</th><th>Status</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td>#<?=$r["bag_id"]?></td><td><?=e($r["donor_name"])?></td><td><span class="blood-pill"><?=e($r["blood_group"])?></span></td><td><?=e($r["collection_date"])?></td><td><?=e($r["expiry_date"])?></td><td><?=number_format($r["volume_ml"])?> ml</td><td><?=status_badge($r["status"])?></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="7" class="empty">No blood bags found.</td></tr><?php endif;?>
</tbody></table></div></div>
<?php require "footer.php"; ?>
