<?php
session_start();
if (!isset($_SESSION["login_id"])) { header("Location: ../login.php"); exit; }
require "../db_connect.php";
$id = intval($_GET["id"]);
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $entry_id = intval($_POST["entry_id"]);
    $reason = trim($_POST["reason"]);
    $amount = floatval($_POST["amount"]);
    $issue_date = $_POST["issue_date"];
    $status = $_POST["status"];
    if (!$entry_id || $reason === "" || $issue_date === "" || $status === "") {
        $error = "All required fields must be filled.";
    } elseif ($amount <= 0) {
        $error = "Amount must be positive.";
    } else {
        $stmt = $conn->prepare("UPDATE penalties SET entry_id=?, reason=?, amount=?, issue_date=?, status=? WHERE penalty_id=?");
        $stmt->bind_param("isdssi", $entry_id, $reason, $amount, $issue_date, $status, $id);
        if ($stmt->execute()) { header("Location: index.php"); exit; }
        $error = "Unable to update penalty.";
    }
}
$stmt = $conn->prepare("SELECT * FROM penalties WHERE penalty_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$penalty = $stmt->get_result()->fetch_assoc();
$entries = $conn->query("SELECT pe.entry_id, v.vehicle_number FROM parking_entries pe JOIN vehicles v ON pe.vehicle_id=v.vehicle_id ORDER BY pe.entry_id DESC");
include "../includes/header.php";
?>
<div class="card form-card shadow-sm mx-auto"><div class="card-body">
<h3>Edit Penalty</h3><?php if($error){ ?><div class="alert alert-danger"><?php echo $error; ?></div><?php } ?>
<form method="post">
<div class="mb-3"><label class="form-label">Entry</label><select class="form-select" name="entry_id" required><?php while($e=$entries->fetch_assoc()){ ?><option value="<?php echo $e["entry_id"]; ?>" <?php if($penalty["entry_id"]==$e["entry_id"]) echo "selected"; ?>>Entry <?php echo $e["entry_id"]; ?> - <?php echo htmlspecialchars($e["vehicle_number"]); ?></option><?php } ?></select></div>
<div class="mb-3"><label class="form-label">Reason</label><input class="form-control" name="reason" value="<?php echo htmlspecialchars($penalty["reason"]); ?>" required></div>
<div class="mb-3"><label class="form-label">Amount</label><input type="number" min="1" step="0.01" class="form-control" name="amount" value="<?php echo $penalty["amount"]; ?>" required></div>
<div class="mb-3"><label class="form-label">Issue Date</label><input type="date" class="form-control" name="issue_date" value="<?php echo $penalty["issue_date"]; ?>" required></div>
<div class="mb-3"><label class="form-label">Status</label><select class="form-select" name="status"><?php foreach(["Unpaid","Paid"] as $s){ ?><option <?php if($penalty["status"]===$s) echo "selected"; ?>><?php echo $s; ?></option><?php } ?></select></div>
<button class="btn btn-dark">Update</button> <a class="btn btn-secondary" href="index.php">Back</a>
</form></div></div>
<?php include "../includes/footer.php"; ?>
