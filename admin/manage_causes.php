<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('location: login.php');
    exit;
}
require_once '../db_connect.php';
require_once 'image_handler.php'; // Include the new handler

$message = '';
$edit_cause = null;

// Initialize image handler
// Initialize image handler with optimized settings
$imageHandler = new ImageHandler('../uploads/', '../cache/');

// Use lower quality for better compression
$imageHandler->setCompressionQuality(70); // 60-75 is optimal

// Smaller dimensions
$imageHandler->setMaxDimensions(800, 800); // Reduced from 1200

// $upload_dir = '../uploads/'; // Directory to store images

// // Ensure upload directory exists
// if (!is_dir($upload_dir)) {
//     mkdir($upload_dir, 0777, true);
// }

// // --- HELPER FUNCTION FOR FILE UPLOAD ---
// function handleFileUpload($fileArray, $targetDir, $currentImage = '') {
//     if (isset($fileArray) && $fileArray['error'] === UPLOAD_ERR_OK) {
//         $fileTmpPath = $fileArray['tmp_name'];
//         $fileName = time() . '_' . basename($fileArray['name']); // Unique name to prevent overwrites
//         $dest_path = $targetDir . $fileName;
        
//         // Allow certain file formats
//         $fileType = strtolower(pathinfo($dest_path, PATHINFO_EXTENSION));
//         $allowedTypes = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        
//         if (in_array($fileType, $allowedTypes)) {
//             if (move_uploaded_file($fileTmpPath, $dest_path)) {
//                 // Return relative path for database storage
//                 return 'uploads/' . $fileName; 
//             }
//         }
//     }
//     // Return the existing image if no new file was uploaded or if upload failed
//     return $currentImage; 
// }

// --- HANDLE CRUD OPERATIONS ---

// 1. ADD NEW CAUSE
if (isset($_POST['add_cause'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $desc = $conn->real_escape_string($_POST['description']);
    $goal = $_POST['goal_amount'];


    // Handle Image Upload with compression
    $image_url = $imageHandler->handleUpload($_FILES['image_file']);
    
    // Handle Image Upload
    // $image_url = handleFileUpload($_FILES['image_file'], $upload_dir);

    $sql = "INSERT INTO causes (title, description, goal_amount, image_url) VALUES ('$title', '$desc', '$goal', '$image_url')";
    if ($conn->query($sql) === TRUE) {
        $message = "Cause added successfully!";
    } else {
        $message = "Error: " . $conn->error;
    }
}

// 2. EDIT CAUSE (Fetch existing data)
if (isset($_GET['edit_id'])) {
    $id = $_GET['edit_id'];
    $result = $conn->query("SELECT * FROM causes WHERE id = $id");
    if ($result->num_rows == 1) {
        $edit_cause = $result->fetch_assoc();
    }
}

// 3. UPDATE CAUSE
if (isset($_POST['update_cause'])) {
    $id = $_POST['id'];
    $title = $conn->real_escape_string($_POST['title']);
    $desc = $conn->real_escape_string($_POST['description']);
    $goal = $_POST['goal_amount'];
    $raised = $_POST['raised_amount']; 
    $existing_image = $_POST['existing_image'];

    // Handle Image Upload with compression (replaces old image)
    $image_url = $imageHandler->handleUpload($_FILES['image_file'], $existing_image);


    // Handle Image Upload (Pass existing image in case no new file is chosen)
    // $image_url = handleFileUpload($_FILES['image_file'], $upload_dir, $existing_image);

    $sql = "UPDATE causes SET title='$title', description='$desc', goal_amount='$goal', raised_amount='$raised', image_url='$image_url' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        $message = "Cause updated successfully!";
        header('location: manage_causes.php'); // Redirect to clear the edit form
        exit;
    } else {
        $message = "Error updating record: " . $conn->error;
    }
}

// 4. DELETE CAUSE
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    
    // Optional: Delete the file from the server to save space
    $check = $conn->query("SELECT image_url FROM causes WHERE id=$id");
    if($check_row = $check->fetch_assoc()){
        if(!empty($check_row['image_url']) && file_exists('../' . $check_row['image_url'])){
            unlink('../' . $check_row['image_url']);
        }
    }

    $sql = "DELETE FROM causes WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        $message = "Cause deleted successfully!";
    } else {
        $message = "Error deleting record: " . $conn->error;
    }
}

