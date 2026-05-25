<?php
require_once "includes/auth.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = cleanInput($_POST["title"] ?? "");
    $description = cleanInput($_POST["description"] ?? "");

    if ($title === "") {
        $errors[] = "Title is required.";
    }
    if (strlen($title) > 100) {
        $errors[] = "Title must be under 100 characters.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO items (user_id, title, description) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $_SESSION["user_id"], $title, $description);
        if ($stmt->execute()) {
            $stmt->close();
            header("Location: dashboard.php?message=Item added successfully");
            exit;
        }
        $errors[] = "Could not add item.";
        $stmt->close();
    }
}

include "includes/header.php";
?>
<a class="btn btn-outline-secondary btn-sm mb-3" href="dashboard.php">Back to Dashboard</a>

<div class="row justify-content-center">
    <div class="col-md-9 col-lg-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 mb-3">Add Item</h2>

                <?php foreach ($errors as $error): ?>
                    <div class="alert alert-danger py-2"><?php echo e($error); ?></div>
                <?php endforeach; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input class="form-control" type="text" name="title" value="<?php echo e($_POST["title"] ?? ""); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="4"><?php echo e($_POST["description"] ?? ""); ?></textarea>
                    </div>

                    <button class="btn btn-success" type="submit">Save Item</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include "includes/footer.php"; ?>

