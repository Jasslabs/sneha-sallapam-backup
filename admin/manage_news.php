<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('location: login.php');
    exit;
}
require_once '../db_connect.php';
require_once 'image_handler.php'; // Include the new handler


$message = '';
$edit_item = null;
$table_name = 'news';


// Initialize image handler
// Initialize image handler with optimized settings
$imageHandler = new ImageHandler('../uploads/', '../cache/');

// Use lower quality for better compression
$imageHandler->setCompressionQuality(70); // 60-75 is optimal

// Smaller dimensions
$imageHandler->setMaxDimensions(800, 800); // Reduced from 1200



// $upload_dir = '../uploads/'; // Directory to store images

// Ensure upload directory exists
// if (!is_dir($upload_dir)) {
//     mkdir($upload_dir, 0777, true);
// }

// // --- HELPER FUNCTION FOR FILE UPLOAD ---
// function handleFileUpload($fileArray, $targetDir, $currentImage = '') {
//     if (isset($fileArray) && $fileArray['error'] === UPLOAD_ERR_OK) {
//         $fileTmpPath = $fileArray['tmp_name'];
//         $fileName = time() . '_' . basename($fileArray['name']); // Unique name
//         $dest_path = $targetDir . $fileName;
        
//         // Allow certain file formats
//         $fileType = strtolower(pathinfo($dest_path, PATHINFO_EXTENSION));
//         $allowedTypes = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        
//         if (in_array($fileType, $allowedTypes)) {
//             if (move_uploaded_file($fileTmpPath, $dest_path)) {
//                 return 'uploads/' . $fileName; // Return relative path for DB
//             }
//         }
//     }
//     return $currentImage; // Return old image if no new file uploaded or error
// }

// --- HANDLE CRUD OPERATIONS ---

// 1. ADD NEW
if (isset($_POST['add_item'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $publish_date = $_POST['publish_date'];
    $category = $conn->real_escape_string($_POST['category']);



    // Handle Image Upload with compression
    $image_url = $imageHandler->handleUpload($_FILES['image_file']);

    // Handle Image Upload
    // $image_url = handleFileUpload($_FILES['image_file'], $upload_dir);

    $sql = "INSERT INTO $table_name (title, content, publish_date, category, image_url) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $title, $content, $publish_date, $category, $image_url);
    
    if ($stmt->execute()) {
        $message = "News item added successfully!";
    } else {
        $message = "Error: " . $stmt->error;
    }
    $stmt->close();
}

// 2. EDIT ITEM (Fetch existing data)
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

   // Handle Image Upload with compression (replaces old image)
    $image_url = $imageHandler->handleUpload($_FILES['image_file'], $existing_image);


    // Handle Image Upload (Pass existing image in case no new file is chosen)
    // $image_url = handleFileUpload($_FILES['image_file'], $upload_dir, $existing_image);

    $sql = "UPDATE $table_name SET title=?, content=?, publish_date=?, category=?, image_url=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $title, $content, $publish_date, $category, $image_url, $id);
    
    if ($stmt->execute()) {
        $message = "News item updated successfully!";
        header('location: manage_news.php');
        exit;
    } else {
        $message = "Error updating record: " . $stmt->error;
    }
    $stmt->close();
}

// 4. DELETE ITEM
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    
    // Optional: Delete the actual file from server
    $check = $conn->query("SELECT image_url FROM $table_name WHERE id=$id");
    if($check_row = $check->fetch_assoc()){
        if(!empty($check_row['image_url']) && file_exists('../' . $check_row['image_url'])){
            unlink('../' . $check_row['image_url']);
        }
    }

    $stmt = $conn->prepare("DELETE FROM $table_name WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "News item deleted successfully!";
    } else {
        $message = "Error deleting record: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch all news items for display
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
        <h2 class="mb-4"><i class="fas fa-newspaper me-2"></i> Manage News & Blog Posts</h2>
        <a href="index.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left me-2"></i> Back to Dashboard</a>

        <?php if ($message): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="card mb-4 shadow">
            <div class="card-header bg-primary text-white">
                <?php echo $edit_item ? 'Edit News Item: ' . htmlspecialchars($edit_item['title']) : 'Add New News Item'; ?>
            </div>
            <div class="card-body">
                <form action="manage_news.php" method="POST" enctype="multipart/form-data">
                    <?php if ($edit_item): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_item['id']; ?>">
                        <input type="hidden" name="existing_image" value="<?php echo $edit_item['image_url']; ?>">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="<?php echo $edit_item ? htmlspecialchars($edit_item['title']) : ''; ?>" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="publish_date" class="form-label">Publish Date</label>
                            <input type="date" class="form-control" id="publish_date" name="publish_date" value="<?php echo $edit_item ? htmlspecialchars($edit_item['publish_date']) : date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="category" class="form-label">Category</label>
                            <input type="text" class="form-control" id="category" name="category" value="<?php echo $edit_item ? htmlspecialchars($edit_item['category']) : ''; ?>" placeholder="e.g., Success Stories">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="content" class="form-label">Content</label>
                        <textarea class="form-control" id="content" name="content" rows="5" required><?php echo $edit_item ? htmlspecialchars($edit_item['content']) : ''; ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image_file" class="form-label">News Image</label>
                        <input type="file" class="form-control" id="image_file" name="image_file" accept="image/*">
                        <?php if ($edit_item && !empty($edit_item['image_url'])): ?>
                            <div class="mt-2">
                                <small>Current Image:</small><br>
                                <img src="../<?php echo htmlspecialchars($edit_item['image_url']); ?>" alt="Current Image" style="max-height: 100px; border-radius: 5px;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" name="<?php echo $edit_item ? 'update_item' : 'add_item'; ?>" class="btn btn-primary">
                        <?php echo $edit_item ? 'Update News' : 'Add News'; ?>
                    </button>
                    <?php if ($edit_item): ?>
                        <a href="manage_news.php" class="btn btn-warning">Cancel Edit</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <h3 class="mt-5">Existing News Items</h3>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Date</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $items_result->fetch_assoc()): ?>
                    <tr>
                        <td style="width: 100px;">
                            <?php if(!empty($row['image_url'])): ?>
                                <img src="../<?php echo htmlspecialchars($row['image_url']); ?>" alt="Img" style="width: 80px; height: 50px; object-fit: cover;">
                            <?php else: ?>
                                <span class="text-muted small">No Img</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($row['publish_date'])); ?></td>
                        <td><?php echo htmlspecialchars($row['category']); ?></td>
                        <td>
                            <a href="manage_news.php?edit_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning me-2"><i class="fas fa-edit"></i> Edit</a>
                            <a href="manage_news.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this news item?');"><i class="fas fa-trash-alt"></i> Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>