<?php
session_start();
if (!isset($_SESSION["login_id"]) || $_SESSION["role"] !== "Admin") { header("Location: ../login.php"); exit; }
require "../db_connect.php";
$id = intval($_GET["id"]);
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $contact = trim($_POST["contact_no"]);
    $role = $_POST["role"];
    $created = $_POST["created_date"];
    if ($name === "" || $email === "" || $contact === "" || $role === "" || $created === "") {
        $error = "All required fields must be filled.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid email address.";
    } elseif (strlen($contact) > 15) {
        $error = "Contact number must be maximum 15 characters.";
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, contact_no=?, role=?, created_date=? WHERE user_id=?");
        $stmt->bind_param("sssssi", $name, $email, $contact, $role, $created, $id);
        if ($stmt->execute()) { header("Location: index.php"); exit; }
        $error = "Unable to update user.";
    }
}
$stmt = $conn->prepare("SELECT * FROM users WHERE user_id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
include "../includes/header.php";
?>
<div class="card form-card shadow-sm mx-auto">
    <div class="card-body">
        <h3>Edit User</h3>
        <?php if ($error) { ?><div class="alert alert-danger"><?php echo $error; ?></div><?php } ?>
        <form method="post">
            <div class="mb-3"><label class="form-label">Name</label><input class="form-control" name="name" value="<?php echo htmlspecialchars($user["name"]); ?>" required></div>
            <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($user["email"]); ?>" required></div>
            <div class="mb-3"><label class="form-label">Contact No</label><input maxlength="15" class="form-control" name="contact_no" value="<?php echo htmlspecialchars($user["contact_no"]); ?>" required></div>
            <div class="mb-3"><label class="form-label">Role</label><select class="form-select" name="role" required><?php foreach (["Student","Faculty","Visitor","Admin"] as $r) { ?><option <?php if ($user["role"] === $r) echo "selected"; ?>><?php echo $r; ?></option><?php } ?></select></div>
            <div class="mb-3"><label class="form-label">Created Date</label><input type="date" class="form-control" name="created_date" value="<?php echo $user["created_date"]; ?>" required></div>
            <button class="btn btn-dark">Update</button>
            <a class="btn btn-secondary" href="index.php">Back</a>
        </form>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
