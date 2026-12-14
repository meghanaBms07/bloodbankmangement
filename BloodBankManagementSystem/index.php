<?php
require_once "config.php";
$pageTitle = "Dashboard";
$donors = (int)$pdo->query("SELECT COUNT(*) FROM DONOR")->fetchColumn();
$hospitals = (int)$pdo->query("SELECT COUNT(*) FROM HOSPITAL")->fetchColumn();
$requests = (int)$pdo->query("SELECT COUNT(*) FROM BLOOD_REQUEST WHERE request_status='PENDING'")->fetchColumn();
$stock = (int)$pdo->query("SELECT COUNT(*) FROM BLOOD_BAG WHERE status='AVAILABLE' AND expiry_date >= CURRENT_DATE()")->fetchColumn();
$groups = $pdo->query("SELECT blood_group, COUNT(*) AS units FROM BLOOD_BAG WHERE status='AVAILABLE' AND expiry_date >= CURRENT_DATE() GROUP BY blood_group ORDER BY blood_group")->fetchAll();
$recent = $pdo->query("SELECT br.request_id, h.hospital_name, br.blood_group, br.units_requested, br.request_date, br.request_status FROM BLOOD_REQUEST br JOIN HOSPITAL h ON h.hospital_id=br.hospital_id ORDER BY br.request_id DESC LIMIT 6")->fetchAll();
require "header.php";
?>
<div class="welcome"><div><span class="eyebrow light">OVERVIEW</span><h2>Every donation can save a life.</h2><p>Manage donors, blood inventory and hospital requests in one place.</p></div><div class="welcome-mark">✚</div></div>
<div class="stats-grid">
  <div class="stat-card"><div class="stat-top"><span>Total donors</span><span class="stat-icon red">♥</span></div><strong><?= $donors ?></strong><small>Registered donors</small></div>
  <div class="stat-card"><div class="stat-top"><span>Available blood bags</span><span class="stat-icon green">▤</span></div><strong><?= $stock ?></strong><small>Not expired and available</small></div>
  <div class="stat-card"><div class="stat-top"><span>Hospitals</span><span class="stat-icon blue">✚</span></div><strong><?= $hospitals ?></strong><small>Registered hospitals</small></div>
  <div class="stat-card"><div class="stat-top"><span>Pending requests</span><span class="stat-icon amber">◷</span></div><strong><?= $requests ?></strong><small>Awaiting action</small></div>
</div>
<div class="two-col">
 <div class="panel"><div class="panel-heading"><div><h3>Available stock by blood group</h3><p>Only available, non-expired bags</p></div><a class="text-link" href="stock.php">View stock →</a></div>
 <?php if (!$groups): ?><p class="empty">No available blood stock found.</p><?php else: ?>
 <div class="blood-grid"><?php foreach ($groups as $g): ?><div class="blood-tile"><b><?= e($g["blood_group"]) ?></b><span><?= (int)$g["units"] ?> bags</span></div><?php endforeach; ?></div>
 <?php endif; ?></div>
 <div class="panel quick-panel"><div class="panel-heading"><div><h3>Quick actions</h3><p>Common management tasks</p></div></div>
 <a class="quick-link" href="donors.php?action=add"><span class="quick-symbol">＋</span><span><b>Register a donor</b><small>Add a new donor record</small></span><span>→</span></a>
 <a class="quick-link" href="donations.php"><span class="quick-symbol">♥</span><span><b>Record donation</b><small>Register a blood donation</small></span><span>→</span></a>
 <a class="quick-link" href="requests.php"><span class="quick-symbol">⇄</span><span><b>Review requests</b><small>Manage hospital requirements</small></span><span>→</span></a>
 </div>
</div>
<div class="panel table-panel"><div class="panel-heading"><div><h3>Recent hospital requests</h3><p>Latest requests recorded in the database</p></div><a class="text-link" href="requests.php">All requests →</a></div>
<div class="table-wrap"><table><thead><tr><th>Request ID</th><th>Hospital</th><th>Blood group</th><th>Units</th><th>Request date</th><th>Status</th></tr></thead><tbody>
<?php foreach ($recent as $r): ?><tr><td>#<?= (int)$r["request_id"] ?></td><td><?= e($r["hospital_name"]) ?></td><td><span class="blood-pill"><?= e($r["blood_group"]) ?></span></td><td><?= (int)$r["units_requested"] ?></td><td><?= e($r["request_date"]) ?></td><td><?= status_badge($r["request_status"]) ?></td></tr><?php endforeach; ?>
<?php if (!$recent): ?><tr><td colspan="6" class="empty">No requests have been added.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require "footer.php"; ?>
