<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../db_connect.php';

$message = '';

// --- ADD MEMBER ---
if (isset($_POST['add_member'])) {
    $name = trim($conn->real_escape_string($_POST['name']));
    if (!empty($name)) {
        $conn->query("INSERT INTO marquee_members (name) VALUES ('$name')");
        $message = "Member added successfully!";
    }
}

// --- DELETE MEMBER ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM marquee_members WHERE id=$id");
    header("Location: manage_marquee.php");
    exit;
}

// Fetch all members
$members = $conn->query("SELECT * FROM marquee_members ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Marquee Members</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .admin-card { background: white; border-radius: 12px; padding: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .member-badge { font-size: 1rem; padding: 10px 15px; border-radius: 50px; background: #e0f7fa; color: #006064; display: inline-flex; align-items: center; gap: 10px; margin: 5px; }
        .delete-btn { color: #d32f2f; cursor: pointer; transition: 0.2s; }
        .delete-btn:hover { color: #b71c1c; transform: scale(1.2); }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">Manage Marquee Members</h2>
        <a href="index.php" class="btn btn-outline-secondary rounded-pill">Back to Dashboard</a>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="admin-card">
                <h5 class="mb-3">Add New Member</h5>
                <?php if($message): ?><div class="alert alert-success py-2 small"><?php echo $message; ?></div><?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label text-muted small">Member Name (Malayalam/English)</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. റഫീഖ് കളത്തിൽ" required>
                    </div>
                    <button type="submit" name="add_member" class="btn btn-primary w-100 rounded-pill">Add to List</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="admin-card">
                <h5 class="mb-3">Current Members List (<?php echo $members->num_rows; ?>)</h5>
                <div class="d-flex flex-wrap">
                    <?php if($members->num_rows > 0): ?>
                        <?php while($row = $members->fetch_assoc()): ?>
                            <div class="member-badge border">
                                <span class="fw-bold"><?php echo htmlspecialchars($row['name']); ?></span>
                                <a href="?delete=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Remove this member?')" title="Remove">
                                    <i class="fas fa-times-circle"></i>
                                </a>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <p class="text-muted text-center w-100 py-3">No members added yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>