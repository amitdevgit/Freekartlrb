<?php
require_once "includes/auth.php";

$id = (int) ($_GET["id"] ?? 0);
if ($id <= 0) {
    header("Location: dashboard.php");
    exit;
}

$stmt = $conn->prepare("SELECT id, title, description FROM items WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $id, $_SESSION["user_id"]);
$stmt->execute();
$result = $stmt->get_result();
$item = $result->fetch_assoc();
$stmt->close();

if (!$item) {
    header("Location: dashboard.php");
    exit;
}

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
        $stmt = $conn->prepare("UPDATE items SET title = ?, description = ? WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ssii", $title, $description, $id, $_SESSION["user_id"]);
        if ($stmt->execute()) {
            $stmt->close();
            header("Location: dashboard.php?message=Item updated successfully");
            exit;
        }
        $errors[] = "Could not update item.";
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
                <h2 class="h4 mb-3">Edit Item</h2>

                <?php foreach ($errors as $error): ?>
                    <div class="alert alert-danger py-2"><?php echo e($error); ?></div>
                <?php endforeach; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input class="form-control" type="text" name="title" value="<?php echo e($_POST["title"] ?? $item["title"]); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="4"><?php echo e($_POST["description"] ?? $item["description"]); ?></textarea>
                    </div>

                    <button class="btn btn-primary" type="submit">Update Item</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php include "includes/footer.php"; ?>

