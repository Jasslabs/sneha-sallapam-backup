<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('location: login.php');
    exit;
}
require_once '../db_connect.php';
require_once 'image_handler.php'; // Using your ImageHandler class

$message = '';
$edit_item = null;
$table_name = 'hierarchy';

// Initialize Image Handler
$imageHandler = new ImageHandler('../uploads/', '../cache/');
$imageHandler->setCompressionQuality(80);
$imageHandler->setMaxDimensions(500, 500); // Avatars don't need to be huge

// --- HELPER: Fetch all members ---
$members_query = $conn->query("SELECT id, name, role FROM $table_name ORDER BY id ASC");
$all_members = [];
while ($member = $members_query->fetch_assoc()) {
    $all_members[] = $member;
}

// --- CRUD ---
if (isset($_POST['add_item']) || isset($_POST['update_item'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $role = $conn->real_escape_string($_POST['role']);
    $parent_id = $_POST['parent_id'] !== '' ? (int)$_POST['parent_id'] : NULL;
    
    // Handle Image
    if(isset($_POST['update_item'])) {
        $id = $_POST['id'];
        $existing_image = $_POST['existing_image'];
        $image_url = $imageHandler->handleUpload($_FILES['image_file'], $existing_image);
        
        $sql = "UPDATE $table_name SET name=?, role=?, parent_id=?, image_url=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssisi", $name, $role, $parent_id, $image_url, $id);
        $action = "Updated";
    } else {
        $image_url = $imageHandler->handleUpload($_FILES['image_file']);
        $sql = "INSERT INTO $table_name (name, role, parent_id, image_url) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssis", $name, $role, $parent_id, $image_url);
        $action = "Added";
    }

    if ($stmt->execute()) {
        $message = "Member $action successfully!";
        // Refresh page to clear form if adding
        if($action == "Added") { header('location: manage_hierarchy1.php'); exit; }
    } else {
        $message = "Error: " . $stmt->error;
    }
}

// DELETE
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $conn->query("UPDATE $table_name SET parent_id = NULL WHERE parent_id = $id"); // Unlink children
    $conn->query("DELETE FROM $table_name WHERE id = $id");
    header('location: manage_hierarchy1.php'); exit;
}

// EDIT FETCH
if (isset($_GET['edit_id'])) {
    $res = $conn->query("SELECT * FROM $table_name WHERE id = " . $_GET['edit_id']);
    $edit_item = $res->fetch_assoc();
}

$items_result = $conn->query("SELECT h1.*, h2.name AS parent_name FROM hierarchy h1 LEFT JOIN hierarchy h2 ON h1.parent_id = h2.id ORDER BY h1.parent_id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Hierarchy | Sunrise Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Embed the same Sunrise Theme CSS here */
        :root { --sun1: #ff6b6b; --sun2: #ff8a3d; --sun3: #ffb400; --bg-sun: #fff7f2; --text-sun: #1a1a1a; }
        body { font-family: 'Inter', sans-serif; background: var(--bg-sun); color: var(--text-sun); }
        .card-neo {
            border-radius: 14px; background: #fff; border: 1px solid rgba(255,200,140,0.45);
            box-shadow: 0 8px 24px rgba(255,140,63,0.07);
        }
        .btn-sun { background: linear-gradient(90deg, var(--sun1), var(--sun2)); color: white; border: none; font-weight: 600; }
        .btn-sun:hover { color: white; opacity: 0.9; transform: translateY(-2px); }
        .table-custom th { background: rgba(255, 138, 61, 0.1); color: var(--sun2); border: none; }
        .form-control:focus, .form-select:focus { border-color: var(--sun2); box-shadow: 0 0 0 0.25rem rgba(255, 138, 61, 0.25); }
    </style>
</head>
<body>


    
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold" style="color: var(--sun2);"><i class="fas fa-sitemap me-2"></i>Organization Structure</h2>
        <a href="index.php" class="btn btn-outline-dark rounded-pill px-4">Back to Dashboard</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4"><i class="fas fa-check-circle me-2"></i><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card-neo p-4 sticky-top" style="top: 20px;">
                <h5 class="fw-bold mb-3"><?php echo $edit_item ? 'Edit Member' : 'Add New Member'; ?></h5>
                
                <form action="manage_hierarchy1.php" method="POST" enctype="multipart/form-data">
                    <?php if ($edit_item): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_item['id']; ?>">
                        <input type="hidden" name="update_item" value="1">
                        <input type="hidden" name="existing_image" value="<?php echo $edit_item['image_url']; ?>">
                    <?php else: ?>
                        <input type="hidden" name="add_item" value="1">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label small text-muted fw-bold">Full Name</label>
                        <input type="text" class="form-control" name="name" value="<?php echo $edit_item['name'] ?? ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-muted fw-bold">Role / Position</label>
                        <input type="text" class="form-control" name="role" value="<?php echo $edit_item['role'] ?? ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-muted fw-bold">Reports To (Parent)</label>
                        <select class="form-select" name="parent_id">
                            <option value="">-- Top Leadership (No Parent) --</option>
                            <?php foreach ($all_members as $m): ?>
                                <?php if ($edit_item && $m['id'] == $edit_item['id']) continue; ?>
                                <option value="<?php echo $m['id']; ?>" <?php echo ($edit_item && $edit_item['parent_id'] == $m['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($m['name']); ?> (<?php echo htmlspecialchars($m['role']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small text-muted fw-bold">Profile Photo</label>
                        <input type="file" class="form-control" name="image_file" accept="image/*">
                        <?php if ($edit_item && !empty($edit_item['image_url'])): ?>
                            <div class="mt-2 p-2 bg-light rounded text-center">
                                <small class="d-block mb-1 text-muted">Current:</small>
                                <img src="../<?php echo $edit_item['image_url']; ?>" style="width:60px; height:60px; border-radius:50%; object-fit:cover;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-sun w-100 py-2 rounded-3 shadow-sm">
                        <?php echo $edit_item ? 'Update Member' : 'Add Member'; ?>
                    </button>
                    <?php if ($edit_item): ?>
                        <a href="manage_hierarchy1.php" class="btn btn-light w-100 mt-2 text-muted">Cancel</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card-neo p-4">
                <h5 class="fw-bold mb-3">Current Members</h5>
                <div class="table-responsive">
                    <table class="table table-hover table-custom align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th width="10%">Avatar</th>
                                <th>Name & Role</th>
                                <th>Reports To</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $items_result->fetch_assoc()): 
                                $img = !empty($row['image_url']) ? '../'.$row['image_url'] : 'https://ui-avatars.com/api/?name='.urlencode($row['name']);
                            ?>
                                <tr>
                                    <td><img src="<?php echo $img; ?>" class="rounded-circle border" width="45" height="45" style="object-fit:cover;"></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?php echo htmlspecialchars($row['name']); ?></div>
                                        <div class="small text-muted"><?php echo htmlspecialchars($row['role']); ?></div>
                                    </td>
                                    <td>
                                        <?php if($row['parent_name']): ?>
                                            <span class="badge bg-light text-dark border"><i class="fas fa-level-up-alt me-1"></i> <?php echo htmlspecialchars($row['parent_name']); ?></span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Top Level</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <a href="manage_hierarchy1.php?edit_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary border-0"><i class="fas fa-edit"></i></a>
                                        <a href="manage_hierarchy1.php?delete_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger border-0" onclick="return confirm('Delete this member?');"><i class="fas fa-trash-alt"></i></a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>