<?php
session_start();
if (!isset($_SESSION["login_id"])) {
    header("Location: login.php");
    exit;
}
require "db_connect.php";
include "includes/header.php";

function count_value($conn, $sql) {
    $result = $conn->query($sql);
    $row = $result->fetch_row();
    return $row[0];
}

$cards = [
    ["Total Users", count_value($conn, "SELECT COUNT(*) FROM users"), "primary"],
    ["Total Vehicles", count_value($conn, "SELECT COUNT(*) FROM vehicles"), "success"],
    ["Available Slots", count_value($conn, "SELECT COUNT(*) FROM parking_slots WHERE status='Available'"), "info"],
    ["Active Parking Entries", count_value($conn, "SELECT COUNT(*) FROM parking_entries WHERE status='Active'"), "warning"],
    ["Total Payments", count_value($conn, "SELECT COALESCE(SUM(amount),0) FROM payments WHERE payment_status='Paid'"), "dark"],
    ["Pending Penalties", count_value($conn, "SELECT COUNT(*) FROM penalties WHERE status='Unpaid'"), "danger"],
];
?>
<div class="page-title">
    <div>
        <h2 class="fw-bold">Dashboard</h2>
        <p class="text-muted mb-0">Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?> (<?php echo $_SESSION["role"]; ?>)</p>
    </div>
</div>
<div class="row g-3">
    <?php foreach ($cards as $card) { ?>
        <div class="col-md-4">
            <div class="card stat-card shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1"><?php echo $card[0]; ?></p>
                    <div class="display-6 text-<?php echo $card[2]; ?>"><?php echo $card[1]; ?></div>
                </div>
            </div>
        </div>
    <?php } ?>
</div>
<div class="card mt-4">
    <div class="card-body">
        <h5>Modules</h5>
        <div class="d-flex flex-wrap gap-2">
            <?php if ($_SESSION["role"] === "Admin") { ?>
                <a class="btn btn-outline-dark" href="users/index.php">Users</a>
                <a class="btn btn-outline-dark" href="vehicles/index.php">Vehicles</a>
                <a class="btn btn-outline-dark" href="slots/index.php">Parking Slots</a>
            <?php } ?>
            <a class="btn btn-outline-dark" href="entries/index.php">Parking Entries</a>
            <a class="btn btn-outline-dark" href="payments/index.php">Payments</a>
            <a class="btn btn-outline-dark" href="penalties/index.php">Penalties</a>
            <a class="btn btn-outline-dark" href="reports/index.php">Reports</a>
        </div>
    </div>
</div>
<?php include "includes/footer.php"; ?>
