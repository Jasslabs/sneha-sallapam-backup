<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('location: login.php');
    exit;
}
require_once '../db_connect.php';

$message = '';

// --- 1. ADD NEW DONOR ---
if (isset($_POST['add_donor'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $contact = $conn->real_escape_string($_POST['contact']);
    $email = $conn->real_escape_string($_POST['email']);
    $type = $_POST['type'];

    $sql = "INSERT INTO donors (name, contact, email, type) VALUES ('$name', '$contact', '$email', '$type')";
    if ($conn->query($sql)) $message = "Donor registered successfully!";
    else $message = "Error: " . $conn->error;
}

// --- 2. LOG DONATION (Money or Resource) ---
if (isset($_POST['add_donation'])) {
    $donor_id = $_POST['donor_id'];
    $category = $_POST['category'];
    $amount = $_POST['amount'] ?: 0; // 0 if item with no estimated value
    $desc = $conn->real_escape_string($_POST['description']);
    $date = $_POST['date_received'];

    $sql = "INSERT INTO donations (donor_id, category, amount, description, date_received) VALUES ('$donor_id', '$category', '$amount', '$desc', '$date')";
    if ($conn->query($sql)) $message = "Donation logged successfully!";
    else $message = "Error: " . $conn->error;
}

// --- 3. DELETE RECORD ---
if (isset($_GET['del_id'])) {
    $id = $_GET['del_id'];
    $conn->query("DELETE FROM donations WHERE id=$id");
    header("location: manage_donations.php"); exit;
}

// --- ANALYTICS ---
// Total Money Raised
$money_res = $conn->query("SELECT SUM(amount) as total FROM donations WHERE category='Money'");
$total_money = $money_res->fetch_assoc()['total'] ?? 0;

// Total Donors
$donor_res = $conn->query("SELECT COUNT(*) as total FROM donors");
$total_donors = $donor_res->fetch_assoc()['total'] ?? 0;

// Recent Donations List
$logs_res = $conn->query("SELECT d.*, r.name as donor_name FROM donations d JOIN donors r ON d.donor_id = r.id ORDER BY d.date_received DESC LIMIT 10");

// Donors Dropdown
$donors_list = $conn->query("SELECT * FROM donors ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donations & Resources | Sunrise Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --sun1: #ff6b6b; --sun2: #ff8a3d; --sun3: #ffb400; --bg-sun: #fff7f2; --text-sun: #1a1a1a; }
        body { font-family: 'Inter', sans-serif; background: var(--bg-sun); color: var(--text-sun); }
        
        .card-neo {
            border-radius: 14px; background: #fff; border: 1px solid rgba(255,200,140,0.45);
            box-shadow: 0 8px 24px rgba(255,140,63,0.07); margin-bottom: 20px;
        }
        .btn-sun { background: linear-gradient(90deg, var(--sun1), var(--sun2)); color: white; border: none; font-weight: 600; }
        .btn-sun:hover { color: white; opacity: 0.9; transform: translateY(-2px); }
        
        .stat-card { display: flex; align-items: center; justify-content: space-between; padding: 25px; }
        .stat-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; color: white; }
        
        .badge-money { background: #e3fcec; color: #008f39; border: 1px solid #b7ebc7; }
        .badge-item { background: #fff4e3; color: #b56b00; border: 1px solid #ffe0b0; }
    </style>
</head>
<body>
    
<div class="container py-5">
    
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold" style="color: var(--sun2);"><i class="fas fa-hand-holding-heart me-2"></i>Inflow Manager</h2>
            <p class="text-muted mb-0">Track donations, sponsors, and material resources.</p>
        </div>
        <a href="index.php" class="btn btn-outline-dark rounded-pill px-4">Back to Dashboard</a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card-neo stat-card">
                <div>
                    <small class="text-muted fw-bold text-uppercase">Total Funds Raised</small>
                    <h2 class="fw-bold mb-0">₹<?php echo number_format($total_money); ?></h2>
                </div>
                <div class="stat-icon" style="background: var(--sun1);"><i class="fas fa-rupee-sign"></i></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-neo stat-card">
                <div>
                    <small class="text-muted fw-bold text-uppercase">Active Donors</small>
                    <h2 class="fw-bold mb-0"><?php echo $total_donors; ?></h2>
                </div>
                <div class="stat-icon" style="background: var(--sun2);"><i class="fas fa-user-friends"></i></div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        
        <div class="col-lg-4">
            <div class="card-neo p-4 sticky-top" style="top: 20px;">
                <h5 class="fw-bold mb-3 border-bottom pb-2">1. Register New Donor</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Donor / Org Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Type</label>
                        <select name="type" class="form-select">
                            <option value="Individual">Individual</option>
                            <option value="Corporate">Corporate / CSR</option>
                            <option value="NGO">Partner NGO</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Phone / Contact</label>
                        <input type="text" name="contact" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Email (Optional)</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <button type="submit" name="add_donor" class="btn btn-sun w-100">Save Donor</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card-neo p-4 mb-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">2. Log Donation / Resource</h5>
                <form method="POST" class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Select Donor</label>
                        <select name="donor_id" class="form-select" required>
                            <option value="">-- Choose Donor --</option>
                            <?php 
                            $donors_list->data_seek(0);
                            while($d = $donors_list->fetch_assoc()): ?>
                                <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['name']); ?> (<?php echo $d['type']; ?>)</option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Category</label>
                        <select name="category" class="form-select" id="catSelect" onchange="toggleAmount()">
                            <option value="Money">Money / Fund Transfer</option>
                            <option value="Food">Food / Groceries</option>
                            <option value="Clothing">Clothing / Textiles</option>
                            <option value="Medical">Medical Supplies</option>
                            <option value="Other">Other Equipment</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted" id="amtLabel">Amount (₹)</label>
                        <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00">
                        <div class="form-text small" id="amtHelp">Enter exact amount received.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-muted">Date Received</label>
                        <input type="date" name="date_received" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold text-muted">Description / Transaction ID</label>
                        <input type="text" name="description" class="form-control" placeholder="e.g. 'UPI Transfer Ref: 1234' or '50kg Rice Bags'">
                    </div>

                    <div class="col-12">
                        <button type="submit" name="add_donation" class="btn btn-outline-dark w-100">Log Entry</button>
                    </div>
                </form>
            </div>

            <div class="card-neo p-4">
                <h5 class="fw-bold mb-3">Recent Transactions</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Donor</th>
                                <th>Type</th>
                                <th>Value / Amount</th> <th>Details</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $logs_res->fetch_assoc()): ?>
                            <tr>
                                <td class="small text-muted"><?php echo date('M d', strtotime($row['date_received'])); ?></td>
                                
                                <td class="fw-bold text-dark"><?php echo htmlspecialchars($row['donor_name']); ?></td>
                                
                                <td>
                                    <?php if($row['category'] == 'Money'): ?>
                                        <span class="badge badge-money rounded-pill px-3">Money</span>
                                    <?php else: ?>
                                        <span class="badge badge-item rounded-pill px-3"><?php echo htmlspecialchars($row['category']); ?></span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if($row['amount'] > 0): ?>
                                        <div class="<?php echo $row['category'] == 'Money' ? 'text-success fw-bold' : 'text-dark fw-semibold'; ?>">
                                            ₹<?php echo number_format($row['amount']); ?>
                                        </div>
                                        <?php if($row['category'] != 'Money'): ?>
                                            <small class="text-muted" style="font-size: 0.75rem;">(Estimated)</small>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>

                                <td class="small text-muted text-truncate" style="max-width: 150px;">
                                    <?php echo htmlspecialchars($row['description']); ?>
                                </td>

                                <td class="text-end">
                                    <a href="manage_donations.php?del_id=<?php echo $row['id']; ?>" class="btn btn-sm btn-light text-danger border" onclick="return confirm('Delete record?');"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
    </div>
</div>

<script>
    // Simple script to change label based on category
    function toggleAmount() {
        const cat = document.getElementById('catSelect').value;
        const label = document.getElementById('amtLabel');
        const help = document.getElementById('amtHelp');
        
        if (cat === 'Money') {
            label.innerText = 'Amount (₹)';
            help.innerText = 'Enter exact monetary value.';
        } else {
            label.innerText = 'Est. Value (₹) - Optional';
            help.innerText = 'Leave empty or estimate value for reporting.';
        }
    }
</script>

</body>
</html>