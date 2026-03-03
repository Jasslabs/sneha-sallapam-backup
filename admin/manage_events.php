<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('location: login.php');
    exit;
}
require_once '../db_connect.php';




$message = '';
$edit_item = null;
$table_name = 'events';

// --- HANDLE CRUD OPERATIONS (similar logic to manage_news) ---

// 1. ADD NEW
if (isset($_POST['add_item'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $description = $conn->real_escape_string($_POST['description']);
    $event_date = $_POST['event_date'];
    $location = $conn->real_escape_string($_POST['location']);
    $event_time = $_POST['event_time'];

    $sql = "INSERT INTO $table_name (title, description, event_date, location, event_time) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $title, $description, $event_date, $location, $event_time);
    
    if ($stmt->execute()) {
        $message = "Event added successfully!";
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
    $description = $conn->real_escape_string($_POST['description']);
    $event_date = $_POST['event_date'];
    $location = $conn->real_escape_string($_POST['location']);
    $event_time = $_POST['event_time'];

    $sql = "UPDATE $table_name SET title=?, description=?, event_date=?, location=?, event_time=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $title, $description, $event_date, $location, $event_time, $id);
    
    if ($stmt->execute()) {
        $message = "Event updated successfully!";
        header('location: manage_events.php');
        exit;
    } else {
        $message = "Error updating record: " . $stmt->error;
    }
    $stmt->close();
}

// 4. DELETE ITEM
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $stmt = $conn->prepare("DELETE FROM $table_name WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $message = "Event deleted successfully!";
    } else {
        $message = "Error deleting record: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch all events for display
$items_result = $conn->query("SELECT * FROM $table_name ORDER BY event_date ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4"><i class="fas fa-calendar-alt me-2"></i> Manage Events-Please add events for a future date. Otherwise won't be shown in main page</h2>
        <a href="index.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left me-2"></i> Back to Dashboard</a>

        <?php if ($message): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="card mb-4 shadow">
            <div class="card-header bg-primary text-white">
                <?php echo $edit_item ? 'Edit Event: ' . htmlspecialchars($edit_item['title']) : 'Add New Event'; ?>
            </div>
            <div class="card-body">
                <form action="manage_events.php" method="POST">
                    <?php if ($edit_item): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_item['id']; ?>">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="title" class="form-label">Event Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="<?php echo $edit_item ? htmlspecialchars($edit_item['title']) : ''; ?>" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="event_date" class="form-label">Date</label>
                            <input type="date" class="form-control" id="event_date" name="event_date" value="<?php echo $edit_item ? htmlspecialchars($edit_item['event_date']) : date('Y-m-d'); ?>" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="event_time" class="form-label">Time (Optional)</label>
                            <input type="time" class="form-control" id="event_time" name="event_time" value="<?php echo $edit_item ? htmlspecialchars($edit_item['event_time']) : ''; ?>">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="location" class="form-label">Location/Venue</label>
                        <input type="text" class="form-control" id="location" name="location" value="<?php echo $edit_item ? htmlspecialchars($edit_item['location']) : ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required><?php echo $edit_item ? htmlspecialchars($edit_item['description']) : ''; ?></textarea>
                    </div>

                    <button type="submit" name="<?php echo $edit_item ? 'update_item' : 'add_item'; ?>" class="btn btn-primary">
                        <?php echo $edit_item ? 'Update Event' : 'Add Event'; ?>
                    </button>
                    <?php if ($edit_item): ?>
                        <a href="manage_events.php" class="btn btn-warning">Cancel Edit</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <h3 class="mt-5">Existing Events</h3>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Date & Time</th>
                    <th>Location</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $items_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($row['event_date'])) . (isset($row['event_time']) ? ' at ' . date('h:i A', strtotime($row['event_time'])) : ''); ?></td>
                        <td><?php echo htmlspecialchars($row['location']); ?></td>
                        <td>
                            <a href="manage_events.php?edit_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning me-2"><i class="fas fa-edit"></i> Edit</a>
                            <a href="manage_events.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this event?');"><i class="fas fa-trash-alt"></i> Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>