<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('location: login.php');
    exit;
}
require_once '../db_connect.php';
require_once 'image_handler.php';

$message = '';
$imageHandler = new ImageHandler('../uploads/', '../cache/');

// Defined Sections to Manage
$sections = [
    'events_hero' => 'Events Page Hero Image',
    'president_profile' => 'President Profile Photo',
    'secretary_profile' => 'Secretary Profile Photo',
    'treasurer_profile' => 'Treasurer Profile Photo'
];

// Handle Uploads
if (isset($_POST['upload_images'])) {
    foreach ($sections as $key => $label) {
        if (!empty($_FILES[$key]['name'])) {
            // Get existing image to replace
            $q = $conn->query("SELECT image_path FROM site_images WHERE section_key = '$key'");
            $existing = ($q->num_rows > 0) ? $q->fetch_assoc()['image_path'] : '';

            $path = $imageHandler->handleUpload($_FILES[$key], $existing);
            
            // Upsert (Insert or Update)
            $sql = "INSERT INTO site_images (section_key, image_path) VALUES ('$key', '$path') 
                    ON DUPLICATE KEY UPDATE image_path = '$path'";
            $conn->query($sql);
        }
    }
    $message = "Images updated successfully!";
}

// Fetch Current Images
$current_images = [];
$res = $conn->query("SELECT * FROM site_images");
while($row = $res->fetch_assoc()) {
    $current_images[$row['section_key']] = $row['image_path'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Site Images</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-5">
    <div class="d-flex justify-content-between mb-4">
        <h2>Manage Page Images</h2>
        <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>

    <?php if($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">
        <div class="row">
            <?php foreach($sections as $key => $label): 
                $img_src = !empty($current_images[$key]) ? '../'.$current_images[$key] : 'https://placehold.co/400x300?text=No+Image';
                // If it's an external link (unsplash), don't prepend ../
                if(strpos($current_images[$key], 'http') === 0) $img_src = $current_images[$key];
            ?>
            <div class="col-md-6 mb-4">
                <label class="form-label fw-bold"><?php echo $label; ?></label>
                <div class="d-flex align-items-center gap-3">
                    <img src="<?php echo $img_src; ?>" style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;">
                    <input type="file" name="<?php echo $key; ?>" class="form-control" accept="image/*">
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <button type="submit" name="upload_images" class="btn btn-primary">Save All Changes</button>
    </form>
</div>
</body>
</html>