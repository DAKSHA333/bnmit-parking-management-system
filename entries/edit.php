<?php
session_start();
if (!isset($_SESSION["login_id"])) { header("Location: ../login.php"); exit; }
require "../db_connect.php";
$id = intval($_GET["id"]);
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $vehicle_id = intval($_POST["vehicle_id"]);
    $slot_id = intval($_POST["slot_id"]);
    $entry_time = str_replace("T", " ", $_POST["entry_time"]);
    $exit_time = $_POST["exit_time"] ? str_replace("T", " ", $_POST["exit_time"]) : null;
    $duration_hours = floatval($_POST["duration_hours"]);
    $status = $_POST["status"];
    if (!$vehicle_id || !$slot_id || $entry_time === "" || $status === "") {
        $error = "Vehicle, slot, entry time, and status are required.";
    } elseif ($duration_hours < 0) {
        $error = "Duration must be non-negative.";
    } else {
        $old = $conn->prepare("SELECT slot_id FROM parking_entries WHERE entry_id=?");
        $old->bind_param("i", $id);
        $old->execute();
        $old_slot = $old->get_result()->fetch_assoc()["slot_id"];
        $stmt = $conn->prepare("UPDATE parking_entries SET vehicle_id=?, slot_id=?, entry_time=?, exit_time=?, duration_hours=?, status=? WHERE entry_id=?");
        $stmt->bind_param("iissdsi", $vehicle_id, $slot_id, $entry_time, $exit_time, $duration_hours, $status, $id);
        if ($stmt->execute()) {
            $conn->query("UPDATE parking_slots SET status='Available' WHERE slot_id=" . intval($old_slot));
            $new_status = $status === "Active" ? "Occupied" : "Available";
            $update = $conn->prepare("UPDATE parking_slots SET status=? WHERE slot_id=?");
            $update->bind_param("si", $new_status, $slot_id);
            $update->execute();
            header("Location: index.php"); exit;
        }
        $error = "Unable to update parking entry.";
    }
}
$stmt = $conn->prepare("SELECT * FROM parking_entries WHERE entry_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$entry = $stmt->get_result()->fetch_assoc();
$vehicles = $conn->query("SELECT vehicle_id, vehicle_number FROM vehicles ORDER BY vehicle_number");
$slots = $conn->query("SELECT slot_id, slot_number, status FROM parking_slots ORDER BY slot_number");
include "../includes/header.php";
?>
<div class="card form-card shadow-sm mx-auto"><div class="card-body">
<h3>Edit Parking Entry</h3><?php if($error){ ?><div class="alert alert-danger"><?php echo $error; ?></div><?php } ?>
<form method="post">
<div class="mb-3"><label class="form-label">Vehicle</label><select class="form-select" name="vehicle_id" required><?php while($v=$vehicles->fetch_assoc()){ ?><option value="<?php echo $v["vehicle_id"]; ?>" <?php if($entry["vehicle_id"]==$v["vehicle_id"]) echo "selected"; ?>><?php echo htmlspecialchars($v["vehicle_number"]); ?></option><?php } ?></select></div>
<div class="mb-3"><label class="form-label">Slot</label><select class="form-select" name="slot_id" required><?php while($s=$slots->fetch_assoc()){ ?><option value="<?php echo $s["slot_id"]; ?>" <?php if($entry["slot_id"]==$s["slot_id"]) echo "selected"; ?>><?php echo htmlspecialchars($s["slot_number"]); ?> (<?php echo $s["status"]; ?>)</option><?php } ?></select></div>
<div class="mb-3"><label class="form-label">Entry Time</label><input type="datetime-local" class="form-control" name="entry_time" value="<?php echo str_replace(' ', 'T', $entry["entry_time"]); ?>" required></div>
<div class="mb-3"><label class="form-label">Exit Time</label><input type="datetime-local" class="form-control" name="exit_time" value="<?php echo $entry["exit_time"] ? str_replace(' ', 'T', $entry["exit_time"]) : ''; ?>"></div>
<div class="mb-3"><label class="form-label">Duration Hours</label><input type="number" min="0" step="0.01" class="form-control" name="duration_hours" value="<?php echo $entry["duration_hours"]; ?>"></div>
<div class="mb-3"><label class="form-label">Status</label><select class="form-select" name="status"><?php foreach(["Active","Completed"] as $s){ ?><option <?php if($entry["status"]===$s) echo "selected"; ?>><?php echo $s; ?></option><?php } ?></select></div>
<button class="btn btn-dark">Update</button> <a class="btn btn-secondary" href="index.php">Back</a>
</form></div></div>
<?php include "../includes/footer.php"; ?>
