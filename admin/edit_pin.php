<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) { header('Location: login.php'); exit; }
require_once '../db_connect.php';

$id = intval($_GET['id']);
$message = '';

// Fetch existing data
$result = $conn->query("SELECT * FROM pins WHERE id = $id");
if ($result->num_rows == 0) { echo "Pin not found."; exit; }
$pin = $result->fetch_assoc();

// --- HANDLE UPDATE ---
if (isset($_POST['update_pin'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $desc = $conn->real_escape_string($_POST['description']);
    $cat = $conn->real_escape_string($_POST['category']);
    $author = $conn->real_escape_string($_POST['author']);

    // Check if new image is uploaded
    if (!empty($_FILES['pin_image']['name'])) {
        $targetDir = "../uploads/pins/";
        $fileName = time() . '_' . basename($_FILES["pin_image"]["name"]);
        $targetFilePath = $targetDir . $fileName;
        
        if (move_uploaded_file($_FILES["pin_image"]["tmp_name"], $targetFilePath)) {
            // Delete old image
            if (file_exists("../" . $pin['image_path'])) unlink("../" . $pin['image_path']);
            
            // Update with new image path
            $dbPath = "uploads/pins/" . $fileName;
            $conn->query("UPDATE pins SET title='$title', description='$desc', category='$cat', author='$author', image_path='$dbPath' WHERE id=$id");
        }
    } else {
        // Update without changing image
        $conn->query("UPDATE pins SET title='$title', description='$desc', category='$cat', author='$author' WHERE id=$id");
    }
    
    header("Location: manage_pins.php"); // Redirect after save
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Pin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4 p-4">
                <div class="d-flex justify-content-between mb-4">
                    <h3>Edit Pin</h3>
                    <a href="manage_pins.php" class="btn btn-outline-secondary">Cancel</a>
                </div>

                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Current Image</label>
                            <img src="../<?php echo $pin['image_path']; ?>" class="img-fluid rounded border d-block mb-2">
                            <input type="file" name="pin_image" class="form-control form-control-sm">
                            <div class="form-text">Upload to replace</div>
                        </div>
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label>Title</label>
                                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($pin['title']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Category</label>
                                <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($pin['category']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Author</label>
                                <input type="text" name="author" class="form-control" value="<?php echo htmlspecialchars($pin['author']); ?>">
                            </div>
                            <div class="mb-3">
                                <label>Description</label>
                                <textarea name="description" class="form-control" rows="4"><?php echo htmlspecialchars($pin['description']); ?></textarea>
                            </div>
                            <button type="submit" name="update_pin" class="btn btn-danger w-100">Save Changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>