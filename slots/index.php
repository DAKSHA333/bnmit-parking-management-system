<?php
session_start();
if (!isset($_SESSION["login_id"]) || $_SESSION["role"] !== "Admin") { header("Location: ../login.php"); exit; }
require "../db_connect.php";
include "../includes/header.php";
$result = $conn->query("SELECT * FROM parking_slots ORDER BY slot_id DESC");
?>
<div class="page-title"><h2>Parking Slots</h2><div><?php if ($_SESSION["role"] === "Admin") { ?><a class="btn btn-dark" href="add.php">Add Slot</a><?php } ?> <a class="btn btn-secondary" href="../dashboard.php">Back</a></div></div>
<div class="card shadow-sm"><div class="card-body table-responsive"><table class="table table-bordered table-hover align-middle">
<tr><th>ID</th><th>Slot No</th><th>Type</th><th>Zone</th><th>Location</th><th>Status</th><th>Action</th></tr>
<?php while ($row=$result->fetch_assoc()) { ?><tr>
<td><?php echo $row["slot_id"]; ?></td><td><?php echo htmlspecialchars($row["slot_number"]); ?></td><td><?php echo $row["slot_type"]; ?></td><td><?php echo htmlspecialchars($row["zone"]); ?></td><td><?php echo htmlspecialchars($row["location_desc"]); ?></td><td><span class="badge text-bg-secondary"><?php echo $row["status"]; ?></span></td>
<td class="actions"><?php if ($_SESSION["role"] === "Admin") { ?><a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?php echo $row["slot_id"]; ?>">Edit</a> <a class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this slot?')" href="delete.php?id=<?php echo $row["slot_id"]; ?>">Delete</a><?php } ?></td>
</tr><?php } ?>
</table></div></div>
<?php include "../includes/footer.php"; ?>
