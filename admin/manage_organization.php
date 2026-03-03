<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('location: login.php');
    exit;
}
require_once '../db_connect.php';
require_once 'image_handler.php'; 

// --- AJAX REORDER HANDLER ---
if (isset($_POST['action']) && $_POST['action'] === 'reorder') {
    header('Content-Type: application/json');
    $order = json_decode($_POST['order'], true);
    if ($order) {
        $stmt = $conn->prepare("UPDATE hierarchy SET sort_order = ? WHERE id = ?");
        foreach ($order as $position => $id) {
            $stmt->bind_param("ii", $position, $id);
            $stmt->execute();
        }
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
    exit; 
}

$message = '';
$edit_item = null;
$table_name = 'hierarchy';

// Image Handler
$imageHandler = new ImageHandler('../uploads/', '../cache/');
$imageHandler->setCompressionQuality(80);
$imageHandler->setMaxDimensions(500, 500); 

$categories = [
    'Leadership' => 'Leadership',
    'Executive Committee' => 'Executive Committee',
    'Admin Desk' => 'Admin Desk',
    'Advisory Board' => 'Advisory Board',
    'Bhavana Sallapam' => 'Bhavana Sallapam',
    'Department Heads' => 'Department Coordinators'
];

// --- CRUD ---
if (isset($_POST['save_member'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $role = $conn->real_escape_string($_POST['role']);
    $category = $conn->real_escape_string($_POST['category']);
    // New Department Field
    $department = isset($_POST['department']) ? $conn->real_escape_string($_POST['department']) : '';
    
    if(!empty($_POST['id'])) {
        // Update
        $id = $_POST['id'];
        $existing_image = $_POST['existing_image'];
        $image_url = $imageHandler->handleUpload($_FILES['image_file'], $existing_image);
        // Added department column to query
        $sql = "UPDATE $table_name SET name=?, role=?, category=?, department=?, image_url=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $name, $role, $category, $department, $image_url, $id);
    } else {
        // Insert
        $max_sort = $conn->query("SELECT MAX(sort_order) as m FROM $table_name")->fetch_assoc()['m'] ?? 0;
        $new_sort = $max_sort + 1;
        $image_url = $imageHandler->handleUpload($_FILES['image_file']);
        // Added department column to query
        $sql = "INSERT INTO $table_name (name, role, category, department, image_url, parent_id, sort_order) VALUES (?, ?, ?, ?, ?, 0, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $name, $role, $category, $department, $image_url, $new_sort);
    }

    if ($stmt->execute()) { header('location: manage_organization.php'); exit; }
    else { $message = "Error: " . $stmt->error; }
}

if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $conn->query("DELETE FROM $table_name WHERE id = $id");
    header('location: manage_organization.php'); exit;
}

if (isset($_GET['edit_id'])) {
    $res = $conn->query("SELECT * FROM $table_name WHERE id = " . $_GET['edit_id']);
    $edit_item = $res->fetch_assoc();
}

$members_by_cat = [];
$res = $conn->query("SELECT * FROM $table_name ORDER BY sort_order ASC");
while($row = $res->fetch_assoc()){
    $cat = $row['category'] ?: 'Bhavana Sallapam';
    $members_by_cat[$cat][] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Organization</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
    
    <style>
        :root { --sun1: #ff6b6b; --sun2: #ff8a3d; --bg-sun: #fff7f2; }
        body { background: var(--bg-sun); }
        .card-neo { border-radius: 14px; background: #fff; box-shadow: 0 8px 24px rgba(255,140,63,0.07); }
        .btn-sun { background: linear-gradient(90deg, var(--sun1), var(--sun2)); color: white; }
        .drag-handle { cursor: grab; padding: 10px; color: #ccc; }
        .drag-handle:hover { color: var(--sun2); }
        .sortable-ghost { background-color: #ffeeba !important; opacity: 0.5; }
    </style>
</head>
<body>

<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
  <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="toast-header"><strong class="me-auto text-success">Success</strong><button type="button" class="btn-close" data-bs-dismiss="toast"></button></div>
    <div class="toast-body">Order saved successfully!</div>
  </div>
</div>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <h2 class="fw-bold">Organization Structure</h2>
        <a href="index.php" class="btn btn-outline-dark rounded-pill px-4">Dashboard</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card-neo p-4 sticky-top" style="top: 20px;">
                <h5 class="fw-bold mb-3"><?php echo $edit_item ? 'Edit Member' : 'Add Member'; ?></h5>
                <form action="" method="POST" enctype="multipart/form-data">
                    <?php if ($edit_item): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_item['id']; ?>">
                        <input type="hidden" name="existing_image" value="<?php echo $edit_item['image_url']; ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Category</label>
                        <select class="form-select" name="category" id="categorySelect" required onchange="toggleDeptField()">
                            <?php foreach($categories as $key => $label): ?>
                                <option value="<?php echo $key; ?>" <?php echo ($edit_item && $edit_item['category'] == $key) ? 'selected' : ''; ?>>
                                    <?php echo $label; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                            <div class="mb-3" id="deptField" style="display:none;">
                                <label class="form-label small fw-bold text-primary">Select Sub-Department</label>
                                <select class="form-select border-primary" name="department">
                                    <option value="">-- Choose Department --</option>
                                    <?php 
                                    // Define your sub-departments here
                                    $sub_depts = [
                                        'ഭവന സല്ലാപം', 
                                        'സ്നേഹ സല്ലാപം', 
                                        'വനിതാ സല്ലാപം', 
                                        'സാന്ത്വന സല്ലാപം', 
                                        'കായിക സല്ലാപം', 
                                        'യാത്രാ സല്ലാപം',
                                        'ഇഷ്‌ക്കേ  മെഹ്ഫിൽ',
                                        'ഖുർആൻ പഠനം ',
                                        'ഫിറ്റ്നസ്  സല്ലാപം',
                                        'പാലിയേറ്റിവ്'
                                    ];
                                    foreach($sub_depts as $dept): 
                                        $selected = ($edit_item && $edit_item['department'] == $dept) ? 'selected' : '';
                                    ?>
                                        <option value="<?php echo $dept; ?>" <?php echo $selected; ?>>
                                            <?php echo $dept; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                             </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Name</label>
                        <input type="text" class="form-control" name="name" value="<?php echo $edit_item['name'] ?? ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Role</label>
                        <input type="text" class="form-control" name="role" value="<?php echo $edit_item['role'] ?? ''; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Photo</label>
                        <input type="file" class="form-control" name="image_file">
                    </div>

                    <button type="submit" name="save_member" class="btn btn-sun w-100"><?php echo $edit_item ? 'Update' : 'Add'; ?></button>
                    <?php if ($edit_item): ?><a href="manage_organization.php" class="btn btn-light w-100 mt-2">Cancel</a><?php endif; ?>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <?php foreach($categories as $catKey => $catLabel): ?>
                <div class="card-neo p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                        <h5 class="fw-bold mb-0"><?php echo $catLabel; ?></h5>
                        <small class="text-muted"><i class="fas fa-arrows-alt me-1"></i> Drag to sort</small>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table align-middle table-hover">
                            <tbody class="sortable-list">
                                <?php 
                                if(isset($members_by_cat[$catKey])): 
                                    foreach($members_by_cat[$catKey] as $m):
                                        $img = !empty($m['image_url']) ? '../'.$m['image_url'] : 'https://ui-avatars.com/api/?name='.urlencode($m['name']);
                                        $deptDisplay = !empty($m['department']) ? '<span class="badge bg-light text-dark border ms-2">'.$m['department'].'</span>' : '';
                                ?>
                                <tr data-id="<?php echo $m['id']; ?>" style="cursor: move;">
                                    <td width="40" class="text-center"><i class="fas fa-grip-vertical drag-handle"></i></td>
                                    <td width="50"><img src="<?php echo $img; ?>" class="rounded-circle" width="40" height="40" style="object-fit:cover;"></td>
                                    <td>
                                        <div class="fw-bold">
                                            <?php echo htmlspecialchars($m['name']); ?>
                                            <?php echo $deptDisplay; ?>
                                        </div>
                                        <div class="small text-muted"><?php echo htmlspecialchars($m['role']); ?></div>
                                    </td>
                                    <td class="text-end">
                                        <a href="manage_organization.php?edit_id=<?php echo $m['id']; ?>" class="btn btn-sm text-primary"><i class="fas fa-edit"></i></a>
                                        <a href="manage_organization.php?delete_id=<?php echo $m['id']; ?>" class="btn btn-sm text-danger" onclick="return confirm('Delete?');"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; else: ?>
                                    <tr><td colspan="4" class="text-muted small text-center py-3">No members here yet.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Toggle Department Field
function toggleDeptField() {
    const cat = document.getElementById('categorySelect').value;
    const div = document.getElementById('deptField');
    // Show only for Department Heads
    div.style.display = (cat === 'Department Heads') ? 'block' : 'none';
}
// Run on load in case of edit
toggleDeptField();

// Sortable Logic
document.addEventListener('DOMContentLoaded', function() {
    const sortables = document.querySelectorAll('.sortable-list');
    const toastEl = document.getElementById('liveToast');
    const toast = new bootstrap.Toast(toastEl);

    sortables.forEach(list => {
        new Sortable(list, {
            animation: 150,
            handle: 'tr', 
            ghostClass: 'sortable-ghost',
            forceFallback: true,
            onEnd: function () { saveOrder(); }
        });
    });

    function saveOrder() {
        let order = [];
        document.querySelectorAll('.sortable-list tr').forEach((row) => {
            if(row.dataset.id) order.push(row.dataset.id);
        });

        const formData = new FormData();
        formData.append('action', 'reorder');
        formData.append('order', JSON.stringify(order));

        fetch(window.location.href, { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => { if(data.status === 'success') toast.show(); });
    }
});
</script>

</body>
</html>