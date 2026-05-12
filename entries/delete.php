<?php
session_start();
if (!isset($_SESSION["login_id"])) { header("Location: ../login.php"); exit; }
require "../db_connect.php";
$id = intval($_GET["id"]);
$old = $conn->prepare("SELECT slot_id FROM parking_entries WHERE entry_id=?");
$old->bind_param("i", $id);
$old->execute();
$row = $old->get_result()->fetch_assoc();
$stmt = $conn->prepare("DELETE FROM parking_entries WHERE entry_id=?");
$stmt->bind_param("i", $id);
if ($stmt->execute() && $row) {
    $conn->query("UPDATE parking_slots SET status='Available' WHERE slot_id=" . intval($row["slot_id"]));
}
header("Location: index.php");
exit;
?>
