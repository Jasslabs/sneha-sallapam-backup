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
$imageHandler->setMaxDimensions(1200, 1200); // Larger size for gallery

// --- HANDLE CRUD OPERATIONS ---

// 1. ADD NEW NEWS + IMAGES
if (isset($_POST['add_item'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $publish_date = $_POST['publish_date'];
    $category = $conn->real_escape_string($_POST['category']);
    
    // Insert News Record first to get the ID
    $sql = "INSERT INTO $table_name (title, content, publish_date, category) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $title, $content, $publish_date, $category);
    
    if ($stmt->execute()) {
        $news_id = $conn->insert_id; // Get the ID of the new news item
        
        // Handle Multiple Images
        if (!empty($_FILES['image_files']['name'][0])) {
            $file_count = count($_FILES['image_files']['name']);
            for ($i = 0; $i < $file_count; $i++) {
                $file = [
                    'name' => $_FILES['image_files']['name'][$i],
                    'type' => $_FILES['image_files']['type'][$i],
                    'tmp_name' => $_FILES['image_files']['tmp_name'][$i],
                    'error' => $_FILES['image_files']['error'][$i],
                    'size' => $_FILES['image_files']['size'][$i]
                ];
                
                $image_path = $imageHandler->handleUpload($file);
                if ($image_path) {
                    $is_primary = ($i === 0) ? 1 : 0; // First image is primary
                    $conn->query("INSERT INTO news_images (news_id, image_path, is_primary) VALUES ($news_id, '$image_path', $is_primary)");
                }
            }
        }
        $message = "News item created successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }
    $stmt->close();
}

// 2. EDIT ITEM FETCH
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

// 3. UPDATE ITEM + ADD MORE IMAGES
if (isset($_POST['update_item'])) {
    $id = $_POST['id'];
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $publish_date = $_POST['publish_date'];
    $category = $conn->real_escape_string($_POST['category']);

    $sql = "UPDATE $table_name SET title=?, content=?, publish_date=?, category=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $title, $content, $publish_date, $category, $id);
    
    if ($stmt->execute()) {
        // Handle NEW Images Upload
        if (!empty($_FILES['image_files']['name'][0])) {
            $file_count = count($_FILES['image_files']['name']);
            for ($i = 0; $i < $file_count; $i++) {
                $file = [
                    'name' => $_FILES['image_files']['name'][$i],
                    'type' => $_FILES['image_files']['type'][$i],
                    'tmp_name' => $_FILES['image_files']['tmp_name'][$i],
                    'error' => $_FILES['image_files']['error'][$i],
                    'size' => $_FILES['image_files']['size'][$i]
                ];
                
                $image_path = $imageHandler->handleUpload($file);
                if ($image_path) {
                    $conn->query("INSERT INTO news_images (news_id, image_path, is_primary) VALUES ($id, '$image_path', 0)");
                }
            }
        }
        $message = "News updated successfully!";
        header('location: manage_news2.php?edit_id=' . $id . '&msg=updated');
        exit;
    } else {
        $message = "Error updating record: " . $stmt->error;
    }
    $stmt->close();
}

// 4. DELETE NEWS (Cascades via DB or manual cleanup)
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    
    // Cleanup images from server
    $imgs = $conn->query("SELECT image_path FROM news_images WHERE news_id=$id");
    while($row = $imgs->fetch_assoc()) {
        if(file_exists('../'.$row['image_path'])) unlink('../'.$row['image_path']);
    }
    
    // DB Delete (news_images will delete automatically if Foreign Key ON DELETE CASCADE is set, else delete manually)
    $conn->query("DELETE FROM news_images WHERE news_id = $id");
    $conn->query("DELETE FROM $table_name WHERE id = $id");
    
    $message = "News item deleted!";
}

// 5. DELETE SINGLE IMAGE (From Edit View)
if (isset($_GET['delete_img_id'])) {
    $img_id = $_GET['delete_img_id'];
    $news_id = $_GET['redirect_id'];
    
    $res = $conn->query("SELECT image_path FROM news_images WHERE id=$img_id");
    if ($row = $res->fetch_assoc()) {
        if (file_exists('../' . $row['image_path'])) unlink('../' . $row['image_path']);
    }
    $conn->query("DELETE FROM news_images WHERE id=$img_id");
    header("location: manage_news2.php?edit_id=$news_id");
    exit;
}

// Fetch all news items
$items_result = $conn->query("SELECT * FROM $table_name ORDER BY publish_date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage News (Multi-Image)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .img-thumb-container { position: relative; display: inline-block; margin: 5px; }
        .btn-delete-img { position: absolute; top: -5px; right: -5px; background: red; color: white; border-radius: 50%; padding: 2px 6px; font-size: 12px; cursor: pointer; border:none; }
    </style>
</head>
<body>
    <div class="container mt-5 mb-5">
        <h2 class="mb-4"><i class="fas fa-newspaper me-2"></i> Manage News (Multi-Image)</h2>
        <a href="index.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

        <?php if ($message || isset($_GET['msg'])): ?>
            <div class="alert alert-info"><?php echo $message ?: 'Action completed successfully'; ?></div>
        <?php endif; ?>

        <div class="card mb-5 shadow">
            <div class="card-header bg-primary text-white">
                <?php echo $edit_item ? 'Edit News: ' . htmlspecialchars($edit_item['title']) : 'Add New News'; ?>
            </div>
            <div class="card-body">
                <form action="manage_news2.php" method="POST" enctype="multipart/form-data">
                    <?php if ($edit_item): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_item['id']; ?>">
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
                            <input type="text" class="form-control" name="category" value="<?php echo $edit_item ? htmlspecialchars($edit_item['category']) : ''; ?>" placeholder="e.g., Events">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Content</label>
                        <textarea class="form-control" name="content" rows="5" required><?php echo $edit_item ? htmlspecialchars($edit_item['content']) : ''; ?></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Upload Images (Select Multiple)</label>
                        <input type="file" class="form-control" name="image_files[]" multiple accept="image/*">
                        <small class="text-muted">Hold Ctrl/Cmd to select multiple photos.</small>
                    </div>

                    <?php if ($edit_item): 
                        $news_id = $edit_item['id'];
                        $imgs = $conn->query("SELECT * FROM news_images WHERE news_id = $news_id");
                        if ($imgs->num_rows > 0):
                    ?>
                        <div class="mb-4 p-3 bg-light rounded">
                            <label class="form-label fw-bold d-block">Current Gallery:</label>
                            <?php while ($img = $imgs->fetch_assoc()): ?>
                                <div class="img-thumb-container">
                                    <img src="../<?php echo htmlspecialchars($img['image_path']); ?>" style="height: 100px; width: 100px; object-fit: cover; border-radius: 5px; border: 1px solid #ddd;">
                                    <a href="manage_news2.php?delete_img_id=<?php echo $img['id']; ?>&redirect_id=<?php echo $news_id; ?>" class="btn-delete-img" onclick="return confirm('Remove this image?');">X</a>
                                </div>
                            <?php endwhile; ?>
                        </div>
                    <?php endif; endif; ?>

                    <button type="submit" name="<?php echo $edit_item ? 'update_item' : 'add_item'; ?>" class="btn btn-primary w-100">
                        <?php echo $edit_item ? 'Save Changes' : 'Create News Item'; ?>
                    </button>
                    <?php if ($edit_item): ?>
                        <a href="manage_news2.php" class="btn btn-link w-100 mt-2">Cancel Edit</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <h4 class="mb-3">All News</h4>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Images</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $items_result->fetch_assoc()): 
                        // Count images for this item
                        $cnt_res = $conn->query("SELECT COUNT(*) as cnt FROM news_images WHERE news_id=" . $row['id']);
                        $cnt = $cnt_res->fetch_assoc()['cnt'];
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($row['publish_date'])); ?></td>
                            <td><span class="badge bg-secondary"><?php echo $cnt; ?> photos</span></td>
                            <td>
                                <a href="manage_news2.php?edit_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                <a href="manage_news2.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete news and all its photos?');"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>