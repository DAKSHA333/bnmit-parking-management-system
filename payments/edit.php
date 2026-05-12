<?php
session_start();
if (!isset($_SESSION["login_id"])) { header("Location: ../login.php"); exit; }
require "../db_connect.php";
$id = intval($_GET["id"]);
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $entry_id = intval($_POST["entry_id"]);
    $amount = floatval($_POST["amount"]);
    $payment_mode = $_POST["payment_mode"];
    $payment_date = $_POST["payment_date"];
    $payment_status = $_POST["payment_status"];
    if (!$entry_id || $payment_mode === "" || $payment_date === "" || $payment_status === "") {
        $error = "All required fields must be filled.";
    } elseif ($amount <= 0) {
        $error = "Amount must be positive.";
    } else {
        $stmt = $conn->prepare("UPDATE payments SET entry_id=?, amount=?, payment_mode=?, payment_date=?, payment_status=? WHERE payment_id=?");
        $stmt->bind_param("idsssi", $entry_id, $amount, $payment_mode, $payment_date, $payment_status, $id);
        if ($stmt->execute()) { header("Location: index.php"); exit; }
        $error = "Unable to update payment.";
    }
}
$stmt = $conn->prepare("SELECT * FROM payments WHERE payment_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$payment = $stmt->get_result()->fetch_assoc();
$entries = $conn->query("SELECT pe.entry_id, v.vehicle_number FROM parking_entries pe JOIN vehicles v ON pe.vehicle_id=v.vehicle_id ORDER BY pe.entry_id DESC");
include "../includes/header.php";
?>
<div class="card form-card shadow-sm mx-auto"><div class="card-body">
<h3>Edit Payment</h3><?php if($error){ ?><div class="alert alert-danger"><?php echo $error; ?></div><?php } ?>
<form method="post">
<div class="mb-3"><label class="form-label">Entry</label><select class="form-select" name="entry_id" required><?php while($e=$entries->fetch_assoc()){ ?><option value="<?php echo $e["entry_id"]; ?>" <?php if($payment["entry_id"]==$e["entry_id"]) echo "selected"; ?>>Entry <?php echo $e["entry_id"]; ?> - <?php echo htmlspecialchars($e["vehicle_number"]); ?></option><?php } ?></select></div>
<div class="mb-3"><label class="form-label">Amount</label><input type="number" min="1" step="0.01" class="form-control" name="amount" value="<?php echo $payment["amount"]; ?>" required></div>
<div class="mb-3"><label class="form-label">Payment Mode</label><select class="form-select" name="payment_mode"><?php foreach(["Cash","UPI","Card"] as $m){ ?><option <?php if($payment["payment_mode"]===$m) echo "selected"; ?>><?php echo $m; ?></option><?php } ?></select></div>
<div class="mb-3"><label class="form-label">Payment Date</label><input type="date" class="form-control" name="payment_date" value="<?php echo $payment["payment_date"]; ?>" required></div>
<div class="mb-3"><label class="form-label">Payment Status</label><select class="form-select" name="payment_status"><?php foreach(["Pending","Paid"] as $s){ ?><option <?php if($payment["payment_status"]===$s) echo "selected"; ?>><?php echo $s; ?></option><?php } ?></select></div>
<button class="btn btn-dark">Update</button> <a class="btn btn-secondary" href="index.php">Back</a>
</form></div></div>
<?php include "../includes/footer.php"; ?>
