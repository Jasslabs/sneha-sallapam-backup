<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('location: login.php');
    exit;
}
require_once '../db_connect.php';

$message = '';

// --- CRUD: ADD BENEFICIARY ---
if (isset($_POST['add_beneficiary'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $type = $conn->real_escape_string($_POST['type']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $location = $conn->real_escape_string($_POST['location']);
    
    $sql = "INSERT INTO beneficiaries (name, type, contact_info, location) VALUES ('$name', '$type', '$contact', '$location')";
    if ($conn->query($sql)) $message = "Beneficiary added successfully!";
}

// --- CRUD: LOG RESOURCE DISTRIBUTION ---
if (isset($_POST['log_impact'])) {
    $b_id = $_POST['beneficiary_id'];
    $r_type = $conn->real_escape_string($_POST['resource_type']);
    $r_val = $_POST['resource_value'];
    $date = $_POST['allotted_date'];
    $desc = $conn->real_escape_string($_POST['description']);

    $sql = "INSERT INTO impact_logs (beneficiary_id, resource_type, resource_value, allotted_date, description) VALUES ('$b_id', '$r_type', '$r_val', '$date', '$desc')";
    if ($conn->query($sql)) $message = "Resource allocation logged!";
}

// --- ANALYTICS DATA FETCHING ---

// 1. Total Impact Value
$total_val_res = $conn->query("SELECT SUM(resource_value) as total FROM impact_logs");
$total_value = $total_val_res->fetch_assoc()['total'] ?? 0;

// 2. Total Beneficiaries
$total_ben_res = $conn->query("SELECT COUNT(*) as total FROM beneficiaries");
$total_beneficiaries = $total_ben_res->fetch_assoc()['total'] ?? 0;

// 3. Recent Logs
$logs_res = $conn->query("SELECT i.*, b.name FROM impact_logs i JOIN beneficiaries b ON i.beneficiary_id = b.id ORDER BY i.allotted_date DESC LIMIT 5");

// 4. Fetch Beneficiaries for Dropdown
$ben_list = $conn->query("SELECT id, name FROM beneficiaries ORDER BY name ASC");

// 5. Chart Data: Spending by Month (Last 6 Months)
$chart_sql = "SELECT MONTHNAME(allotted_date) as m, SUM(resource_value) as val FROM impact_logs WHERE allotted_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH) GROUP BY MONTH(allotted_date) ORDER BY allotted_date ASC";
$chart_res = $conn->query($chart_sql);
$months = [];
$values = [];
while($row = $chart_res->fetch_assoc()){
    $months[] = $row['m'];
    $values[] = $row['val'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Impact & Resource Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root { --sun1: #ff6b6b; --sun2: #ff8a3d; --sun3: #ffb400; --bg-sun: #fff7f2; --text-sun: #1a1a1a; }
        body { font-family: 'Segoe UI', sans-serif; background: var(--bg-sun); color: var(--text-sun); }
        
        .card-neo {
            background: #fff; border: 1px solid rgba(255,200,140,0.45);
            border-radius: 16px; box-shadow: 0 8px 24px rgba(255,140,63,0.08);
            margin-bottom: 20px; transition: transform 0.2s;
        }
        .card-neo:hover { transform: translateY(-3px); }
        
        .stat-card { padding: 20px; display: flex; align-items: center; justify-content: space-between; }
        .stat-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: white; }
        
        .btn-sun { background: linear-gradient(90deg, var(--sun1), var(--sun2)); color: white; border: none; }
        .btn-sun:hover { color: white; opacity: 0.9; }
        
        .table-custom thead th { background: rgba(255, 138, 61, 0.1); color: var(--sun2); border: none; }
    </style>
</head>
<body>

<div class="container py-5">
    
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold" style="color: var(--sun2);"><i class="fas fa-chart-line me-2"></i>Impact Analytics</h2>
            <p class="text-muted mb-0">Track donations, resource allocation, and beneficiaries.</p>
        </div>
        <a href="index.php" class="btn btn-outline-dark rounded-pill">Back to Dashboard</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card-neo stat-card">
                <div>
                    <small class="text-muted fw-bold">TOTAL AID GIVEN</small>
                    <h2 class="fw-bold mb-0">₹<?php echo number_format($total_value); ?></h2>
                </div>
                <div class="stat-icon" style="background: var(--sun1);"><i class="fas fa-hand-holding-usd"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-neo stat-card">
                <div>
                    <small class="text-muted fw-bold">LIVES TOUCHED</small>
                    <h2 class="fw-bold mb-0"><?php echo $total_beneficiaries; ?></h2>
                </div>
                <div class="stat-icon" style="background: var(--sun2);"><i class="fas fa-users"></i></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-neo stat-card">
                <div>
                    <small class="text-muted fw-bold">THIS MONTH</small>
                    <h2 class="fw-bold mb-0">
                        <?php 
                            // Quick query for this month
                            $m_res = $conn->query("SELECT SUM(resource_value) as val FROM impact_logs WHERE MONTH(allotted_date) = MONTH(CURRENT_DATE())");
                            echo '₹' . number_format($m_res->fetch_assoc()['val'] ?? 0);
                        ?>
                    </h2>
                </div>
                <div class="stat-icon" style="background: var(--sun3);"><i class="fas fa-calendar-check"></i></div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        
        <div class="col-lg-8">
            
            <div class="card-neo p-4">
                <h5 class="fw-bold mb-4">Distribution Progress (6 Months)</h5>
                <canvas id="impactChart" style="height: 300px; width: 100%;"></canvas>
            </div>

            <div class="card-neo p-4 mt-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Recent Resource Allocations</h5>
                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#logModal">
                        <i class="fas fa-plus me-1"></i> Log New
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="table table-custom align-middle">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Beneficiary</th>
                                <th>Resource</th>
                                <th>Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($log = $logs_res->fetch_assoc()): ?>
                            <tr>
                                <td class="text-muted small"><?php echo date('M d, Y', strtotime($log['allotted_date'])); ?></td>
                                <td class="fw-bold"><?php echo htmlspecialchars($log['name']); ?></td>
                                <td><span class="badge bg-light text-dark border"><?php echo htmlspecialchars($log['resource_type']); ?></span></td>
                                <td class="text-success fw-bold">₹<?php echo number_format($log['resource_value']); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-neo p-4 sticky-top" style="top: 20px;">
                <h5 class="fw-bold mb-3">Add New Beneficiary</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small text-muted">Name / Org Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Type</label>
                        <select name="type" class="form-select">
                            <option value="Individual">Individual</option>
                            <option value="Family">Family</option>
                            <option value="School">School/Inst.</option>
                            <option value="Organization">Organization</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Contact Info</label>
                        <input type="text" name="contact" class="form-control" placeholder="Phone or Email">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small text-muted">Location</label>
                        <input type="text" name="location" class="form-control" placeholder="District/City">
                    </div>
                    <button type="submit" name="add_beneficiary" class="btn btn-sun w-100 py-2">Register Beneficiary</button>
                </form>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="logModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Log Resource Distribution</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Select Beneficiary</label>
                        <select name="beneficiary_id" class="form-select" required>
                            <?php 
                            $ben_list->data_seek(0); // Reset pointer
                            while($b = $ben_list->fetch_assoc()): ?>
                                <option value="<?php echo $b['id']; ?>"><?php echo htmlspecialchars($b['name']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label">Resource Type</label>
                            <select name="resource_type" class="form-select">
                                <option value="Food Kit">Food Kit</option>
                                <option value="Medical Aid">Medical Aid</option>
                                <option value="Education">Education Support</option>
                                <option value="Financial Aid">Direct Cash</option>
                                <option value="Clothing">Clothing</option>
                            </select>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label">Est. Value (₹)</label>
                            <input type="number" name="resource_value" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date Given</label>
                        <input type="date" name="allotted_date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description / Notes</label>
                        <textarea name="description" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="d-grid">
                        <button type="submit" name="log_impact" class="btn btn-sun">Save Record</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('impactChart').getContext('2d');
    const impactChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($months); ?>,
            datasets: [{
                label: 'Resources Distributed (₹)',
                data: <?php echo json_encode($values); ?>,
                borderColor: '#ff8a3d',
                backgroundColor: 'rgba(255, 138, 61, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, grid: { color: '#f0f0f0' } }, x: { grid: { display: false } } }
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>