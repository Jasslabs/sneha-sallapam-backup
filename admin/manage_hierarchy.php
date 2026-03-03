<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('location: login.php');
    exit;
}
require_once '../db_connect.php';


$message = '';
$edit_item = null;
$table_name = 'hierarchy';
$upload_dir = '../uploads/'; // Directory to store images

// Ensure upload directory exists
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// --- HELPER FUNCTION FOR FILE UPLOAD (Reused from previous steps) ---
function handleFileUpload($fileArray, $targetDir, $currentImage = '') {
    if (isset($fileArray) && $fileArray['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $fileArray['tmp_name'];
        $fileName = time() . '_' . basename($fileArray['name']); // Unique name
        $dest_path = $targetDir . $fileName;
        
        // Allow certain file formats
        $fileType = strtolower(pathinfo($dest_path, PATHINFO_EXTENSION));
        $allowedTypes = array('jpg', 'jpeg', 'png', 'gif', 'webp');
        
        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                // Return relative path for DB
                return 'uploads/' . $fileName; 
            }
        }
    }
    return $currentImage; // Return old image if no new file uploaded or error
}

// --- HELPER: Fetch all members (for the Parent dropdown) ---
$members_query = $conn->query("SELECT id, name, role FROM $table_name ORDER BY id ASC");
$all_members = [];
while ($member = $members_query->fetch_assoc()) {
    $all_members[] = $member;
}

// --- HANDLE CRUD OPERATIONS ---

// 1. ADD NEW
if (isset($_POST['add_item'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $role = $conn->real_escape_string($_POST['role']);
    $parent_id = $_POST['parent_id'] !== '' ? (int)$_POST['parent_id'] : NULL;
    
    // Handle Image Upload
    $image_url = handleFileUpload($_FILES['image_file'], $upload_dir);

    $sql = "INSERT INTO $table_name (name, role, parent_id, image_url) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssis", $name, $role, $parent_id, $image_url);

    if ($stmt->execute()) {
        $message = "Hierarchy member added successfully!";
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
    $name = $conn->real_escape_string($_POST['name']);
    $role = $conn->real_escape_string($_POST['role']);
    $parent_id = $_POST['parent_id'] !== '' ? (int)$_POST['parent_id'] : NULL;
    $existing_image = $_POST['existing_image']; // Get old path
    
    // Handle Image Upload (Will return new path or existing path)
    $image_url = handleFileUpload($_FILES['image_file'], $upload_dir, $existing_image);

    $sql = "UPDATE $table_name SET name=?, role=?, parent_id=?, image_url=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisi", $name, $role, $parent_id, $image_url, $id);
    
    if ($stmt->execute()) {
        $message = "Hierarchy member updated successfully!";
        header('location: manage_hierarchy.php');
        exit;
    } else {
        $message = "Error updating record: " . $stmt->error;
    }
    $stmt->close();
}

// 4. DELETE ITEM
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    
    // Fetch image path to delete file
    $check = $conn->query("SELECT image_url FROM $table_name WHERE id=$id");
    if($check_row = $check->fetch_assoc()){
        if(!empty($check_row['image_url']) && file_exists('../' . $check_row['image_url'])){
            unlink('../' . $check_row['image_url']);
        }
    }
    
    $stmt = $conn->prepare("DELETE FROM $table_name WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        // Also remove parent_id reference for any children
        $conn->query("UPDATE $table_name SET parent_id = NULL WHERE parent_id = $id");
        $message = "Hierarchy member deleted successfully! Children reassigned to no parent.";
    } else {
        $message = "Error deleting record: " . $stmt->error;
    }
    $stmt->close();
}

// Fetch all members for display
$items_result = $conn->query("SELECT h1.id, h1.name, h1.role, h1.image_url, h2.name AS parent_name
                             FROM hierarchy h1
                             LEFT JOIN hierarchy h2 ON h1.parent_id = h2.id
                             ORDER BY h1.id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Hierarchy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4"><i class="fas fa-sitemap me-2"></i> Manage Organization Hierarchy</h2>
        <a href="index.php" class="btn btn-secondary mb-3"><i class="fas fa-arrow-left me-2"></i> Back to Dashboard</a>

        <?php if ($message): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <div class="card mb-4 shadow">
            <div class="card-header bg-primary text-white">
                <?php echo $edit_item ? 'Edit Member: ' . htmlspecialchars($edit_item['name']) : 'Add New Member'; ?>
            </div>
            <div class="card-body">
                <form action="manage_hierarchy.php" method="POST" enctype="multipart/form-data">
                    <?php if ($edit_item): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_item['id']; ?>">
                        <input type="hidden" name="existing_image" value="<?php echo $edit_item['image_url']; ?>">
                    <?php endif; ?>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?php echo $edit_item ? htmlspecialchars($edit_item['name']) : ''; ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="role" class="form-label">Role</label>
                            <input type="text" class="form-control" id="role" name="role" value="<?php echo $edit_item ? htmlspecialchars($edit_item['role']) : ''; ?>" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="parent_id" class="form-label">Reports To (Parent)</label>
                            <select class="form-select" id="parent_id" name="parent_id">
                                <option value="">-- No Parent (e.g., President) --</option>
                                <?php foreach ($all_members as $member): ?>
                                    <?php 
                                        // Prevent a member from being their own parent
                                        if ($edit_item && $member['id'] == $edit_item['id']) continue; 
                                        
                                        $selected = ($edit_item && $edit_item['parent_id'] == $member['id']) ? 'selected' : '';
                                    ?>
                                    <option value="<?php echo $member['id']; ?>" <?php echo $selected; ?>>
                                        <?php echo htmlspecialchars($member['name']) . ' (' . htmlspecialchars($member['role']) . ')'; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image_file" class="form-label">Member Image</label>
                        <input type="file" class="form-control" id="image_file" name="image_file" accept="image/*">
                        <?php if ($edit_item && !empty($edit_item['image_url'])): ?>
                            <div class="mt-2">
                                <small>Current Image:</small><br>
                                <img src="../<?php echo htmlspecialchars($edit_item['image_url']); ?>" alt="Current Image" style="max-height: 50px; border-radius: 5px;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" name="<?php echo $edit_item ? 'update_item' : 'add_item'; ?>" class="btn btn-primary">
                        <?php echo $edit_item ? 'Update Member' : 'Add Member'; ?>
                    </button>
                    <?php if ($edit_item): ?>
                        <a href="manage_hierarchy.php" class="btn btn-warning">Cancel Edit</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <h3 class="mt-5">Existing Hierarchy Members</h3>
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Image</th> <th>Name</th>
                    <th>Role</th>
                    <th>Reports To</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $items_result->fetch_assoc()): ?>
                    <tr>
                        <td style="width: 80px;">
                            <?php if(!empty($row['image_url'])): ?>
                                <img src="../<?php echo htmlspecialchars($row['image_url']); ?>" alt="Img" style="width: 50px; height: 50px; object-fit: cover; border-radius: 50%;">
                            <?php else: ?>
                                <i class="fas fa-user-circle fa-2x text-muted"></i>
                            <?php endif; ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['role']); ?></td>
                        <td><?php echo $row['parent_name'] ? htmlspecialchars($row['parent_name']) : '<span class="badge bg-dark">N/A (Top Level)</span>'; ?></td>
                        <td>
                            <a href="manage_hierarchy.php?edit_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning me-2"><i class="fas fa-edit"></i> Edit</a>
                            <a href="manage_hierarchy.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('WARNING: Deleting this member will remove their reporting link. Are you sure?');"><i class="fas fa-trash-alt"></i> Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>