<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base_url = "/parking_dbms";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BNMIT Parking DBMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?php echo $base_url; ?>/dashboard.php">BNMIT Parking DBMS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION["login_id"])) { ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>/dashboard.php">Dashboard</a></li>
                    <?php if ($_SESSION["role"] === "Admin") { ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>/users/index.php">Users</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>/vehicles/index.php">Vehicles</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>/slots/index.php">Slots</a></li>
                    <?php } ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>/entries/index.php">Entries</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>/payments/index.php">Payments</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>/penalties/index.php">Penalties</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>/reports/index.php">Reports</a></li>
                    <li class="nav-item"><a class="nav-link text-warning" href="<?php echo $base_url; ?>/logout.php">Logout</a></li>
                <?php } else { ?>
                    <li class="nav-item"><a class="nav-link" href="<?php echo $base_url; ?>/login.php">Login</a></li>
                <?php } ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container py-4">
