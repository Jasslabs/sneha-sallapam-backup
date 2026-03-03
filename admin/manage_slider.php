<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../db_connect.php';

$message = '';
$messageType = '';

// --- HANDLE UPLOAD ---
if (isset($_POST['add_slide'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $subtitle = $conn->real_escape_string($_POST['subtitle']);
    
    // Image Upload
    $targetDir = "../uploads/slider/";
    if (!file_exists($targetDir)) { mkdir($targetDir, 0777, true); }
    
    $fileName = time() . '_' . basename($_FILES["slide_image"]["name"]);
    $targetFilePath = $targetDir . $fileName;
    $dbFilePath = "uploads/slider/" . $fileName;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
    
    $allowTypes = array('jpg', 'png', 'jpeg', 'webp');
    
    if (in_array($fileType, $allowTypes)) {
        if (move_uploaded_file($_FILES["slide_image"]["tmp_name"], $targetFilePath)) {
            $sql = "INSERT INTO slider_images (image_path, title, subtitle) VALUES ('$dbFilePath', '$title', '$subtitle')";
            if ($conn->query($sql)) {
                $message = "Slide added successfully!";
                $messageType = "success";
            } else {
                $message = "Database Error.";
                $messageType = "danger";
            }
        } else {
            $message = "Error uploading file.";
            $messageType = "danger";
        }
    } else {
        $message = "Only JPG, JPEG, PNG & WEBP files are allowed.";
        $messageType = "danger";
    }
}

// --- HANDLE DELETE ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $query = $conn->query("SELECT image_path FROM slider_images WHERE id=$id");
    if ($row = $query->fetch_assoc()) {
        if (file_exists("../" . $row['image_path'])) {
            unlink("../" . $row['image_path']); // Delete file
        }
    }
    $conn->query("DELETE FROM slider_images WHERE id=$id");
    header("Location: manage_slider.php");
    exit;
}

$slides = $conn->query("SELECT * FROM slider_images ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Slider</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .slide-preview { width: 100%; height: 150px; object-fit: cover; border-radius: 8px; }
        .admin-card { background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">Manage Carousel Slider</h2>
        <a href="index.php" class="btn btn-outline-secondary rounded-pill">Back to Dashboard</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?php echo $messageType; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="admin-card">
                <h5 class="mb-3">Add New Slide</h5>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Image (Landscape preferred)</label>
                        <input type="file" name="slide_image" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Heading (Optional)</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Welcome">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subtitle (Optional)</label>
                        <input type="text" name="subtitle" class="form-control" placeholder="e.g. To our website">
                    </div>
                    <button type="submit" name="add_slide" class="btn btn-primary w-100">Upload Slide</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="row g-3">
                <?php if($slides->num_rows > 0): ?>
                    <?php while($row = $slides->fetch_assoc()): ?>
                        <div class="col-md-6">
                            <div class="admin-card p-3 position-relative">
                                <img src="../<?php echo htmlspecialchars($row['image_path']); ?>" class="slide-preview mb-2">
                                <h6 class="fw-bold mb-1"><?php echo $row['title'] ? htmlspecialchars($row['title']) : 'No Title'; ?></h6>
                                <p class="small text-muted mb-0"><?php echo htmlspecialchars($row['subtitle']); ?></p>
                                
                                <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2" onclick="return confirm('Delete this slide?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12"><p class="text-center text-muted">No slides uploaded yet.</p></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>