<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('location: login.php');
    exit;
}
require_once '../db_connect.php';

$message = '';

// --- CRUD: ADD EXPENSE ---
if (isset($_POST['add_expense'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $cat = $_POST['category'];
    $amt = $_POST['amount'];
    $date = $_POST['date'];
    $desc = $conn->real_escape_string($_POST['desc']);

    $sql = "INSERT INTO expenses (title, category, amount, date_incurred, description) VALUES ('$title', '$cat', '$amt', '$date', '$desc')";
    if ($conn->query($sql)) $message = "Expense logged successfully!";
}

// --- CRUD: ADD OTHER INCOME ---
if (isset($_POST['add_income'])) {
    $src = $conn->real_escape_string($_POST['source']);
    $cat = $_POST['category'];
    $amt = $_POST['amount'];
    $date = $_POST['date'];
    
    $sql = "INSERT INTO other_income (source, category, amount, date_received) VALUES ('$src', '$cat', '$amt', '$date')";
    if ($conn->query($sql)) $message = "Income logged successfully!";
}

// --- DELETE HANDLING ---
if (isset($_GET['del_exp'])) {
    $conn->query("DELETE FROM expenses WHERE id=" . $_GET['del_exp']);
    header("location: manage_finances.php"); exit;
}
if (isset($_GET['del_inc'])) {
    $conn->query("DELETE FROM other_income WHERE id=" . $_GET['del_inc']);
    header("location: manage_finances.php"); exit;
}

// --- ANALYTICS ENGINE ---

// 1. Totals
$donations_total = $conn->query("SELECT SUM(amount) as val FROM donations WHERE category='Money'")->fetch_assoc()['val'] ?? 0;
$other_inc_total = $conn->query("SELECT SUM(amount) as val FROM other_income")->fetch_assoc()['val'] ?? 0;
$expenses_total = $conn->query("SELECT SUM(amount) as val FROM expenses")->fetch_assoc()['val'] ?? 0;

$total_income = $donations_total + $other_inc_total;
$net_balance = $total_income - $expenses_total;

// 2. Chart Data: Monthly Cashflow (Last 6 Months)
$months = [];
$inc_data = [];
$exp_data = [];

for ($i = 5; $i >= 0; $i--) {
    $dateObj = new DateTime();
    $dateObj->modify("-$i months");
    $monthName = $dateObj->format('M');
    $monthNum = $dateObj->format('m');
    $year = $dateObj->format('Y');
    
    $months[] = $monthName;
    
    // Monthly Income (Donations + Other)
    $d_sum = $conn->query("SELECT SUM(amount) as val FROM donations WHERE MONTH(date_received)='$monthNum' AND YEAR(date_received)='$year' AND category='Money'")->fetch_assoc()['val'] ?? 0;
    $o_sum = $conn->query("SELECT SUM(amount) as val FROM other_income WHERE MONTH(date_received)='$monthNum' AND YEAR(date_received)='$year'")->fetch_assoc()['val'] ?? 0;
    $inc_data[] = $d_sum + $o_sum;
    
    // Monthly Expenses
    $e_sum = $conn->query("SELECT SUM(amount) as val FROM expenses WHERE MONTH(date_incurred)='$monthNum' AND YEAR(date_incurred)='$year'")->fetch_assoc()['val'] ?? 0;
    $exp_data[] = $e_sum;
}

// 3. Chart Data: Expense Categories
$cat_labels = [];
$cat_values = [];
$cat_res = $conn->query("SELECT category, SUM(amount) as val FROM expenses GROUP BY category");
while($row = $cat_res->fetch_assoc()){
    $cat_labels[] = $row['category'];
    $cat_values[] = $row['val'];
}

// Fetch Recent Lists
$rec_exp = $conn->query("SELECT * FROM expenses ORDER BY date_incurred DESC LIMIT 5");
$rec_inc = $conn->query("SELECT * FROM other_income ORDER BY date_received DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Finance & Analytics | Sunrise Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <style>
        :root { --sun1: #ff6b6b; --sun2: #ff8a3d; --sun3: #ffb400; --bg-sun: #fff7f2; --text-sun: #1a1a1a; }
        body { font-family: 'Inter', sans-serif; background: var(--bg-sun); color: var(--text-sun); }
        
        .card-neo {
            border-radius: 14px; background: #fff; border: 1px solid rgba(255,200,140,0.45);
            box-shadow: 0 8px 24px rgba(255,140,63,0.07); margin-bottom: 24px;
        }
        .btn-sun { background: linear-gradient(90deg, var(--sun1), var(--sun2)); color: white; border: none; font-weight: 600; }
        .btn-sun:hover { color: white; opacity: 0.9; }
        
        .stat-val { font-size: 1.8rem; font-weight: 800; color: var(--text-sun); }
        .stat-label { font-size: 0.85rem; text-transform: uppercase; color: #777; font-weight: 700; letter-spacing: 0.5px; }
        
        .trend-up { color: #2ecc71; font-size: 0.9rem; }
        .trend-down { color: #e74c3c; font-size: 0.9rem; }
    </style>
</head>
<body>
    
<div class="container py-5">
    
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold" style="color: var(--sun2);"><i class="fas fa-wallet me-2"></i>Financial Overview</h2>
            <p class="text-muted mb-0">Track operating expenses, income, and trust balance.</p>
        </div>
        <a href="index.php" class="btn btn-outline-dark rounded-pill px-4">Back to Dashboard</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card-neo p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label mb-1">Total Income (YTD)</div>
                        <div class="stat-val">₹<?php echo number_format($total_income); ?></div>
                    </div>
                    <div class="p-2 rounded bg-success bg-opacity-10 text-success"><i class="fas fa-arrow-down"></i></div>
                </div>
                <div class="mt-3 small text-muted">
                    <span class="fw-bold text-dark">₹<?php echo number_format($donations_total); ?></span> from Donations
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-neo p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label mb-1">Total Expenses</div>
                        <div class="stat-val">₹<?php echo number_format($expenses_total); ?></div>
                    </div>
                    <div class="p-2 rounded bg-danger bg-opacity-10 text-danger"><i class="fas fa-arrow-up"></i></div>
                </div>
                <div class="mt-3 small text-muted">Operating Costs & Aid</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card-neo p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label mb-1">Net Balance</div>
                        <div class="stat-val" style="color: <?php echo $net_balance >= 0 ? '#2ecc71' : '#e74c3c'; ?>">
                            ₹<?php echo number_format($net_balance); ?>
                        </div>
                    </div>
                    <div class="p-2 rounded bg-warning bg-opacity-10 text-warning"><i class="fas fa-wallet"></i></div>
                </div>
                <div class="mt-3 small text-muted">Available Funds</div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card-neo p-4 h-100">
                <h5 class="fw-bold mb-4">Cashflow Analysis (6 Months)</h5>
                <canvas id="cashflowChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card-neo p-4 h-100">
                <h5 class="fw-bold mb-4">Expense Breakdown</h5>
                <canvas id="expensePieChart" style="max-height: 250px;"></canvas>
                <div class="mt-4 text-center small text-muted">Spending by Category</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        
        <div class="col-lg-6">
            <div class="card-neo p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h5 class="fw-bold text-danger mb-0">Operating Expenses</h5>
                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#expenseModal">+ Log Expense</button>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle small">
                        <thead class="table-light">
                            <tr><th>Date</th><th>Title</th><th>Amount</th><th></th></tr>
                        </thead>
                        <tbody>
                            <?php while($ex = $rec_exp->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('M d', strtotime($ex['date_incurred'])); ?></td>
                                <td><?php echo htmlspecialchars($ex['title']); ?> <br> <span class="text-muted" style="font-size:0.75em"><?php echo $ex['category']; ?></span></td>
                                <td class="fw-bold">₹<?php echo number_format($ex['amount']); ?></td>
                                <td class="text-end"><a href="manage_finances.php?del_exp=<?php echo $ex['id']; ?>" class="text-danger" onclick="return confirm('Delete?');"><i class="fas fa-trash"></i></a></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card-neo p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                    <h5 class="fw-bold text-success mb-0">Other Income Sources</h5>
                    <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#incomeModal">+ Log Income</button>
                </div>
                <div class="alert alert-light border small py-2 mb-3">
                    <i class="fas fa-info-circle me-1"></i> Note: Donor donations are managed in the <a href="manage_donations.php">Donations Panel</a>.
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle small">
                        <thead class="table-light">
                            <tr><th>Date</th><th>Source</th><th>Amount</th><th></th></tr>
                        </thead>
                        <tbody>
                            <?php while($inc = $rec_inc->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo date('M d', strtotime($inc['date_received'])); ?></td>
                                <td><?php echo htmlspecialchars($inc['source']); ?> <br> <span class="text-muted" style="font-size:0.75em"><?php echo $inc['category']; ?></span></td>
                                <td class="fw-bold text-success">₹<?php echo number_format($inc['amount']); ?></td>
                                <td class="text-end"><a href="manage_finances.php?del_inc=<?php echo $inc['id']; ?>" class="text-danger" onclick="return confirm('Delete?');"><i class="fas fa-trash"></i></a></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="modal fade" id="expenseModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Log New Expense</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Expense Title</label>
                    <input type="text" name="title" class="form-control" required placeholder="e.g. Office Rent">
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Amount (₹)</label>
                        <input type="number" step="0.01" name="amount" class="form-control" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select">
                        <option>Operational (Rent/Bills)</option>
                        <option>Charity Distribution</option>
                        <option>Event Costs</option>
                        <option>Salaries/Wages</option>
                        <option>Logistics/Travel</option>
                        <option>Marketing</option>
                        <option>Other</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="desc" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="add_expense" class="btn btn-danger text-white w-100">Save Expense</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="incomeModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Log Other Income</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Source Name</label>
                    <input type="text" name="source" class="form-control" required placeholder="e.g. Government Grant">
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Amount (₹)</label>
                        <input type="number" step="0.01" name="amount" class="form-control" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select">
                        <option>Grant</option>
                        <option>Bank Interest</option>
                        <option>Asset Sale</option>
                        <option>Refund</option>
                        <option>Membership Fees</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="add_income" class="btn btn-success text-white w-100">Save Income</button>
            </div>
        </form>
    </div>
</div>

<script>
    // 1. CASHFLOW LINE CHART
    new Chart(document.getElementById('cashflowChart'), {
        type: 'line',
        data: {
            labels: <?php echo json_encode($months); ?>,
            datasets: [
                {
                    label: 'Total Income',
                    data: <?php echo json_encode($inc_data); ?>,
                    borderColor: '#2ecc71',
                    backgroundColor: 'rgba(46, 204, 113, 0.1)',
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Expenses',
                    data: <?php echo json_encode($exp_data); ?>,
                    borderColor: '#e74c3c',
                    backgroundColor: 'rgba(231, 76, 60, 0.1)',
                    fill: true,
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: true } }
        }
    });

    // 2. EXPENSE PIE CHART
    new Chart(document.getElementById('expensePieChart'), {
        type: 'doughnut',
        data: {
            labels: <?php echo json_encode($cat_labels); ?>,
            datasets: [{
                data: <?php echo json_encode($cat_values); ?>,
                backgroundColor: ['#ff6b6b', '#ff8a3d', '#ffb400', '#48dbfb', '#1dd1a1', '#5f27cd']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>