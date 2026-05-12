<?php
session_start();
if (!isset($_SESSION["login_id"])) { header("Location: ../login.php"); exit; }
require "../db_connect.php";
include "../includes/header.php";

$active = $conn->query("SELECT pe.entry_id, u.name, v.vehicle_number, ps.slot_number, pe.entry_time, pe.status FROM parking_entries pe JOIN vehicles v ON pe.vehicle_id=v.vehicle_id JOIN users u ON v.user_id=u.user_id JOIN parking_slots ps ON pe.slot_id=ps.slot_id WHERE pe.status='Active'");
$slotReport = $conn->query("SELECT slot_type, status, COUNT(*) AS total_slots FROM parking_slots GROUP BY slot_type, status");
$payments = $conn->query("SELECT p.payment_id, u.name, v.vehicle_number, p.amount, p.payment_mode, p.payment_status, p.payment_date FROM payments p JOIN parking_entries pe ON p.entry_id=pe.entry_id JOIN vehicles v ON pe.vehicle_id=v.vehicle_id JOIN users u ON v.user_id=u.user_id");
$penalties = $conn->query("SELECT pn.penalty_id, u.name, v.vehicle_number, pn.reason, pn.amount, pn.status FROM penalties pn JOIN parking_entries pe ON pn.entry_id=pe.entry_id JOIN vehicles v ON pe.vehicle_id=v.vehicle_id JOIN users u ON v.user_id=u.user_id");
$vehicleCount = $conn->query("SELECT u.name, u.role, COUNT(v.vehicle_id) AS total_vehicles FROM users u LEFT JOIN vehicles v ON u.user_id=v.user_id GROUP BY u.user_id, u.name, u.role");
$durations = $conn->query("SELECT pe.entry_id, v.vehicle_number, ps.slot_number, pe.entry_time, pe.exit_time, pe.duration_hours FROM parking_entries pe JOIN vehicles v ON pe.vehicle_id=v.vehicle_id JOIN parking_slots ps ON pe.slot_id=ps.slot_id WHERE pe.status='Completed'");
?>
<div class="page-title">
    <h2>DBMS Reports</h2>
    <a class="btn btn-secondary" href="../dashboard.php">Back</a>
</div>

<div class="card mb-4 shadow-sm"><div class="card-body table-responsive">
<h5>Report 1: Active Parking Entries</h5>
<table class="table table-bordered"><tr><th>Entry ID</th><th>User Name</th><th>Vehicle Number</th><th>Slot Number</th><th>Entry Time</th><th>Status</th></tr>
<?php while($r=$active->fetch_assoc()){ ?><tr><td><?php echo $r["entry_id"]; ?></td><td><?php echo htmlspecialchars($r["name"]); ?></td><td><?php echo htmlspecialchars($r["vehicle_number"]); ?></td><td><?php echo htmlspecialchars($r["slot_number"]); ?></td><td><?php echo $r["entry_time"]; ?></td><td><?php echo $r["status"]; ?></td></tr><?php } ?>
</table></div></div>

<div class="card mb-4 shadow-sm"><div class="card-body table-responsive">
<h5>Report 2: Slot Availability Report</h5>
<table class="table table-bordered"><tr><th>Slot Type</th><th>Status</th><th>Count</th></tr>
<?php while($r=$slotReport->fetch_assoc()){ ?><tr><td><?php echo $r["slot_type"]; ?></td><td><?php echo $r["status"]; ?></td><td><?php echo $r["total_slots"]; ?></td></tr><?php } ?>
</table></div></div>

<div class="card mb-4 shadow-sm"><div class="card-body table-responsive">
<h5>Report 3: Payment Report</h5>
<table class="table table-bordered"><tr><th>Payment ID</th><th>User Name</th><th>Vehicle Number</th><th>Amount</th><th>Mode</th><th>Status</th><th>Date</th></tr>
<?php while($r=$payments->fetch_assoc()){ ?><tr><td><?php echo $r["payment_id"]; ?></td><td><?php echo htmlspecialchars($r["name"]); ?></td><td><?php echo htmlspecialchars($r["vehicle_number"]); ?></td><td><?php echo $r["amount"]; ?></td><td><?php echo $r["payment_mode"]; ?></td><td><?php echo $r["payment_status"]; ?></td><td><?php echo $r["payment_date"]; ?></td></tr><?php } ?>
</table></div></div>

<div class="card mb-4 shadow-sm"><div class="card-body table-responsive">
<h5>Report 4: Penalty Report</h5>
<table class="table table-bordered"><tr><th>Penalty ID</th><th>User Name</th><th>Vehicle Number</th><th>Reason</th><th>Amount</th><th>Status</th></tr>
<?php while($r=$penalties->fetch_assoc()){ ?><tr><td><?php echo $r["penalty_id"]; ?></td><td><?php echo htmlspecialchars($r["name"]); ?></td><td><?php echo htmlspecialchars($r["vehicle_number"]); ?></td><td><?php echo htmlspecialchars($r["reason"]); ?></td><td><?php echo $r["amount"]; ?></td><td><?php echo $r["status"]; ?></td></tr><?php } ?>
</table></div></div>

<div class="card mb-4 shadow-sm"><div class="card-body table-responsive">
<h5>Report 5: User-wise Vehicle Count</h5>
<table class="table table-bordered"><tr><th>User Name</th><th>Role</th><th>Total Vehicles</th></tr>
<?php while($r=$vehicleCount->fetch_assoc()){ ?><tr><td><?php echo htmlspecialchars($r["name"]); ?></td><td><?php echo $r["role"]; ?></td><td><?php echo $r["total_vehicles"]; ?></td></tr><?php } ?>
</table></div></div>

<div class="card mb-4 shadow-sm"><div class="card-body table-responsive">
<h5>Report 6: Completed Parking Duration Report</h5>
<table class="table table-bordered"><tr><th>Entry ID</th><th>Vehicle Number</th><th>Slot Number</th><th>Entry Time</th><th>Exit Time</th><th>Duration Hours</th></tr>
<?php while($r=$durations->fetch_assoc()){ ?><tr><td><?php echo $r["entry_id"]; ?></td><td><?php echo htmlspecialchars($r["vehicle_number"]); ?></td><td><?php echo htmlspecialchars($r["slot_number"]); ?></td><td><?php echo $r["entry_time"]; ?></td><td><?php echo $r["exit_time"]; ?></td><td><?php echo $r["duration_hours"]; ?></td></tr><?php } ?>
</table></div></div>
<?php include "../includes/footer.php"; ?>
