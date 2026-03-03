<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('location: login.php');
    exit;
}
require_once '../db_connect.php';
require_once 'image_handler.php';

$message = '';
$edit_item = null;
$table_name = 'news';

// Initialize image handler
$imageHandler = new ImageHandler('../uploads/', '../cache/');
$imageHandler->setCompressionQuality(70);
$imageHandler->setMaxDimensions(800, 800);

// --- HANDLE CRUD OPERATIONS ---

// 1. ADD NEW
if (isset($_POST['add_item'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $publish_date = $_POST['publish_date'];
    $category = $conn->real_escape_string($_POST['category']);
    
    // Checkbox handling (if checked = 1, else = 0)
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_trending = isset($_POST['is_trending']) ? 1 : 0;

    $image_url = $imageHandler->handleUpload($_FILES['image_file']);

    $sql = "INSERT INTO $table_name (title, content, publish_date, category, image_url, is_featured, is_trending) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssii", $title, $content, $publish_date, $category, $image_url, $is_featured, $is_trending);
    
    if ($stmt->execute()) {
        $message = "News item added successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }
    $stmt->close();
}

// 2. EDIT ITEM
if (isset($_GET['edit_id'])) {
    $id = $_GET['edit_id'];
    $stmt = $conn->prepare("SELECT * FROM $table_name WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows == 1) {
        $edit_item = $result->fetch_assoc();
    }
    $stmt->close();
}

// 3. UPDATE ITEM
if (isset($_POST['update_item'])) {
    $id = $_POST['id'];
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $publish_date = $_POST['publish_date'];
    $category = $conn->real_escape_string($_POST['category']);
    $existing_image = $_POST['existing_image'];
    
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $is_trending = isset($_POST['is_trending']) ? 1 : 0;

    $image_url = $imageHandler->handleUpload($_FILES['image_file'], $existing_image);

    $sql = "UPDATE $table_name SET title=?, content=?, publish_date=?, category=?, image_url=?, is_featured=?, is_trending=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssiii", $title, $content, $publish_date, $category, $image_url, $is_featured, $is_trending, $id);
    
    if ($stmt->execute()) {
        $message = "News item updated successfully!";
        header('location: manage-news1.php');
        exit;
    } else {
        $message = "Error updating record: " . $stmt->error;
    }
    $stmt->close();
}

// 4. DELETE ITEM
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    // Delete file logic here (optional based on your preference)
    $stmt = $conn->prepare("DELETE FROM $table_name WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "News item deleted successfully!";
    } else {
        $message = "Error deleting record: " . $stmt->error;
    }
    $stmt->close();
}

$items_result = $conn->query("SELECT * FROM $table_name ORDER BY publish_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage News</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4"><i class="fas fa-newspaper me-2"></i> Manage News</h2>
        <a href="index.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

        <?php if ($message): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="card mb-4 shadow">
            <div class="card-header bg-primary text-white">
                <?php echo $edit_item ? 'Edit News' : 'Add News'; ?>
            </div>
            <div class="card-body">
                <form action="manage-news1.php" method="POST" enctype="multipart/form-data">
                    <?php if ($edit_item): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_item['id']; ?>">
                        <input type="hidden" name="existing_image" value="<?php echo $edit_item['image_url']; ?>">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" value="<?php echo $edit_item ? htmlspecialchars($edit_item['title']) : ''; ?>" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Date</label>
                            <input type="date" class="form-control" name="publish_date" value="<?php echo $edit_item ? htmlspecialchars($edit_item['publish_date']) : date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Category</label>
                            <input type="text" class="form-control" name="category" value="<?php echo $edit_item ? htmlspecialchars($edit_item['category']) : ''; ?>" placeholder="e.g. Events">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea class="form-control" name="content" rows="5" required><?php echo $edit_item ? htmlspecialchars($edit_item['content']) : ''; ?></textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Image</label>
                            <input type="file" class="form-control" name="image_file" accept="image/*">
                        </div>
                        <div class="col-md-6 d-flex align-items-center mt-4">
                            <div class="form-check me-3">
                                <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" <?php echo ($edit_item && $edit_item['is_featured'] == 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label fw-bold" for="is_featured">Set as Featured Hero</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_trending" id="is_trending" value="1" <?php echo ($edit_item && $edit_item['is_trending'] == 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label fw-bold" for="is_trending">Show in Trending</label>
                            </div>
                        </div>
                    </div>

                    <button type="submit" name="<?php echo $edit_item ? 'update_item' : 'add_item'; ?>" class="btn btn-primary">Save News</button>
                    <?php if ($edit_item): ?>
                        <a href="manage-news1.php" class="btn btn-warning">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Tags</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $items_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($row['publish_date'])); ?></td>
                        <td>
                            <?php if($row['is_featured']) echo '<span class="badge bg-warning text-dark me-1">Featured</span>'; ?>
                            <?php if($row['is_trending']) echo '<span class="badge bg-info text-dark">Trending</span>'; ?>
                        </td>
                        <td>
                            <a href="manage-news1.php?edit_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="manage-news1.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>