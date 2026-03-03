<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('location: login.php');
    exit;
}
require_once '../db_connect.php';
// --- ANALYTICS DATA FETCHING ---

// 1. Total Impact Value
$total_val_res = $conn->query("SELECT SUM(resource_value) as total FROM impact_logs");
$total_value = $total_val_res->fetch_assoc()['total'] ?? 0;

// Total Money Raised
$money_res = $conn->query("SELECT SUM(amount) as total FROM donations WHERE category='Money'");
$total_money = $money_res->fetch_assoc()['total'] ?? 0;

?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Modern Admin Dashboard — Cards</title>

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <!-- ChartJS -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    :root{
      --bg: #d0eb6e; /* deep */
      --panel: #d4ee60; /* card */
      --glass: rgba(255,255,255,0.04);
      --muted: #dde4ec;
      --accent: #d1d5df;
      --accent-2: #d3cae2;
      --radius: 14px;
      --shadow: 0 6px 20px rgba(150, 161, 209, 0.6);
    }

    *{box-sizing:border-box}
    html,body{height:100%;margin:0;font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,'Helvetica Neue',Arial;color:#e6eef8;background:red;}

    .app{
      max-width:1200px;margin:28px auto;padding:28px;
    }

    /* Header */
    .topbar{
      display:flex;align-items:center;justify-content:space-between;padding:18px;border-radius:16px;background:linear-gradient(90deg,rgba(255,255,255,0.03), rgba(255,255,255,0.01));box-shadow:var(--shadow);
    }

    .brand{
      display:flex;gap:14px;align-items:center
    }
    .brand .logo{
      width:40px;height:40px;border-radius:12px; background: url('images/snehalogo.jpeg') center/cover no-repeat;;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:40px;box-shadow:0 6px 20px rgba(41,98,255,0.12);
    }
    .brand h1{margin:0;font-size:40px;font-weight:700}
    .brand p{margin:0;color:var(--muted);font-size:20px}

    .user-pill{display:flex;align-items:center;gap:10px;background:var(--glass);padding:8px 12px;border-radius:999px;color:var(--muted)}
    .user-pill i{color:var(--accent)}

    /* Grid of cards */
    .cards-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:18px;margin-top:20px}

    .card{
      background:linear-gradient(180deg,rgba(255,255,255,0.02), rgba(255,255,255,0.01));padding:18px;border-radius:var(--radius);box-shadow:0 6px 20px rgba(2,6,23,0.55);transition:transform .22s ease, box-shadow .22s ease;border:1px solid rgba(255,255,255,0.03);
      display:flex;flex-direction:column;gap:12px;min-height:150px;justify-content:space-between;overflow:hidden;position:relative;
    }

    .card:hover{transform:translateY(-8px);box-shadow:0 10px 40px rgba(2,6,23,0.75)}

    .card-head{display:flex;align-items:center;gap:12px}
    .icon-circle{width:56px;height:56px;border-radius:12px;display:grid;place-items:center;font-size:30px;background:linear-gradient(135deg, rgba(255,255,255,0.04), rgba(255,255,255,0.02));border:1px solid rgba(255,255,255,0.02)}
    .card h3{margin:0;font-size:25px}
    .card p{margin:0;color:var(--muted);font-size:20px}

    .card-cta{display:flex;align-items:center;justify-content:space-between;margin-top:8px}
    .btn{background:transparent;border:0;padding:8px 14px;border-radius:999px;font-weight:600;cursor:pointer;color:var(--accent);text-decoration:none}
    .btn.secondary{color:var(--muted);background:rgba(255,255,255,0.02)}

    /* Stat chips inside cards */
    .chip{display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,0.02);padding:8px 10px;border-radius:10px;font-weight:700;color:#dfe9ff}

    /* Analytics area */
    .analytics{display:grid;grid-template-columns:1.1fr .9fr;gap:18px;margin-top:28px}
    @media(max-width:900px){.analytics{grid-template-columns:1fr}}

    .chart-card{padding:18px;border-radius:12px;background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));box-shadow:var(--shadow)}
    .chart-card h4{margin:0 0 8px 0}

    /* Footer area */
    .footer{margin-top:22px;text-align:center;color:var(--muted);font-size:25px}

    /* Small helpers */
    .kpi{display:flex;flex-direction:column;gap:6px}
    .kpi .value{font-weight:800;font-size:30px}
    .kpi .label{color:var(--muted);font-size:20px}

    /* Make cards look like separate sections when using small columns */
    .w-100{width:100%}

  </style>
