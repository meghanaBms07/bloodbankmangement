<?php
require_once "config.php";
$q=trim($_GET["q"]??"");
$sql="SELECT * FROM BLOOD_BANK_DIRECTORY";$params=[];
if($q!==""){$sql.=" WHERE bank_name LIKE ? OR city LIKE ? OR district LIKE ? OR state LIKE ? OR blood_group LIKE ? OR pincode LIKE ?";$v="%$q%";$params=[$v,$v,$v,$v,$v,$v];}
$sql.=" ORDER BY state,city,bank_name LIMIT 500";
$s=$pdo->prepare($sql);$s->execute($params);$rows=$s->fetchAll();
$pageTitle="Blood Bank Directory";require "header.php";
?>
<div class="page-actions"><p>Search the directory table by bank name, location, pincode or blood group.</p></div>
<div class="panel table-panel"><div class="panel-heading"><div><h3>Directory records <span class="count"><?=count($rows)?></span></h3><p>Showing up to 500 matching records.</p></div><form class="search-form"><input name="q" value="<?=e($q)?>" placeholder="Search bank, city, state..."><button class="button secondary">Search</button></form></div>
<div class="table-wrap"><table><thead><tr><th>Bank name</th><th>Category</th><th>City / District</th><th>State</th><th>Pincode</th><th>Contact</th><th>Email</th><th>Blood groups</th><th>Website</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><b><?=e($r["bank_name"])?></b></td><td><?=e($r["category"])?></td><td><?=e($r["city"])?> <?=e($r["district"])?></td><td><?=e($r["state"])?></td><td><?=e($r["pincode"])?></td><td><?=e($r["contact"]??"")?> <?=e($r["helpline"])?></td><td><?=e($r["email"])?></td><td><?=e($r["blood_group"])?></td><td><?php if(!empty($r["website"])):?><a class="text-link" href="<?=e($r["website"])?>" target="_blank" rel="noopener">Visit</a><?php endif;?></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="9" class="empty">No directory entries found. The directory table may be empty until you import its data.</td></tr><?php endif;?>
</tbody></table></div></div>
<?php require "footer.php"; ?>
