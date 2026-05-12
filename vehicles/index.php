<?php
session_start();
if (!isset($_SESSION["login_id"]) || $_SESSION["role"] !== "Admin") { header("Location: ../login.php"); exit; }
require "../db_connect.php";
include "../includes/header.php";
$result = $conn->query("SELECT v.*, u.name FROM vehicles v JOIN users u ON v.user_id=u.user_id ORDER BY v.vehicle_id DESC");
?>
<div class="page-title">
    <h2>Vehicles</h2>
    <div><?php if ($_SESSION["role"] === "Admin") { ?><a class="btn btn-dark" href="add.php">Add Vehicle</a><?php } ?> <a class="btn btn-secondary" href="../dashboard.php">Back</a></div>
</div>
<div class="card shadow-sm"><div class="card-body table-responsive">
<table class="table table-bordered table-hover align-middle">
<tr><th>ID</th><th>User</th><th>Vehicle No</th><th>Model</th><th>Type</th><th>Color</th><th>Registered</th><th>Action</th></tr>
<?php while ($row=$result->fetch_assoc()) { ?>
<tr>
<td><?php echo $row["vehicle_id"]; ?></td><td><?php echo htmlspecialchars($row["name"]); ?></td><td><?php echo htmlspecialchars($row["vehicle_number"]); ?></td><td><?php echo htmlspecialchars($row["model"]); ?></td><td><?php echo $row["vehicle_type"]; ?></td><td><?php echo htmlspecialchars($row["color"]); ?></td><td><?php echo $row["registered_date"]; ?></td>
<td class="actions"><?php if ($_SESSION["role"] === "Admin") { ?><a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?php echo $row["vehicle_id"]; ?>">Edit</a> <a class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this vehicle?')" href="delete.php?id=<?php echo $row["vehicle_id"]; ?>">Delete</a><?php } ?></td>
</tr>
<?php } ?>
</table>
</div></div>
<?php include "../includes/footer.php"; ?>
