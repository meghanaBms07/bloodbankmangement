<?php
require_once __DIR__ . "/config.php";

function e($value) {
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}
function redirect($page) {
    header("Location: " . $page);
    exit;
}
function flash($message, $type = "success") {
    $_SESSION["flash"] = ["message" => $message, "type" => $type];
}
function show_flash() {
    if (!empty($_SESSION["flash"])) {
        $f = $_SESSION["flash"];
        echo '<div class="notice ' . e($f["type"]) . '">' . e($f["message"]) . '</div>';
        unset($_SESSION["flash"]);
    }
}
function blood_groups() {
    return ["A+", "A-", "B+", "B-", "AB+", "AB-", "O+", "O-"];
}
function status_badge($status) {
    $class = strtolower(str_replace(" ", "-", (string)$status));
    return '<span class="status ' . e($class) . '">' . e($status) . '</span>';
}
