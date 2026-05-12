<?php
session_start();
if (!isset($_SESSION["login_id"]) || $_SESSION["role"] !== "Admin") { header("Location: ../login.php"); exit; }
require "../db_connect.php";
include "../includes/header.php";
$result = $conn->query("SELECT * FROM users ORDER BY user_id DESC");
?>
<div class="page-title">
    <h2>Users</h2>
    <div>
        <?php if ($_SESSION["role"] === "Admin") { ?><a class="btn btn-dark" href="add.php">Add User</a><?php } ?>
        <a class="btn btn-secondary" href="../dashboard.php">Back</a>
    </div>
</div>
<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Contact</th><th>Role</th><th>Created</th><th>Action</th></tr>
            <?php while ($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $row["user_id"]; ?></td>
                    <td><?php echo htmlspecialchars($row["name"]); ?></td>
                    <td><?php echo htmlspecialchars($row["email"]); ?></td>
                    <td><?php echo htmlspecialchars($row["contact_no"]); ?></td>
                    <td><span class="badge text-bg-dark badge-role"><?php echo $row["role"]; ?></span></td>
                    <td><?php echo $row["created_date"]; ?></td>
                    <td class="actions">
                        <?php if ($_SESSION["role"] === "Admin") { ?>
                            <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?php echo $row["user_id"]; ?>">Edit</a>
                            <a class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this user?')" href="delete.php?id=<?php echo $row["user_id"]; ?>">Delete</a>
                        <?php } ?>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
