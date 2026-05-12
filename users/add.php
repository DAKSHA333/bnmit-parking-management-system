<?php
session_start();
if (!isset($_SESSION["login_id"]) || $_SESSION["role"] !== "Admin") { header("Location: ../login.php"); exit; }
require "../db_connect.php";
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
        $stmt = $conn->prepare("INSERT INTO users (name, email, contact_no, role, created_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $contact, $role, $created);
        if ($stmt->execute()) { header("Location: index.php"); exit; }
        $error = "Unable to add user. Email may already exist.";
    }
}
include "../includes/header.php";
?>
<div class="card form-card shadow-sm mx-auto">
    <div class="card-body">
        <h3>Add User</h3>
        <?php if ($error) { ?><div class="alert alert-danger"><?php echo $error; ?></div><?php } ?>
        <form method="post">
            <div class="mb-3"><label class="form-label">Name</label><input class="form-control" name="name" required></div>
            <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" required></div>
            <div class="mb-3"><label class="form-label">Contact No</label><input maxlength="15" class="form-control" name="contact_no" required></div>
            <div class="mb-3"><label class="form-label">Role</label><select class="form-select" name="role" required><option value="">Select</option><option>Student</option><option>Faculty</option><option>Visitor</option><option>Admin</option></select></div>
            <div class="mb-3"><label class="form-label">Created Date</label><input type="date" class="form-control" name="created_date" required></div>
            <button class="btn btn-dark">Save</button>
            <a class="btn btn-secondary" href="index.php">Back</a>
        </form>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
