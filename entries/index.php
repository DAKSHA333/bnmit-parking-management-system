<?php
session_start();
if (!isset($_SESSION["login_id"])) { header("Location: ../login.php"); exit; }
require "../db_connect.php";
include "../includes/header.php";
$result = $conn->query("SELECT pe.*, v.vehicle_number, ps.slot_number FROM parking_entries pe JOIN vehicles v ON pe.vehicle_id=v.vehicle_id JOIN parking_slots ps ON pe.slot_id=ps.slot_id ORDER BY pe.entry_id DESC");
?>
<div class="page-title"><h2>Parking Entries</h2><div><a class="btn btn-dark" href="add.php">Add Entry</a> <a class="btn btn-secondary" href="../dashboard.php">Back</a></div></div>
<div class="card shadow-sm"><div class="card-body table-responsive"><table class="table table-bordered table-hover align-middle">
<tr><th>ID</th><th>Vehicle</th><th>Slot</th><th>Entry</th><th>Exit</th><th>Duration</th><th>Status</th><th>Action</th></tr>
<?php while($row=$result->fetch_assoc()){ ?><tr>
<td><?php echo $row["entry_id"]; ?></td><td><?php echo htmlspecialchars($row["vehicle_number"]); ?></td><td><?php echo htmlspecialchars($row["slot_number"]); ?></td><td><?php echo $row["entry_time"]; ?></td><td><?php echo $row["exit_time"] ?: "-"; ?></td><td><?php echo $row["duration_hours"]; ?></td><td><span class="badge text-bg-<?php echo $row["status"]==="Active" ? "warning" : "success"; ?>"><?php echo $row["status"]; ?></span></td>
<td class="actions"><a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?php echo $row["entry_id"]; ?>">Edit</a> <a class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this entry?')" href="delete.php?id=<?php echo $row["entry_id"]; ?>">Delete</a></td>
</tr><?php } ?>
</table></div></div>
<?php include "../includes/footer.php"; ?>
