<?php
session_start();
if (!isset($_SESSION["login_id"]) || $_SESSION["role"] !== "Admin") { header("Location: ../login.php"); exit; }
require "../db_connect.php";
$id = intval($_GET["id"]);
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
        $stmt = $conn->prepare("UPDATE parking_slots SET slot_number=?, slot_type=?, zone=?, location_desc=?, status=? WHERE slot_id=?");
        $stmt->bind_param("sssssi", $slot_number, $slot_type, $zone, $location_desc, $status, $id);
        if ($stmt->execute()) { header("Location: index.php"); exit; }
        $error = "Unable to update slot.";
    }
}
$stmt = $conn->prepare("SELECT * FROM parking_slots WHERE slot_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$slot = $stmt->get_result()->fetch_assoc();
include "../includes/header.php";
?>
<div class="card form-card shadow-sm mx-auto"><div class="card-body">
<h3>Edit Parking Slot</h3><?php if ($error) { ?><div class="alert alert-danger"><?php echo $error; ?></div><?php } ?>
<form method="post">
<div class="mb-3"><label class="form-label">Slot Number</label><input class="form-control" name="slot_number" value="<?php echo htmlspecialchars($slot["slot_number"]); ?>" required></div>
<div class="mb-3"><label class="form-label">Slot Type</label><select class="form-select" name="slot_type" required><?php foreach(["Two Wheeler","Four Wheeler"] as $t){ ?><option <?php if($slot["slot_type"]===$t) echo "selected"; ?>><?php echo $t; ?></option><?php } ?></select></div>
<div class="mb-3"><label class="form-label">Zone</label><input class="form-control" name="zone" value="<?php echo htmlspecialchars($slot["zone"]); ?>" required></div>
<div class="mb-3"><label class="form-label">Location Description</label><input class="form-control" name="location_desc" value="<?php echo htmlspecialchars($slot["location_desc"]); ?>"></div>
<div class="mb-3"><label class="form-label">Status</label><select class="form-select" name="status"><?php foreach(["Available","Occupied","Reserved","Maintenance"] as $s){ ?><option <?php if($slot["status"]===$s) echo "selected"; ?>><?php echo $s; ?></option><?php } ?></select></div>
<button class="btn btn-dark">Update</button> <a class="btn btn-secondary" href="index.php">Back</a>
</form></div></div>
<?php include "../includes/footer.php"; ?>
