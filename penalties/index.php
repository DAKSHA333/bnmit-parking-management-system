<?php
session_start();
if (!isset($_SESSION["login_id"])) { header("Location: ../login.php"); exit; }
require "../db_connect.php";
include "../includes/header.php";
$result = $conn->query("SELECT pn.*, v.vehicle_number FROM penalties pn JOIN parking_entries pe ON pn.entry_id=pe.entry_id JOIN vehicles v ON pe.vehicle_id=v.vehicle_id ORDER BY pn.penalty_id DESC");
?>
<div class="page-title"><h2>Penalties</h2><div><a class="btn btn-dark" href="add.php">Add Penalty</a> <a class="btn btn-secondary" href="../dashboard.php">Back</a></div></div>
<div class="card shadow-sm"><div class="card-body table-responsive"><table class="table table-bordered table-hover align-middle">
<tr><th>ID</th><th>Entry</th><th>Vehicle</th><th>Reason</th><th>Amount</th><th>Issue Date</th><th>Status</th><th>Action</th></tr>
<?php while($row=$result->fetch_assoc()){ ?><tr>
<td><?php echo $row["penalty_id"]; ?></td><td><?php echo $row["entry_id"]; ?></td><td><?php echo htmlspecialchars($row["vehicle_number"]); ?></td><td><?php echo htmlspecialchars($row["reason"]); ?></td><td>Rs. <?php echo $row["amount"]; ?></td><td><?php echo $row["issue_date"]; ?></td><td><span class="badge text-bg-<?php echo $row["status"]==="Paid" ? "success" : "danger"; ?>"><?php echo $row["status"]; ?></span></td>
<td class="actions"><a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?php echo $row["penalty_id"]; ?>">Edit</a> <a class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this penalty?')" href="delete.php?id=<?php echo $row["penalty_id"]; ?>">Delete</a></td>
</tr><?php } ?>
</table></div></div>
<?php include "../includes/footer.php"; ?>