</head>
<body>

  <div class="app">

    <div class="topbar">
      <div class="brand">
        <div class="logo">S</div>
        <div>
          <h1>Admin Dashboard</h1>
          <p>SNEHASALLAPAM ADMIN PANEL</p>
        </div>
      </div>

      <div style="display:flex;align-items:center;gap:14px">
        <div class="user-pill"><i class="fas fa-user-shield"></i> Admin</div>
        <a href="logout.php" class="btn" style="background:linear-gradient(90deg,var(--accent),var(--accent-2));color:black;"> <i class="fas fa-sign-out-alt"></i>&nbsp;Logout</a>
      </div>
    </div>

    <!-- Cards grid -->
    <div class="cards-grid" aria-label="management sections">

      <a class="card" href="manage_news2.php">
        <div class="card-head">
          <div class="icon-circle"><i class="fas fa-newspaper"></i></div>
          <div>
            <h3>News (Home Page)</h3>
            <p>Manage homepage articles and highlights</p>
          </div>
        </div>
        <div class="card-cta">
          <div class="chip"><i class="fas fa-eye"></i> </div>
          <div>
            <span class="btn">Open</span>
          </div>
        </div>
      </a>

      <a class="card" href="manage-news1.php">
        <div class="card-head">
          <div class="icon-circle"><i class="fas fa-newspaper"></i></div>
          <div>
            <h3>News Page</h3>
            <p>Featured & Trending posts</p>
          </div>
        </div>
        <div class="card-cta">
          <div class="chip"><i class="fas fa-star"></i> 12 Featured</div>
          <div><span class="btn">Open</span></div>
        </div>
      </a>

      
      <a class="card" href="add_pin.php">
        <div class="card-head">
          <div class="icon-circle"><i class="fas fa-newspaper"></i></div>
          <div>
            <h3>Activity Pin Board</h3>
            <p>Add masonry posters and activity gallery in home and Activity pin board page</p>
          </div>
        </div>
        <div class="card-cta">
          <div class="chip"><i class="fas fa-star"></i> 12 Featured</div>
          <div><span class="btn">Open</span></div>
        </div>
      </a>

      <a class="card" href="manage_pins.php">
        <div class="card-head">
          <div class="icon-circle"><i class="fas fa-newspaper"></i></div>
          <div>
            <h3>Manage Activity Pin Board</h3>
            <p>Manage masonry posters and activity gallery in home and Activity pin board page</p>
          </div>
        </div>
        <div class="card-cta">
          <div class="chip"><i class="fas fa-star"></i> 12 Featured</div>
          <div><span class="btn">Open</span></div>
        </div>
      </a>

      <!-- <a class="card" href="edit_pin.php">
        <div class="card-head">
          <div class="icon-circle"><i class="fas fa-newspaper"></i></div>
          <div>
            <h3>Edit Activity Pin Board</h3>
            <p>Edit masonry posters and activity gallery in home and Activity pin board page</p>
          </div>
        </div>
        <div class="card-cta">
          <div class="chip"><i class="fas fa-star"></i> 12 Featured</div>
          <div><span class="btn">Open</span></div>
        </div>
      </a> -->

      <!-- <a class="card" href="manage_impact.php">
        <div class="card-head">
          <div class="icon-circle"><i class="fas fa-hand-holding-heart"></i></div>
          <div>
            <h3>Impact & Donations-0UTFLOWS</h3>
            <p>Track Donors, allocations & beneficiaries</p>
          </div>
        </div>
        <div class="card-cta">
          <div class="chip"><i class="fas fa-donate"></i> <h2 class="fw-bold mb-0">₹<?php echo number_format($total_value); ?></h2></div>
          <div><span class="btn">Open</span></div>
        </div>
      </a> -->

      <a class="card" href="manage_events.php">
        <div class="card-head">
          <div class="icon-circle"><i class="fas fa-calendar-alt"></i></div>
          <div>
            <h3>Events</h3>
            <p>Create & edit events</p>
          </div>
        </div>
        <div class="card-cta">
          <div class="chip"><i class="fas fa-calendar-plus"></i> 8 Upcoming</div>
          <div><span class="btn">Open</span></div>
        </div>
      </a>

      <a class="card" href="manage_slider.php">
        <div class="card-head">
          <div class="icon-circle"><i class="fas fa-calendar-alt"></i></div>
          <div>
            <h3>Manage Home slider</h3>
            <p>Add / Manage Slider</p>
          </div>
        </div>
        <div class="card-cta">
          <div class="chip"><i class="fas fa-calendar-plus"></i> 8 Upcoming</div>
          <div><span class="btn">Open</span></div>
        </div>
      </a>

      <a class="card" href="manage_marquee.php">
        <div class="card-head">
          <div class="icon-circle"><i class="fas fa-calendar-alt"></i></div>
          <div>
            <h3>Manage Marquee Members</h3>
            <p>Create & edit marquee members</p>
          </div>
        </div>
        <div class="card-cta">
          <div class="chip"><i class="fas fa-calendar-plus"></i> 8 Upcoming</div>
          <div><span class="btn">Open</span></div>
        </div>
      </a>

       <!-- <a class="card" href="manage_donations.php">
        <div class="card-head">
          <div class="icon-circle"><i class="fas fa-hand-holding-heart"></i></div>
          <div>
            <h3>Manage resources &  Donations-INFLOWS/h3>
            <p>Track Resources, FUNDS RAISED</p>
          </div>
        </div>
        <div class="card-cta">
          <div class="chip"><i class="fas fa-donate"></i> <h2 class="fw-bold mb-0">₹<?php echo number_format($total_money); ?></h2></div>
          <div><span class="btn">Open</span></div>
        </div>
      </a> -->


      <a class="card" href="manage_causes.php">
        <div class="card-head">
          <div class="icon-circle"><i class="fas fa-hand-holding-usd"></i></div>
          <div>
            <h3>Causes</h3>
            <p>Manage campaigns & initiatives</p>
          </div>
        </div>
        <div class="card-cta">
          <div class="chip"><i class="fas fa-bullhorn"></i> 5 Active</div>
          <div><span class="btn">Open</span></div>
        </div>
      </a>

       <!-- <a class="card" href="manage_finances.php">
        <div class="card-head">
          <div class="icon-circle"><i class="fas fa-hand-holding-usd"></i></div>
          <div>
            <h3>FINANCIAL OVERVIEW-HEALTH</h3>
            <p>Track operating expenses, income, and trust balance.</p>
          </div>
        </div>
        <div class="card-cta">
          <div class="chip"><i class="fas fa-bullhorn"></i> 5 Active</div>
          <div><span class="btn">Open</span></div>
        </div>
      </a> -->


      <a class="card" href="manage_organization.php">
        <div class="card-head">
          <div class="icon-circle"><i class="fas fa-sitemap"></i></div>
          <div>
            <h3>Organization Page</h3>
            <p>Full structural management</p>
          </div>
        </div>
        <div class="card-cta">
          <div class="chip"><i class="fas fa-users"></i> 24 Profiles</div>
          <div><span class="btn">Open</span></div>
        </div>
      </a>

      <a class="card" href="manage_hierarchy.php">
        <div class="card-head">
          <div class="icon-circle"><i class="fas fa-sitemap"></i></div>
          <div>
            <h3>Home Page Hierarchy</h3>
            <p>Arrange homepage sections</p>
          </div>
        </div>
        <div class="card-cta">
          <div class="chip"><i class="fas fa-layer-group"></i> 7 Levels</div>
          <div><span class="btn">Open</span></div>
        </div>
      </a>

    </div>

    <!-- Analytics -->
    <div class="analytics">
      <div class="chart-card">
        <h4>User Activity</h4>
        <canvas id="activityChart" style="height:220px"></canvas>
      </div>

      <div class="chart-card">
        <h4>Content Growth</h4>
        <canvas id="growthChart" style="height:220px"></canvas>

        <div style="margin-top:18px;display:flex;gap:12px;align-items:center;justify-content:space-between">
          <div class="kpi">
            <div class="value">92%</div>
            <div class="label">Engagement</div>
          </div>

          <div class="kpi">
            <div class="value">320</div>
            <div class="label">Total Items</div>
          </div>

          <div class="kpi">
            <div class="value"><?php echo date('M j, Y'); ?></div>
            <div class="label">Today</div>
          </div>
        </div>
      </div>
    </div>

    <div class="footer">Made with ♥ — SNEHASALLAPAM ADMIN PANEL</div>
  </div>

  <script>
    // Line chart
    new Chart(document.getElementById('activityChart'),{
      type:'line',
      data:{labels:['Mon','Tue','Wed','Thu','Fri','Sat','Sun'],datasets:[{label:'Active Users',data:[120,150,180,200,170,220,260],fill:true,tension:0.35,pointRadius:3,backgroundColor:'rgba(41,98,255,0.12)',borderColor:'rgba(41,98,255,1)',borderWidth:3}]},
      options:{plugins:{legend:{display:false}},responsive:true,scales:{y:{beginAtZero:true}}}
    });

    // Bar chart
    new Chart(document.getElementById('growthChart'),{
      type:'bar',
      data:{labels:['News','Events','Causes','Hierarchy'],datasets:[{label:'Items',data:[40,22,18,12],borderRadius:8,backgroundColor:['rgba(41,98,255,0.9)','rgba(124,58,237,0.9)','rgba(255,152,0,0.9)','rgba(233,30,99,0.9)']} ]},
      options:{plugins:{legend:{display:false}},responsive:true,scales:{y:{beginAtZero:true}}}
    });
  </script>

</body>
</html>
