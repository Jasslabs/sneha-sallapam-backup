<?php
session_start();
// Security Check: Ensure only logged-in admins can access
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once '../db_connect.php'; // Adjust path if necessary

$message = '';
$messageType = '';

// Handle Form Submission
if (isset($_POST['submit_pin'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $category = $conn->real_escape_string($_POST['category']);
    $author = $conn->real_escape_string($_POST['author']);

    // Image Upload Logic
    $targetDir = "../uploads/pins/"; // Ensure this folder exists
    if (!file_exists($targetDir)) { mkdir($targetDir, 0777, true); }
    
    $fileName = time() . '_' . basename($_FILES["pin_image"]["name"]);
    $targetFilePath = $targetDir . $fileName;
    $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
    $dbFilePath = "uploads/pins/" . $fileName; // Path to store in DB

    $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'webp');

    if (in_array($fileType, $allowTypes)) {
        if (move_uploaded_file($_FILES["pin_image"]["tmp_name"], $targetFilePath)) {
            // Insert into Database
            $sql = "INSERT INTO pins (title, description, category, author, image_path) VALUES ('$title', '$description', '$category', '$author', '$dbFilePath')";
            
            if ($conn->query($sql)) {
                $message = "Pin added successfully!";
                $messageType = "success";
            } else {
                $message = "Database error: " . $conn->error;
                $messageType = "danger";
            }
        } else {
            $message = "Sorry, there was an error uploading your file.";
            $messageType = "danger";
        }
    } else {
        $message = "Sorry, only JPG, JPEG, PNG, GIF, & WEBP files are allowed.";
        $messageType = "danger";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Pin | Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #e60023; }
        body { background-color: #f5f5f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        
        .admin-container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        
        .form-label { font-weight: 600; color: #333; }
        .form-control, .form-select {
            border-radius: 12px;
            padding: 12px;
            border: 2px solid #eee;
        }
        .form-control:focus { border-color: var(--primary); box-shadow: none; }
        
        .btn-submit {
            background-color: var(--primary);
            color: white;
            border-radius: 24px;
            padding: 12px 30px;
            font-weight: 700;
            border: none;
            transition: all 0.3s;
        }
        .btn-submit:hover { background-color: #ad001a; color: white; transform: translateY(-2px); }
        
        .preview-area {
            width: 100%;
            height: 300px;
            background-color: #f9f9f9;
            border: 2px dashed #ddd;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 20px;
            cursor: pointer;
            position: relative;
        }
        .preview-area img { width: 100%; height: 100%; object-fit: contain; display: none; }
        .preview-placeholder { color: #999; text-align: center; }
        .preview-placeholder i { font-size: 48px; margin-bottom: 10px; display: block; }
    </style>
</head>
<body>

<div class="container">
    <div class="admin-container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold"><i class="fab fa-pinterest text-danger me-2"></i> Create Pin</h2>
            <a href="index.php" class="btn btn-outline-secondary rounded-pill">Back to Dashboard</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-5 mb-4">
                    <label class="form-label">Pin Image</label>
                    <div class="preview-area" onclick="document.getElementById('pin_image').click()">
                        <img id="imgPreview" src="#" alt="Preview">
                        <div class="preview-placeholder" id="placeholder">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span>Click to upload image</span>
                            <small class="d-block mt-2 text-muted">Recommend vertical aspect ratio</small>
                        </div>
                    </div>
                    <input type="file" name="pin_image" id="pin_image" class="d-none" accept="image/*" required onchange="readURL(this)">
                </div>

                <div class="col-md-7">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" name="title" id="title" placeholder="Add a title" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" name="description" id="description" rows="4" placeholder="What is your pin about?"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Category</label>
                            <input type="text" class="form-control" name="category" id="category" placeholder="e.g. Travel, Architecture, Nature" required>
                            <small class="text-muted">Type a new category or an existing one.</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="author" class="form-label">Author/Source</label>
                            <input type="text" class="form-control" name="author" value="Admin" required>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" name="submit_pin" class="btn btn-submit">Publish Pin</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Image Preview Logic
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imgPreview').src = e.target.result;
                document.getElementById('imgPreview').style.display = 'block';
                document.getElementById('placeholder').style.display = 'none';
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

</body>
</html>