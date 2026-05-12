<?php
session_start();
if (!isset($_SESSION["login_id"])) { header("Location: ../login.php"); exit; }
require "../db_connect.php";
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
        $stmt = $conn->prepare("INSERT INTO payments (entry_id, amount, payment_mode, payment_date, payment_status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("idsss", $entry_id, $amount, $payment_mode, $payment_date, $payment_status);
        if ($stmt->execute()) { header("Location: index.php"); exit; }
        $error = "Unable to add payment.";
    }
}
$entries = $conn->query("SELECT pe.entry_id, v.vehicle_number FROM parking_entries pe JOIN vehicles v ON pe.vehicle_id=v.vehicle_id ORDER BY pe.entry_id DESC");
include "../includes/header.php";
?>
<div class="card form-card shadow-sm mx-auto"><div class="card-body">
<h3>Add Payment</h3><?php if($error){ ?><div class="alert alert-danger"><?php echo $error; ?></div><?php } ?>
<form method="post">
<div class="mb-3"><label class="form-label">Entry</label><select class="form-select" name="entry_id" required><option value="">Select entry</option><?php while($e=$entries->fetch_assoc()){ ?><option value="<?php echo $e["entry_id"]; ?>">Entry <?php echo $e["entry_id"]; ?> - <?php echo htmlspecialchars($e["vehicle_number"]); ?></option><?php } ?></select></div>
<div class="mb-3"><label class="form-label">Amount</label><input type="number" min="1" step="0.01" class="form-control" name="amount" required></div>
<div class="mb-3"><label class="form-label">Payment Mode</label><select class="form-select" name="payment_mode" required><option value="">Select</option><option>Cash</option><option>UPI</option><option>Card</option></select></div>
<div class="mb-3"><label class="form-label">Payment Date</label><input type="date" class="form-control" name="payment_date" required></div>
<div class="mb-3"><label class="form-label">Payment Status</label><select class="form-select" name="payment_status"><option>Pending</option><option>Paid</option></select></div>
<button class="btn btn-dark">Save</button> <a class="btn btn-secondary" href="index.php">Back</a>
</form></div></div>
<?php include "../includes/footer.php"; ?>
