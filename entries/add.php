<?php
session_start();
if (!isset($_SESSION["login_id"])) { header("Location: ../login.php"); exit; }
require "../db_connect.php";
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
        $stmt = $conn->prepare("INSERT INTO parking_entries (vehicle_id, slot_id, entry_time, exit_time, duration_hours, status) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("iissds", $vehicle_id, $slot_id, $entry_time, $exit_time, $duration_hours, $status);
        if ($stmt->execute()) {
            $new_status = $status === "Active" ? "Occupied" : "Available";
            $update = $conn->prepare("UPDATE parking_slots SET status=? WHERE slot_id=?");
            $update->bind_param("si", $new_status, $slot_id);
            $update->execute();
            header("Location: index.php"); exit;
        }
        $error = "Unable to add parking entry.";
    }
}
$vehicles = $conn->query("SELECT vehicle_id, vehicle_number FROM vehicles ORDER BY vehicle_number");
$slots = $conn->query("SELECT slot_id, slot_number, status FROM parking_slots WHERE status IN ('Available','Reserved') ORDER BY slot_number");
include "../includes/header.php";
?>
<div class="card form-card shadow-sm mx-auto"><div class="card-body">
<h3>Add Parking Entry</h3><?php if($error){ ?><div class="alert alert-danger"><?php echo $error; ?></div><?php } ?>
<form method="post">
<div class="mb-3"><label class="form-label">Vehicle</label><select class="form-select" name="vehicle_id" required><option value="">Select vehicle</option><?php while($v=$vehicles->fetch_assoc()){ ?><option value="<?php echo $v["vehicle_id"]; ?>"><?php echo htmlspecialchars($v["vehicle_number"]); ?></option><?php } ?></select></div>
<div class="mb-3"><label class="form-label">Slot</label><select class="form-select" name="slot_id" required><option value="">Select slot</option><?php while($s=$slots->fetch_assoc()){ ?><option value="<?php echo $s["slot_id"]; ?>"><?php echo htmlspecialchars($s["slot_number"]); ?> (<?php echo $s["status"]; ?>)</option><?php } ?></select></div>
<div class="mb-3"><label class="form-label">Entry Time</label><input type="datetime-local" class="form-control" name="entry_time" required></div>
<div class="mb-3"><label class="form-label">Exit Time</label><input type="datetime-local" class="form-control" name="exit_time"></div>
<div class="mb-3"><label class="form-label">Duration Hours</label><input type="number" min="0" step="0.01" class="form-control" name="duration_hours" value="0"></div>
<div class="mb-3"><label class="form-label">Status</label><select class="form-select" name="status"><option>Active</option><option>Completed</option></select></div>
<button class="btn btn-dark">Save</button> <a class="btn btn-secondary" href="index.php">Back</a>
</form></div></div>
<?php include "../includes/footer.php"; ?>