// Fetch all causes for display
$causes_result = $conn->query("SELECT * FROM causes ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Causes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4"><i class="fas fa-hand-holding-usd me-2"></i> Manage Causes</h2>
        <a href="index.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left me-2"></i> Back to Dashboard</a>

        <?php if ($message): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="card mb-4 shadow">
            <div class="card-header bg-primary text-white">
                <?php echo $edit_cause ? 'Edit Cause: ' . $edit_cause['title'] : 'Add New Cause'; ?>
            </div>
            <div class="card-body">
                <form action="manage_causes.php" method="POST" enctype="multipart/form-data">
                    <?php if ($edit_cause): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_cause['id']; ?>">
                        <input type="hidden" name="existing_image" value="<?php echo $edit_cause['image_url']; ?>">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Cause Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="<?php echo $edit_cause ? $edit_cause['title'] : ''; ?>" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="goal_amount" class="form-label">Goal Amount ($)</label>
                            <input type="number" step="0.01" class="form-control" id="goal_amount" name="goal_amount" value="<?php echo $edit_cause ? $edit_cause['goal_amount'] : ''; ?>" required>
                        </div>
                        <?php if ($edit_cause): ?>
                        <div class="col-md-3 mb-3">
                            <label for="raised_amount" class="form-label">Raised Amount ($)</label>
                            <input type="number" step="0.01" class="form-control" id="raised_amount" name="raised_amount" value="<?php echo $edit_cause ? $edit_cause['raised_amount'] : ''; ?>">
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required><?php echo $edit_cause ? $edit_cause['description'] : ''; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="image_file" class="form-label">Cause Image</label>
                        <input type="file" class="form-control" id="image_file" name="image_file" accept="image/*">
                        <?php if ($edit_cause && !empty($edit_cause['image_url'])): ?>
                            <div class="mt-2">
                                <small>Current Image:</small><br>
                                <img src="../<?php echo htmlspecialchars($edit_cause['image_url']); ?>" alt="Current Image" style="max-height: 100px; border-radius: 5px;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" name="<?php echo $edit_cause ? 'update_cause' : 'add_cause'; ?>" class="btn btn-primary">
                        <?php echo $edit_cause ? 'Update Cause' : 'Add Cause'; ?>
                    </button>
                    <?php if ($edit_cause): ?>
                        <a href="manage_causes.php" class="btn btn-warning">Cancel Edit</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <h3 class="mt-5">Existing Causes</h3>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Goal</th>
                    <th>Raised</th>
                    <th>Progress</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $causes_result->fetch_assoc()): 
                    $progress = ($row['raised_amount'] / $row['goal_amount']) * 100;
                ?>
                    <tr>
                        <td style="width: 100px;">
                            <?php if(!empty($row['image_url'])): ?>
                                <img src="../<?php echo htmlspecialchars($row['image_url']); ?>" alt="Img" style="width: 80px; height: 50px; object-fit: cover; border-radius: 4px;">
                            <?php else: ?>
                                <span class="text-muted small">No Img</span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td>Rs.<?php echo number_format($row['goal_amount'], 2); ?></td>
                        <td>Rs.<?php echo number_format($row['raised_amount'], 2); ?></td>
                        <td>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-success" style="width: <?php echo min(100, $progress); ?>%;">
                                    <?php echo round($progress, 1); ?>%
                                </div>
                            </div>
                        </td>
                        <td>
                            <a href="manage_causes.php?edit_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning me-2"><i class="fas fa-edit"></i> Edit</a>
                            <a href="manage_causes.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this cause?');"><i class="fas fa-trash-alt"></i> Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>