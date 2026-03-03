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
$table_name = 'events';

// Init Image Handler
$imageHandler = new ImageHandler('../uploads/', '../cache/');
$imageHandler->setCompressionQuality(80);
$imageHandler->setMaxDimensions(800, 600);

// --- ADD NEW ---
if (isset($_POST['add_item'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $desc = $conn->real_escape_string($_POST['description']);
    $date = $_POST['event_date'];
    $loc = $conn->real_escape_string($_POST['location']);
    $time = $_POST['event_time'];
    $price = $_POST['price'];
    $cat = $_POST['category'];

    $image_url = $imageHandler->handleUpload($_FILES['image_file']);

    $sql = "INSERT INTO events (title, description, event_date, location, event_time, price, category, image_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssdss", $title, $desc, $date, $loc, $time, $price, $cat, $image_url);
    
    if ($stmt->execute()) $message = "Event added successfully!";
    else $message = "Error: " . $stmt->error;
}

// --- UPDATE ---
if (isset($_POST['update_item'])) {
    $id = $_POST['id'];
    $title = $conn->real_escape_string($_POST['title']);
    $desc = $conn->real_escape_string($_POST['description']);
    $date = $_POST['event_date'];
    $loc = $conn->real_escape_string($_POST['location']);
    $time = $_POST['event_time'];
    $price = $_POST['price'];
    $cat = $_POST['category'];
    $existing_image = $_POST['existing_image'];

    $image_url = $imageHandler->handleUpload($_FILES['image_file'], $existing_image);

    $sql = "UPDATE events SET title=?, description=?, event_date=?, location=?, event_time=?, price=?, category=?, image_url=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssdssi", $title, $desc, $date, $loc, $time, $price, $cat, $image_url, $id);
    
    if ($stmt->execute()) {
        header('location: manage_events1.php'); exit;
    } else {
        $message = "Error: " . $stmt->error;
    }
}

// --- DELETE ---
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    // Optional: Delete image file logic here
    $conn->query("DELETE FROM events WHERE id = $id");
    $message = "Event deleted!";
}

// --- FETCH EDIT ---
if (isset($_GET['edit_id'])) {
    $res = $conn->query("SELECT * FROM events WHERE id = " . $_GET['edit_id']);
    $edit_item = $res->fetch_assoc();
}

$items_result = $conn->query("SELECT * FROM events ORDER BY event_date ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between mb-4">
        <h2>Manage Events</h2>
        <div>
            <a href="manage_site_images.php" class="btn btn-info text-white me-2">Manage Static Images</a>
            <a href="index.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </div>

    <?php if ($message): ?><div class="alert alert-info"><?php echo $message; ?></div><?php endif; ?>

    <div class="card mb-4 shadow-sm p-4">
        <form action="manage_events1.php" method="POST" enctype="multipart/form-data">
            <?php if ($edit_item): ?>
                <input type="hidden" name="id" value="<?php echo $edit_item['id']; ?>">
                <input type="hidden" name="update_item" value="1">
                <input type="hidden" name="existing_image" value="<?php echo $edit_item['image_url']; ?>">
            <?php else: ?>
                <input type="hidden" name="add_item" value="1">
            <?php endif; ?>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Event Title</label>
                    <input type="text" class="form-control" name="title" value="<?php echo $edit_item['title'] ?? ''; ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select">
                        <?php 
                        $cats = ['conference', 'workshop', 'music', 'networking', 'sports'];
                        foreach($cats as $c) {
                            $sel = ($edit_item && $edit_item['category'] == $c) ? 'selected' : '';
                            echo "<option value='$c' $sel>" . ucfirst($c) . "</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Price ($)</label>
                    <input type="number" step="0.01" class="form-control" name="price" value="<?php echo $edit_item['price'] ?? '0.00'; ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Date</label>
                    <input type="date" class="form-control" name="event_date" value="<?php echo $edit_item['event_date'] ?? date('Y-m-d'); ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Time</label>
                    <input type="time" class="form-control" name="event_time" value="<?php echo $edit_item['event_time'] ?? ''; ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Location</label>
                    <input type="text" class="form-control" name="location" value="<?php echo $edit_item['location'] ?? ''; ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea class="form-control" name="description" rows="2" required><?php echo $edit_item['description'] ?? ''; ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Event Image</label>
                    <input type="file" class="form-control" name="image_file" accept="image/*">
                    <?php if ($edit_item && !empty($edit_item['image_url'])): ?>
                        <img src="../<?php echo $edit_item['image_url']; ?>" class="mt-2" width="100">
                    <?php endif; ?>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><?php echo $edit_item ? 'Update Event' : 'Create Event'; ?></button>
                    <?php if($edit_item): ?><a href="manage_events1.php" class="btn btn-light">Cancel</a><?php endif; ?>
                </div>
            </div>
        </form>
    </div>

    <table class="table table-bordered align-middle">
        <thead><tr><th>Image</th><th>Title</th><th>Date</th><th>Category</th><th>Actions</th></tr></thead>
        <tbody>
            <?php while($row = $items_result->fetch_assoc()): 
                $img = !empty($row['image_url']) ? '../'.$row['image_url'] : '';
            ?>
            <tr>
                <td width="80"><?php if($img) echo "<img src='$img' width='60'>"; ?></td>
                <td><?php echo htmlspecialchars($row['title']); ?></td>
                <td><?php echo date('M d, Y', strtotime($row['event_date'])); ?></td>
                <td><span class="badge bg-secondary"><?php echo ucfirst($row['category']); ?></span></td>
                <td>
                    <a href="manage_events1.php?edit_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="manage_events1.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>