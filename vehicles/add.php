<?php
session_start();
if (!isset($_SESSION["login_id"]) || $_SESSION["role"] !== "Admin") { header("Location: ../login.php"); exit; }
require "../db_connect.php";
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user_id = intval($_POST["user_id"]);
    $vehicle_number = strtoupper(trim($_POST["vehicle_number"]));
    $model = trim($_POST["model"]);
    $vehicle_type = $_POST["vehicle_type"];
    $color = trim($_POST["color"]);
    $registered_date = $_POST["registered_date"];
    if (!$user_id || $vehicle_number === "" || $vehicle_type === "" || $registered_date === "") {
        $error = "User, vehicle number, type, and registered date are required.";
    } else {
        $stmt = $conn->prepare("INSERT INTO vehicles (user_id, vehicle_number, model, vehicle_type, color, registered_date) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $user_id, $vehicle_number, $model, $vehicle_type, $color, $registered_date);
        if ($stmt->execute()) { header("Location: index.php"); exit; }
        $error = "Vehicle number must be unique.";
    }
}
$users = $conn->query("SELECT user_id, name FROM users ORDER BY name");
include "../includes/header.php";
?>
<div class="card form-card shadow-sm mx-auto"><div class="card-body">
<h3>Add Vehicle</h3><?php if ($error) { ?><div class="alert alert-danger"><?php echo $error; ?></div><?php } ?>
<form method="post">
<div class="mb-3"><label class="form-label">User</label><select class="form-select" name="user_id" required><option value="">Select user</option><?php while($u=$users->fetch_assoc()){ ?><option value="<?php echo $u["user_id"]; ?>"><?php echo htmlspecialchars($u["name"]); ?></option><?php } ?></select></div>
<div class="mb-3"><label class="form-label">Vehicle Number</label><input class="form-control" name="vehicle_number" required></div>
<div class="mb-3"><label class="form-label">Model</label><input class="form-control" name="model"></div>
<div class="mb-3"><label class="form-label">Vehicle Type</label><select class="form-select" name="vehicle_type" required><option value="">Select</option><option>Two Wheeler</option><option>Four Wheeler</option></select></div>
<div class="mb-3"><label class="form-label">Color</label><input class="form-control" name="color"></div>
<div class="mb-3"><label class="form-label">Registered Date</label><input type="date" class="form-control" name="registered_date" required></div>
<button class="btn btn-dark">Save</button> <a class="btn btn-secondary" href="index.php">Back</a>
</form></div></div>
<?php include "../includes/footer.php"; ?>
