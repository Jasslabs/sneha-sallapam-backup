<?php
require_once 'db_connect.php';

// Get ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$news_id = $_GET['id'];

// Fetch News Details
$stmt = $conn->prepare("SELECT * FROM news WHERE id = ?");
$stmt->bind_param("i", $news_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "News article not found.";
    exit;
}

$news = $result->fetch_assoc();
$date = new DateTime($news['publish_date']);

// Fetch All Images for this News Item
$img_stmt = $conn->prepare("SELECT image_path FROM news_images WHERE news_id = ? ORDER BY is_primary DESC, id ASC");
$img_stmt->bind_param("i", $news_id);
$img_stmt->execute();
$img_result = $img_stmt->get_result();
$images = [];
while ($row = $img_result->fetch_assoc()) {
    $images[] = $row['image_path'];
}

// Fallback if no images found
if (empty($images)) {
    $images[] = 'https://placehold.co/1200x600?text=No+Image';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($news['title']); ?> - Snehasallapam</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { font-family: 'Inter', sans-serif; background: #fafafa; }
        .news-header { margin-bottom: 2rem; }
        .news-meta { color: #6c757d; font-size: 0.9rem; margin-bottom: 1.5rem; }
        .news-content { line-height: 1.8; font-size: 1.1rem; color: #333; }
        
        /* Main Gallery Image */
        .main-image-container {
            width: 100%;
            height: 500px;
            overflow: hidden;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .main-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Thumbnails */
        .gallery-thumbs {
            display: flex;
            gap: 10px;
            overflow-x: auto;
            padding-bottom: 10px;
        }
        .thumb-img {
            width: 100px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            cursor: pointer;
            opacity: 0.6;
            transition: 0.3s;
            border: 2px solid transparent;
        }
        .thumb-img:hover, .thumb-img.active {
            opacity: 1;
            border-color: #0d6efd;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-light bg-white shadow-sm mb-5">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="index.php">
            <i class="fas fa-arrow-left me-2"></i> Back to Home
        </a>
    </div>
</nav>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <div class="news-header text-center">
                <span class="badge bg-primary mb-2"><?php echo htmlspecialchars($news['category']); ?></span>
                <h1 class="fw-bold display-5 mb-3"><?php echo htmlspecialchars($news['title']); ?></h1>
                <div class="news-meta">
                    <i class="far fa-calendar-alt me-2"></i> <?php echo $date->format('F d, Y'); ?>
                </div>
            </div>

            <div class="gallery-section mb-5">
                <div class="main-image-container">
                    <img id="mainDisplay" src="<?php echo htmlspecialchars($images[0]); ?>" class="main-image" alt="Main Image">
                </div>

                <?php if (count($images) > 1): ?>
                <div class="gallery-thumbs">
                    <?php foreach ($images as $index => $img): ?>
                        <img src="<?php echo htmlspecialchars($img); ?>" 
                             class="thumb-img <?php echo $index === 0 ? 'active' : ''; ?>" 
                             onclick="changeImage(this, '<?php echo htmlspecialchars($img); ?>')" 
                             alt="Thumbnail">
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <div class="news-content p-4 bg-white rounded shadow-sm">
                <?php 
                    // Preserve line breaks from text area
                    echo nl2br(htmlspecialchars($news['content'])); 
                ?>
            </div>

            <div class="mt-5 pt-4 border-top text-center">
                <p class="text-muted mb-3">Share this story</p>
                <button class="btn btn-outline-primary rounded-circle me-2"><i class="fab fa-facebook-f"></i></button>
                <button class="btn btn-outline-info rounded-circle me-2"><i class="fab fa-twitter"></i></button>
                <button class="btn btn-outline-success rounded-circle"><i class="fab fa-whatsapp"></i></button>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Simple script to switch main image when clicking thumbnails
    function changeImage(element, src) {
        // Change main image source
        document.getElementById('mainDisplay').src = src;
        
        // Update active class
        document.querySelectorAll('.thumb-img').forEach(img => img.classList.remove('active'));
        element.classList.add('active');
    }
</script>

</body>
</html>