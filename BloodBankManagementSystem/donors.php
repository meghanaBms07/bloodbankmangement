<?php
require_once "config.php";
if (session_status() === PHP_SESSION_NONE) session_start();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        if (($_POST["action"] ?? "") === "delete") {
            $stmt = $pdo->prepare("DELETE FROM DONOR WHERE donor_id=?");
            $stmt->execute([(int)$_POST["donor_id"]]);
            flash("Donor deleted.");
        } else {
            $stmt = $pdo->prepare("INSERT INTO DONOR (donor_name,gender,date_of_birth,blood_group,phone,email,address) VALUES (?,?,?,?,?,?,?)");
            $stmt->execute([trim($_POST["donor_name"]), $_POST["gender"], $_POST["date_of_birth"], $_POST["blood_group"], trim($_POST["phone"]), trim($_POST["email"]), trim($_POST["address"])]);
            flash("Donor registered successfully.");
        }
    } catch (PDOException $e) { flash("Could not save donor. Check that the phone number is unique and all required fields are filled.", "error"); }
    redirect("donors.php");
}
$q = trim($_GET["q"] ?? "");
$sql = "SELECT * FROM DONOR";
$params = [];
if ($q !== "") { $sql .= " WHERE donor_name LIKE ? OR blood_group LIKE ? OR phone LIKE ?"; $like="%$q%"; $params=[$like,$like,$like]; }
$sql .= " ORDER BY donor_id DESC";
$stmt=$pdo->prepare($sql); $stmt->execute($params); $rows=$stmt->fetchAll();
$pageTitle="Donor Management"; require "header.php";
?>
<div class="page-actions"><p>Register donors and maintain their contact and blood group details.</p><a class="button" href="#add-donor">＋ Add donor</a></div>
<div class="panel form-panel" id="add-donor"><div class="panel-heading"><div><h3>Register a donor</h3><p>Fields marked * are required.</p></div></div>
<form method="post" class="form-grid">
<label>Donor name *<input name="donor_name" required maxlength="100"></label>
<label>Gender<select name="gender"><option value="">Select gender</option><option>Male</option><option>Female</option><option>Other</option></select></label>
<label>Date of birth *<input type="date" name="date_of_birth" required></label>
<label>Blood group *<select name="blood_group" required><option value="">Select group</option><?php foreach(blood_groups() as $g): ?><option><?=e($g)?></option><?php endforeach;?></select></label>
<label>Phone<input name="phone" maxlength="15"></label>
<label>Email<input type="email" name="email" maxlength="100"></label>
<label class="span-2">Address<input name="address" maxlength="200"></label>
<div class="span-2"><button class="button" type="submit">Save donor</button></div>
</form></div>
<div class="panel table-panel"><div class="panel-heading"><div><h3>Donor records <span class="count"><?=count($rows)?></span></h3><p>Search by name, blood group or phone number.</p></div><form class="search-form"><input name="q" value="<?=e($q)?>" placeholder="Search donors..."><button class="button secondary">Search</button></form></div>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Name</th><th>Gender</th><th>Blood group</th><th>Phone</th><th>Email</th><th>Address</th><th></th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= (int)$r["donor_id"] ?></td><td><b><?=e($r["donor_name"])?></b></td><td><?=e($r["gender"])?></td><td><span class="blood-pill"><?=e($r["blood_group"])?></span></td><td><?=e($r["phone"])?></td><td><?=e($r["email"])?></td><td><?=e($r["address"])?></td><td><form method="post" onsubmit="return confirm('Delete this donor?');"><input type="hidden" name="action" value="delete"><input type="hidden" name="donor_id" value="<?=$r["donor_id"]?>"><button class="icon-button danger" title="Delete">×</button></form></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="8" class="empty">No donor records found.</td></tr><?php endif;?>
</tbody></table></div></div>
<?php require "footer.php"; ?>
