<?php
session_start();
require "db_connect.php";

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $role = $_POST["role"];

    if ($username === "" || $password === "" || $role === "") {
        $error = "All fields are required.";
    } else {
        $stmt = $conn->prepare("SELECT login_id, username, role, user_id FROM login_users WHERE username = ? AND password = ? AND role = ?");
        $stmt->bind_param("sss", $username, $password, $role);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($row = $result->fetch_assoc()) {
            $_SESSION["login_id"] = $row["login_id"];
            $_SESSION["username"] = $row["username"];
            $_SESSION["role"] = $row["role"];
            $_SESSION["user_id"] = $row["user_id"];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid username, password, or role.";
        }
    }
}
include "includes/header.php";
?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h3 class="mb-3">Login</h3>
                <?php if ($error) { ?><div class="alert alert-danger"><?php echo $error; ?></div><?php } ?>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="">Select role</option>
                            <option value="Admin">Admin</option>
                            <option value="User">User</option>
                        </select>
                    </div>
                    <button class="btn btn-dark w-100">Login</button>
                    <a href="index.php" class="btn btn-link w-100 mt-2">Back</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include "includes/footer.php"; ?>
