<?php
require_once "includes/auth.php";

$message = cleanInput($_GET["message"] ?? "");

$stmt = $conn->prepare("SELECT id, title, description, created_at FROM items WHERE user_id = ? ORDER BY id DESC");
$stmt->bind_param("i", $_SESSION["user_id"]);
$stmt->execute();
$items = $stmt->get_result();

include "includes/header.php";
?>
<div class="d-flex flex-wrap gap-2 mb-4">
    <a class="btn btn-outline-primary btn-sm" href="dashboard.php">Dashboard</a>
    <a class="btn btn-outline-success btn-sm" href="add_item.php">Add Item</a>
    <a class="btn btn-outline-warning btn-sm" href="change_password.php">Change Password</a>
    <a class="btn btn-outline-danger btn-sm" href="logout.php">Logout</a>
</div>

<h2 class="h4 mb-3">Welcome, <?php echo e($_SESSION["username"]); ?></h2>

<?php if ($message !== ""): ?>
    <div class="alert alert-success"><?php echo e($message); ?></div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="h5 mb-3">Your Items</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Created At</th>
                    <th style="width: 150px;">Action</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($row = $items->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo e($row["title"]); ?></td>
                        <td><?php echo e($row["description"]); ?></td>
                        <td><?php echo e($row["created_at"]); ?></td>
                        <td>
                            <a class="btn btn-sm btn-primary" href="edit_item.php?id=<?php echo (int) $row["id"]; ?>">Edit</a>
                            <a class="btn btn-sm btn-danger" href="delete_item.php?id=<?php echo (int) $row["id"]; ?>" onclick="return confirm('Delete this item?')">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$stmt->close();
include "includes/footer.php";
?>

