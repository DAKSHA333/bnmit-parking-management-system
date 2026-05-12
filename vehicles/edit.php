<?php
session_start();
if (!isset($_SESSION["login_id"]) || $_SESSION["role"] !== "Admin") { header("Location: ../login.php"); exit; }
require "../db_connect.php";
$id = intval($_GET["id"]);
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
        $stmt = $conn->prepare("UPDATE vehicles SET user_id=?, vehicle_number=?, model=?, vehicle_type=?, color=?, registered_date=? WHERE vehicle_id=?");
        $stmt->bind_param("isssssi", $user_id, $vehicle_number, $model, $vehicle_type, $color, $registered_date, $id);
        if ($stmt->execute()) { header("Location: index.php"); exit; }
        $error = "Unable to update vehicle.";
    }
}
$stmt = $conn->prepare("SELECT * FROM vehicles WHERE vehicle_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$vehicle = $stmt->get_result()->fetch_assoc();
$users = $conn->query("SELECT user_id, name FROM users ORDER BY name");
include "../includes/header.php";
?>
<div class="card form-card shadow-sm mx-auto"><div class="card-body">
<h3>Edit Vehicle</h3><?php if ($error) { ?><div class="alert alert-danger"><?php echo $error; ?></div><?php } ?>
<form method="post">
<div class="mb-3"><label class="form-label">User</label><select class="form-select" name="user_id" required><?php while($u=$users->fetch_assoc()){ ?><option value="<?php echo $u["user_id"]; ?>" <?php if($vehicle["user_id"]==$u["user_id"]) echo "selected"; ?>><?php echo htmlspecialchars($u["name"]); ?></option><?php } ?></select></div>
<div class="mb-3"><label class="form-label">Vehicle Number</label><input class="form-control" name="vehicle_number" value="<?php echo htmlspecialchars($vehicle["vehicle_number"]); ?>" required></div>
<div class="mb-3"><label class="form-label">Model</label><input class="form-control" name="model" value="<?php echo htmlspecialchars($vehicle["model"]); ?>"></div>
<div class="mb-3"><label class="form-label">Vehicle Type</label><select class="form-select" name="vehicle_type" required><?php foreach(["Two Wheeler","Four Wheeler"] as $t){ ?><option <?php if($vehicle["vehicle_type"]===$t) echo "selected"; ?>><?php echo $t; ?></option><?php } ?></select></div>
<div class="mb-3"><label class="form-label">Color</label><input class="form-control" name="color" value="<?php echo htmlspecialchars($vehicle["color"]); ?>"></div>
<div class="mb-3"><label class="form-label">Registered Date</label><input type="date" class="form-control" name="registered_date" value="<?php echo $vehicle["registered_date"]; ?>" required></div>
<button class="btn btn-dark">Update</button> <a class="btn btn-secondary" href="index.php">Back</a>
</form></div></div>
<?php include "../includes/footer.php"; ?>
