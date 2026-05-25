<?php
require_once "config.php";

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = cleanInput($_POST["username"] ?? "");
    $email = cleanInput($_POST["email"] ?? "");
    $password = cleanInput($_POST["password"] ?? "");
    $confirmPassword = cleanInput($_POST["confirm_password"] ?? "");

    if ($username === "" || strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }
    if ($password !== $confirmPassword) {
        $errors[] = "Password and confirm password do not match.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "Username or email already exists.";
        }
        $stmt->close();
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hash);
        if ($stmt->execute()) {
            $success = "Registration successful. You can now login.";
        } else {
            $errors[] = "Registration failed. Try again.";
        }
        $stmt->close();
    }
}

include "includes/header.php";
?>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 mb-3">Register</h2>
                <p class="mb-3">Already have an account? <a href="login.php">Login</a></p>

                <?php foreach ($errors as $error): ?>
                    <div class="alert alert-danger py-2"><?php echo e($error); ?></div>
                <?php endforeach; ?>

                <?php if ($success !== ""): ?>
                    <div class="alert alert-success py-2"><?php echo e($success); ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input class="form-control" type="text" name="username" value="<?php echo e($_POST["username"] ?? ""); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" name="email" value="<?php echo e($_POST["email"] ?? ""); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input class="form-control" type="password" name="password" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input class="form-control" type="password" name="confirm_password" required>
                    </div>

                    <button class="btn btn-primary w-100" type="submit">Register</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include "includes/footer.php"; ?>

