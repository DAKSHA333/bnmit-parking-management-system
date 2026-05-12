<?php
session_start();
if (!isset($_SESSION["login_id"]) || $_SESSION["role"] !== "Admin") { header("Location: ../login.php"); exit; }
require "../db_connect.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $slot_number = strtoupper(trim($_POST["slot_number"]));
    $slot_type = $_POST["slot_type"];
    $zone = trim($_POST["zone"]);
    $location_desc = trim($_POST["location_desc"]);
    $status = $_POST["status"];
    if ($slot_number === "" || $slot_type === "" || $zone === "") {
        $error = "Slot number, type, and zone are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO parking_slots (slot_number, slot_type, zone, location_desc, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $slot_number, $slot_type, $zone, $location_desc, $status);
        if ($stmt->execute()) { header("Location: index.php"); exit; }
        $error = "Slot number must be unique.";
    }
}
include "../includes/header.php";
?>
<div class="card form-card shadow-sm mx-auto"><div class="card-body">
<h3>Add Parking Slot</h3><?php if ($error) { ?><div class="alert alert-danger"><?php echo $error; ?></div><?php } ?>
<form method="post">
<div class="mb-3"><label class="form-label">Slot Number</label><input class="form-control" name="slot_number" required></div>
<div class="mb-3"><label class="form-label">Slot Type</label><select class="form-select" name="slot_type" required><option value="">Select</option><option>Two Wheeler</option><option>Four Wheeler</option></select></div>
<div class="mb-3"><label class="form-label">Zone</label><input class="form-control" name="zone" required></div>
<div class="mb-3"><label class="form-label">Location Description</label><input class="form-control" name="location_desc"></div>
<div class="mb-3"><label class="form-label">Status</label><select class="form-select" name="status"><option>Available</option><option>Occupied</option><option>Reserved</option><option>Maintenance</option></select></div>
<button class="btn btn-dark">Save</button> <a class="btn btn-secondary" href="index.php">Back</a>
</form></div></div>
<?php include "../includes/footer.php"; ?>
