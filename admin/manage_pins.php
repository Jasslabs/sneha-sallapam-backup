<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../db_connect.php';

// --- HANDLE DELETION ---
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    
    // 1. Get image path to delete file from server
    $query = $conn->query("SELECT image_path FROM pins WHERE id = $id");
    if ($row = $query->fetch_assoc()) {
        $file_path = "../" . $row['image_path'];
        if (file_exists($file_path)) {
            unlink($file_path); // Delete file
        }
    }

    // 2. Delete from DB
    $conn->query("DELETE FROM pins WHERE id = $id");
    header("Location: manage_pins.php?msg=deleted");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Pins</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f5f5f5; }
        .pin-thumb { width: 60px; height: 60px; object-fit: cover; border-radius: 8px; }
        .table-card { background: white; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-danger"><i class="fab fa-pinterest me-2"></i>Manage Pins</h2>
        <div>
            <a href="add_pin.php" class="btn btn-danger rounded-pill me-2"><i class="fas fa-plus"></i> Add New</a>
            <a href="index.php" class="btn btn-outline-secondary rounded-pill">Dashboard</a>
        </div>
    </div>

    <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
        <div class="alert alert-success">Pin deleted successfully!</div>
    <?php endif; ?>

    <div class="table-card p-4">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Author</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = $conn->query("SELECT * FROM pins ORDER BY id DESC");
                if ($result->num_rows > 0):
                    while($row = $result->fetch_assoc()):
                ?>
                <tr>
                    <td><img src="../<?php echo $row['image_path']; ?>" class="pin-thumb"></td>
                    <td class="fw-bold"><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($row['category']); ?></span></td>
                    <td class="text-muted small"><?php echo htmlspecialchars($row['author']); ?></td>
                    <td class="text-end">
                        <a href="edit_pin.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="fas fa-edit"></i></a>
                        <a href="manage_pins.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure? This cannot be undone.')"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <?php endwhile; else: ?>
                <tr><td colspan="5" class="text-center py-4">No pins found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>