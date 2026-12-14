<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . "/functions.php";
$pageTitle = $pageTitle ?? "Blood Bank Management System";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?></title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app-shell">
<aside class="sidebar">
    <div class="brand"><span class="brand-icon">✚</span><div><strong>LifeLine</strong><small>Blood Bank System</small></div></div>
    <nav>
        <a href="index.php">▦ <span>Dashboard</span></a>
        <a href="donors.php">♥ <span>Donors</span></a>
        <a href="donations.php">＋ <span>Donations</span></a>
        <a href="stock.php">▤ <span>Blood Stock</span></a>
        <a href="hospitals.php">✚ <span>Hospitals</span></a>
        <a href="requests.php">⇄ <span>Blood Requests</span></a>
        <a href="issues.php">↗ <span>Blood Issues</span></a>
        <a href="directory.php">⌖ <span>Blood Bank Directory</span></a>
    </nav>
    <div class="sidebar-foot">DBMS Mini Project<br><small>MySQL + PHP</small></div>
</aside>
<main class="main">
<header class="topbar"><div><span class="eyebrow">MANAGEMENT PORTAL</span><h1><?= e($pageTitle) ?></h1></div><div class="admin-chip"><span class="online-dot"></span> Administrator</div></header>
<section class="content">
<?php show_flash(); ?>
