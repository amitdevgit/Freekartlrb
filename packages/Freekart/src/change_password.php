<?php
require_once "includes/auth.php";

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $currentPassword = cleanInput($_POST["current_password"] ?? "");
    $newPassword = cleanInput($_POST["new_password"] ?? "");
    $confirmPassword = cleanInput($_POST["confirm_password"] ?? "");

    if ($currentPassword === "" || $newPassword === "" || $confirmPassword === "") {
        $errors[] = "All fields are required.";
    }
    if (strlen($newPassword) < 6) {
        $errors[] = "New password must be at least 6 characters.";
    }
    if ($newPassword !== $confirmPassword) {
        $errors[] = "New password and confirm password do not match.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->bind_param("i", $_SESSION["user_id"]);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if (!$user || !password_verify($currentPassword, $user["password"])) {
            $errors[] = "Current password is incorrect.";
        } else {
            $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $newHash, $_SESSION["user_id"]);
            if ($stmt->execute()) {
                $success = "Password changed successfully.";
            } else {
                $errors[] = "Could not change password.";
            }
            $stmt->close();
        }
    }
}

include "includes/header.php";
?>
<a class="btn btn-outline-secondary btn-sm mb-3" href="dashboard.php">Back to Dashboard</a>

<div class="row justify-content-center">
    <div class="col-md-9 col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 mb-3">Change Password</h2>

                <?php foreach ($errors as $error): ?>
                    <div class="alert alert-danger py-2"><?php echo e($error); ?></div>
                <?php endforeach; ?>

                <?php if ($success !== ""): ?>
                    <div class="alert alert-success py-2"><?php echo e($success); ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input class="form-control" type="password" name="current_password" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input class="form-control" type="password" name="new_password" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input class="form-control" type="password" name="confirm_password" required>
                    </div>

                    <button class="btn btn-warning" type="submit">Change Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include "includes/footer.php"; ?>

