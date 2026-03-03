<?php
    require_once 'db_connect.php'; ?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1"/>
<title>Snehasallapam — Organization & Admin Desk</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- AOS (light scroll fades) -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&display=swap" rel="stylesheet">

<style>
  :root{
    --sun1: #ff6b6b; /* coral */
    --sun2: #ff8a3d; /* orange */
    --sun3: #ffb400; /* gold */
    --sun4: #ffd66b; /* yellow */
    --bg: #fff7f2;
    --card: #fffaf7;
    --muted: #6b6b6b;
    --text: #1a1a1a;
  }

  /* --- SUNRISE THEME VARIABLES --- */
:root {
    --sun1: #ff6b6b; /* coral */
    --sun2: #ff8a3d; /* orange */
    --sun3: #ffb400; /* gold */
    --sun4: #ffd66b; /* yellow */
    --bg-sun: #fff7f2;
    --muted-sun: #6b6b6b;
    --text-sun: #1a1a1a;
}

/* Background Style */
.bg-sunrise {
    background:
      radial-gradient(700px 300px at 10% 20%, rgba(255,107,107,0.06), transparent),
      radial-gradient(600px 240px at 90% 80%, rgba(255,180,0,0.04), transparent),
      var(--bg-sun);
    color: var(--text-sun);
}

/* Section Title */
.section-title-sun {
    font-size: 2rem; 
    font-weight: 800;
    background: linear-gradient(90deg, var(--sun1), var(--sun3));
    -webkit-background-clip: text; 
    color: transparent;
    display: inline-block;
}

/* Neo Card (Glassmorphism) */
.card-neo {
    border-radius: 14px;
    background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(255,255,255,0.85));
    border: 1px solid rgba(255,200,140,0.45);
    box-shadow: 10px 18px 40px rgba(255,140,63,0.07);
    transition: transform .28s ease, box-shadow .28s ease;
    height: 100%;
    position: relative;
    overflow: hidden;
}
.card-neo:hover { 
    transform: translateY(-8px); 
    box-shadow: 20px 30px 60px rgba(255,140,63,0.12); 
}

/* Avatar Styling */
.avatar-sun {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(90deg, var(--sun1), var(--sun2)); 
    color: #fff;
    font-weight: 700;
    font-size: 1.5rem;
    box-shadow: 0 8px 24px rgba(255,140,63,0.12);
    /* CHANGED: Fix cropping */
    object-fit: contain; 
    background-color: white;
    border: 4px solid #fff;
    margin-bottom: 1rem;
}

/* Text Styles */
.member-name { font-weight: 700; font-size: 1.1rem; margin-bottom: 0.2rem; color: var(--text-sun); }
.member-role { color: var(--sun2); font-weight: 600; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 0.5px; }
.reports-to-badge {
    background: rgba(255, 138, 61, 0.1);
    color: var(--sun2);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    display: inline-block;
    margin-top: 8px;
}

/* Connector Lines for Hierarchy */
.connector-line-v { width: 2px; background: linear-gradient(to bottom, var(--sun2), var(--sun4)); margin: 0 auto; height: 40px; opacity: 0.3; }
.connector-line-h { height: 2px; background: linear-gradient(to right, var(--sun2), var(--sun4)); width: 50%; margin: 0 auto 40px auto; opacity: 0.3; position: relative; }
.connector-line-h::after { content: ''; position: absolute; left: 50%; top: 0; height: 20px; width: 2px; background: var(--sun2); transform: translateX(-50%); }
  html,body{height:100%}
  body{
    font-family: "Inter", system-ui, -apple-system, "Segoe UI", Roboto;
    margin:0;
    background:
      radial-gradient(700px 300px at 10% 20%, rgba(255,107,107,0.06), transparent),
      radial-gradient(600px 240px at 90% 80%, rgba(255,180,0,0.04), transparent),
      var(--bg);
    color:var(--text);
  }

  /* Page container */
  .container-xl { max-width:1200px; }

  /* Header / hero */
  .hero {
    padding:48px 0 28px;
    display:flex;
    align-items:center;
    gap:1.5rem;
  }
  .brand-pill {
    display:inline-flex;align-items:center;gap:.65rem;padding:.5rem 0.9rem;border-radius:999px;
    background:linear-gradient(90deg,var(--sun1),var(--sun2));color:#fff;font-weight:800;
    box-shadow:0 10px 28px rgba(255,140,63,0.12);
  }
  .hero-sub { color:var(--muted); font-size:.95rem; }

  /* Section title */
  .section-title {
    font-size:1.6rem; font-weight:800;
    background:linear-gradient(90deg,var(--sun1),var(--sun3));
    -webkit-background-clip:text; color:transparent;
  }

  /* Glass / neo card */
  .card-neo {
    border-radius:14px;
    background: linear-gradient(180deg, rgba(255,255,255,0.95), rgba(255,255,255,0.85));
    border:1px solid rgba(255,200,140,0.45);
    box-shadow: 10px 18px 40px rgba(255,140,63,0.07);
    transition: transform .28s ease, box-shadow .28s ease;
  }
  .card-neo:hover { transform: translateY(-8px); box-shadow: 20px 30px 60px rgba(255,140,63,0.12); }

  .avatar {
    width:90px;height:90px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;
    background:linear-gradient(90deg,var(--sun1),var(--sun2)); color:#fff;font-weight:700;font-size:1.05rem;
    box-shadow: 0 8px 24px rgba(255,140,63,0.12);
  }
  .member-name { font-weight:700; margin-bottom:0; }
  .member-role { color:var(--muted); font-size:.92rem; }

  /* grid */
  .grid-members { display:grid; gap:1rem; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); }

  /* Controls */
  .controls { display:flex; gap:.75rem; flex-wrap:wrap; align-items:center; }

  /* search */
  .search-input { max-width:360px; }

  /* badges */
  .role-badge { background:linear-gradient(90deg,var(--sun3),var(--sun4)); color:#3b2f00; padding:.35rem .7rem; border-radius:999px; font-weight:700; font-size:.8rem; }

  /* counters row */
  .counters { display:flex; gap:1rem; flex-wrap:wrap; margin-top:12px; }
  .counter {
    padding:12px 18px; border-radius:12px; background:linear-gradient(180deg, #fff, #fff); box-shadow:0 8px 20px rgba(0,0,0,0.04);
    min-width:140px; text-align:center;
  }
  .counter .num { font-weight:800; font-size:1.25rem; color:var(--sun2); }

  /* donation strip */
  .donation-strip { border-radius:12px; padding:12px; background: linear-gradient(90deg,var(--sun3),var(--sun4)); color:#3b2f00; margin-top:12px; display:flex; align-items:center; justify-content:space-between; gap:1rem; }
  .donation-progress { height:10px; border-radius:999px; background: rgba(255,255,255,0.6); overflow:hidden; flex:1; margin-right:1rem; }
  .donation-progress .fill { height:100%; width:0%; background:linear-gradient(90deg,var(--sun1),var(--sun2)); transition: width 1.4s cubic-bezier(.2,.9,.2,1); }

  /* department card */
  .dept-card { padding:16px; border-radius:12px; background:#fff; box-shadow:0 8px 24px rgba(0,0,0,0.04); }

  /* modal details */
  .modal .avatar-lg { width:120px;height:120px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;background:linear-gradient(90deg,var(--sun1),var(--sun2)); color:#fff; font-weight:800; font-size:1.4rem; margin-right:16px; }

  @media (max-width:576px){
    .hero { flex-direction:column; align-items:flex-start; gap: .75rem; padding:22px 0; }
  }
</style>
</head>
<body>

<!-- Header / Hero -->
<header class="container-xl">
  <div class="hero d-flex align-items-center justify-content-between">
    <div>
      <div class="brand-pill">Snehasallapam</div>
      <div class="hero-sub mt-2">Community • Compassion • Care — Organization overview</div>
    </div>

    <div class="text-end">
      <div class="controls">
        <div class="d-flex align-items-center gap-2">
          <span class="role-badge">Sneha Sallapam</span>
        </div>
        <button id="btnCreate" class="btn btn-sm btn-outline-dark"></button>
      </div>
    </div>
  </div>
</header>

<main class="container-xl pb-5">

  <!-- Top row: counters + search -->
  <section class="mt-3 mb-4">
    <div class="d-flex flex-column flex-md-row align-items-start justify-content-between gap-3">
      <div>
        <h2 class="section-title">Organization Overview</h2>
        <p class="mb-2 muted">Leadership, Admin Desk, Committees, Coordinating departments and Bhavana Sallapam.</p>

        <div class="counters">
          <div class="counter">
            <div class="muted small">Active Bhavana Sallapam</div>
            <div class="num" id="counterVol">0</div>
          </div>
          <div class="counter">
            <div class="muted small">Programs / Yr</div>
            <div class="num" id="counterProg">0</div>
          </div>
          <div class="counter">
            <div class="muted small">Families Reached</div>
            <div class="num" id="counterFam">0</div>
          </div>
        </div>

      </div>

      <div class="d-flex flex-column align-items-end gap-2">
        <div class="d-flex gap-2">
          <input id="searchInput" class="form-control form-control-sm search-input" placeholder="Search members or role">
          <select id="filterDept" class="form-select form-select-sm" style="width:180px">
            <option value="">All Departments</option>
            <option>Leadership</option>
            <option>Admin Desk</option>
            <option>Executive Committee</option>
            <option>Departments</option>
            <option>Bhavana Sallapam</option>
            <option>Advisory Board</option>
          </select>
        </div>

        <div class="donation-strip" role="region" aria-label="Donation progress">
          <div style="display:flex;align-items:center;gap:1rem;">
            <strong>Fundraiser</strong>
            <div class="donation-progress" aria-hidden="true"><div id="donFill" class="fill"></div></div>
            <div id="donPct">0%</div>
          </div>
          <div><a class="btn btn-sm btn-light" href="#donate">Contribute</a></div>
        </div>

      </div>
    </div>
  </section>


  


<!-- Member Modal -->
<div class="modal fade" id="memberModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <div class="modal-body d-flex gap-3 align-items-start">
        <div class="avatar-lg" id="modalAvatar" style="width:120px;height:120px;border-radius:12px; display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:1.2rem;background:linear-gradient(90deg,var(--sun1),var(--sun2));"></div>
        <div>
          <h4 id="modalName" class="mb-0">Name</h4>
          <p id="modalRole" class="muted small mb-2">Role</p>
          <p id="modalBio" class="mb-2">Bio / responsibilities</p>
          <p class="small muted" id="modalContact">Contact</p>
          <div class="mt-3"><button class="btn btn-sm btn-primary" data-bs-dismiss="modal">Close</button></div>
        </div>
      </div>
    </div>
  </div>
</div>

<section class="py-5 position-relative bg-sunrise">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="role-badge mb-2 d-inline-block">Organization Structure</span><br>
            <h2 class="section-title-sun">Chain of Command</h2>
            <p class="text-muted mt-2">Meet the dedicated leaders guiding Snehasallapam</p>
        </div>

        <?php
        // 1. Fetch Data
       // Changed 'id ASC' to 'sort_order ASC'
        $members_query = "SELECT * FROM hierarchy ORDER BY parent_id ASC, sort_order ASC";
        $members_result = $conn->query($members_query);
        $hierarchy_map = []; 
        $top_level = [];     

        if ($members_result) {
            while ($member = $members_result->fetch_assoc()) {
                if ($member['parent_id'] === NULL || $member['parent_id'] == 0) {
                    $top_level[] = $member;
                } else {
                    $hierarchy_map[(int)$member['parent_id']][] = $member;
                }
            }
        }

        // // --- HELPER: Initials for fallback avatar ---
        // function getInitials($name) {
        //     $words = explode(" ", $name);
        //     $acronym = "";
        //     foreach ($words as $w) {
        //         $acronym .= mb_substr($w, 0, 1);
        //     }
        //     return strtoupper(substr($acronym, 0, 2));
        // }

        // --- TIER 1: LEADERSHIP ---
        if (!empty($top_level)) {
            $head = $top_level[0];
            $has_img = !empty($head['image_url']);
            $img_src = $has_img ? htmlspecialchars($head['image_url']) : '';
        ?>
            <div class="row justify-content-center pb-2" data-aos="zoom-in">
                <div class="col-md-4 col-lg-3">
                    <div class="card-neo p-4 text-center">
                        <?php if($has_img): ?>
                            <img src="<?php echo $img_src; ?>" class="avatar-sun" alt="<?php echo htmlspecialchars($head['name']); ?>">
                        <?php else: ?>
                            <div class="avatar-sun"><?php echo getInitials($head['name']); ?></div>
                        <?php endif; ?>
                        
                        <h5 class="member-name"><?php echo htmlspecialchars($head['name']); ?></h5>
                        <!-- <p class="member-role"><?php echo htmlspecialchars($head['role']); ?></p> -->
                        <span class="badge bg-warning text-dark rounded-pill">Founder & Chairman</span>
                    </div>
                </div>
            </div>

            <?php 
            $tier2_members = $hierarchy_map[$head['id']] ?? [];
            if (!empty($tier2_members)) {
            ?>
                <div class="connector-line-v"></div>
                <div class="connector-line-h"></div>

                <div class="row justify-content-center g-4 pb-5">
                    <?php foreach ($tier2_members as $tier2) { 
                        $has_img = !empty($tier2['image_url']);
                        $img_src = $has_img ? htmlspecialchars($tier2['image_url']) : '';
                    ?>
                        <div class="col-md-4 col-lg-3" data-aos="fade-up">
                            <div class="card-neo p-4 text-center">
                                <?php if($has_img): ?>
                                    <img src="<?php echo $img_src; ?>" class="avatar-sun" style="width:70px; height:70px;" alt="Img">
                                <?php else: ?>
                                    <div class="avatar-sun" style="width:70px; height:70px; font-size:1.2rem;"><?php echo getInitials($tier2['name']); ?></div>
                                <?php endif; ?>
                                
                                <h6 class="member-name"><?php echo htmlspecialchars($tier2['name']); ?></h6>
                                <p class="member-role small"><?php echo htmlspecialchars($tier2['role']); ?></p>
                            </div>
                        </div>
                    <?php } ?>
                </div>

                <div class="row g-4 justify-content-center">
                    <?php 
                    foreach ($tier2_members as $tier2) {
                        $tier3_members = $hierarchy_map[$tier2['id']] ?? [];
                        if(!empty($tier3_members)) {
                    ?>
                        <div class="col-12 mt-4" data-aos="fade-up">
                            <div class="p-3 rounded-4 bg-white shadow-sm border border-light">
                                <h6 class="text-center text-muted text-uppercase small fw-bold mb-3">
                                    Team <?php echo htmlspecialchars($tier2['role']); ?>
                                </h6>
                                <div class="row justify-content-center g-3">
                                    <?php foreach ($tier3_members as $tier3) { 
                                        $has_img = !empty($tier3['image_url']);
                                        $img_src = $has_img ? htmlspecialchars($tier3['image_url']) : '';
                                    ?>
                                        <div class="col-6 col-md-3 col-lg-2">
                                            <div class="text-center p-2 card-neo py-3">
                                                <?php if($has_img): ?>
                                                    <img src="<?php echo $img_src; ?>" class="rounded-circle shadow-sm mb-2" style="width:50px; height:50px; object-fit:contain; background-color:white;">
                                                <?php else: ?>
                                                    <div class="rounded-circle shadow-sm mb-2 d-inline-flex align-items-center justify-content-center bg-light text-primary fw-bold" style="width:50px; height:50px;">
                                                        <?php echo getInitials($tier3['name']); ?>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="fw-bold small text-dark lh-1"><?php echo htmlspecialchars($tier3['name']); ?></div>
                                                <small class="text-muted" style="font-size:0.7rem;"><?php echo htmlspecialchars($tier3['role']); ?></small>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    <?php 
                        }
                    } 
                    ?>
                </div>

            <?php } ?>
        <?php } else { ?>
            <div class="text-center py-5 muted">No organization data found.</div>
        <?php } ?>
    </div>
</section>

<main class="container-xl pb-5">

    <?php
    // --- PHP LOGIC TO FETCH DATA ---
    // Fetch all members
    // Changed 'id ASC' to 'sort_order ASC'
    $org_query = "SELECT * FROM hierarchy ORDER BY sort_order ASC";
    $org_result = $conn->query($org_query);
    $org_data = [];

    // Group members by their category
    while ($row = $org_result->fetch_assoc()) {
        $cat = $row['category'] ?: 'Bhavana Sallapam'; // Default fallback
        $org_data[$cat][] = $row;
    }

    // Helper for initials
    function getInitials($name) {
        $words = explode(" ", $name);
        $acronym = "";
        foreach ($words as $w) { $acronym .= mb_substr($w, 0, 1); }
        return strtoupper(substr($acronym, 0, 2));
    }
    
    // Helper to render Avatar
    function renderAvatar($member) {
        if (!empty($member['image_url'])) {
            return '<img src="'.htmlspecialchars($member['image_url']).'" class="avatar mb-3" style="object-fit:contain; background-color:white;" alt="Img">';
        } else {
            return '<div class="avatar mb-3">'.getInitials($member['name']).'</div>';
        }
    }
    ?>

    <section class="mb-5" data-aos="fade-up">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h3 class="mb-0 section-title">Leadership</h3>
            <small class="muted">Top level leadership</small>
        </div>

        <div class="grid-members">
            <?php if (!empty($org_data['Leadership'])): ?>
                <?php foreach ($org_data['Leadership'] as $leader): ?>
                <div class="card-neo p-4 text-center">
                    <div class="d-flex flex-column align-items-center">
                        <?php echo renderAvatar($leader); ?>
                        <p class="member-name"><?php echo htmlspecialchars($leader['name']); ?></p>
                        <p class="member-role"><?php echo htmlspecialchars($leader['role']); ?></p>
                        <div class="mt-3">
                            <button class="btn btn-sm btn-outline-primary view-member">View</button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">No leadership members added yet.</p>
            <?php endif; ?>
        </div>
    </section>

    <section class="mb-5" data-aos="fade-up">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h3 class="mb-0 section-title">Executive Committee</h3>
            <small class="muted">Key decision makers</small>
        </div>

        <div class="grid-members">
            <?php if (!empty($org_data['Executive Committee'])): ?>
                <?php foreach ($org_data['Executive Committee'] as $exec): ?>
                <div class="card-neo p-3 text-center">
                    <?php echo renderAvatar($exec); ?>
                    <p class="member-name"><?php echo htmlspecialchars($exec['name']); ?></p>
                    <p class="member-role"><?php echo htmlspecialchars($exec['role']); ?></p>
                    <button class="btn btn-sm btn-outline-primary view-member">View</button>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <section class="mb-5" data-aos="fade-up">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h3 class="mb-0 section-title">Admin Desk</h3>
            <small class="muted">Operational team</small>
        </div>

        <div class="grid-members" id="adminDeskGrid">
            <?php if (!empty($org_data['Admin Desk'])): ?>
                <?php foreach ($org_data['Admin Desk'] as $admin): ?>
                <div class="card-neo p-3 text-center">
                    <div class="d-flex flex-column align-items-center">
                        <?php echo renderAvatar($admin); ?>
                        <p class="member-name"><?php echo htmlspecialchars($admin['name']); ?></p>
                        <p class="member-role"><?php echo htmlspecialchars($admin['role']); ?></p>
                        <button class="btn btn-sm btn-outline-primary view-member mt-2">View</button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <section class="mb-5" data-aos="fade-up">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h3 class="mb-0 section-title">Advisory Board</h3>
            <small class="muted">Guidance & experience</small>
        </div>

        <div class="grid-members">
            <?php if (!empty($org_data['Advisory Board'])): ?>
                <?php foreach ($org_data['Advisory Board'] as $advisor): ?>
                <div class="card-neo p-3 text-center">
                    <?php echo renderAvatar($advisor); ?>
                    <p class="member-name"><?php echo htmlspecialchars($advisor['name']); ?></p>
                    <p class="member-role"><?php echo htmlspecialchars($advisor['role']); ?></p>
                    <button class="btn btn-sm btn-outline-primary view-member">View</button>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

   <section class="mb-5" data-aos="fade-up">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h3 class="mb-0 section-title">Departments</h3>
            <small class="muted">Functional teams & coordinators</small>
        </div>

        <div class="row g-4">
            <?php 
            if (!empty($org_data['Department Heads'])): 
                // 1. Group members by their Department Name
                $grouped_departments = [];
                foreach ($org_data['Department Heads'] as $member) {
                    $deptName = !empty($member['department']) ? $member['department'] : 'General Coordinators';
                    $grouped_departments[$deptName][] = $member;
                }

                // 2. Loop through each Unique Department
                foreach ($grouped_departments as $deptName => $members): 
            ?>
                <div class="col-md-6 col-lg-4">
                    <div class="dept-card h-100">
                        <div class="d-flex align-items-center justify-content-between border-bottom pb-2 mb-3">
                            <h5 class="fw-bold mb-0 text-primary"><?php echo htmlspecialchars($deptName); ?></h5>
                            <span class="badge bg-light text-dark"><?php echo count($members); ?></span>
                        </div>
                        
                        <div class="d-flex flex-column gap-3">
                            <?php foreach($members as $deptMember): 
                                $img = !empty($deptMember['image_url']) ? $deptMember['image_url'] : '';
                            ?>
                                <div class="d-flex align-items-center gap-3 p-2 rounded hover-bg-light" style="transition:0.2s;">
                                    <?php if($img): ?>
                                        <img src="<?php echo htmlspecialchars($img); ?>" class="rounded-circle" style="width:45px; height:45px; object-fit:contain; border:1px solid #eee; background:#fff;">
                                    <?php else: ?>
                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center fw-bold text-secondary" style="width:45px; height:45px; border:1px solid #eee;">
                                            <?php echo getInitials($deptMember['name']); ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div>
                                        <div class="fw-bold text-dark small"><?php echo htmlspecialchars($deptMember['name']); ?></div>
                                        <div class="text-muted" style="font-size: 0.75rem;"><?php echo htmlspecialchars($deptMember['role']); ?></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; else: ?>
                <div class="col-12 text-center text-muted py-3">No departments configured yet.</div>
            <?php endif; ?>
        </div>
    </section>

    <section class="mb-5" data-aos="fade-up">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h3 class="mb-0 section-title">Bhavana Sallapam</h3>
            <small class="muted">All hands on deck</small>
        </div>

        <div class="grid-members">
            <?php if (!empty($org_data['Bhavana Sallapam'])): ?>
                <?php foreach ($org_data['Bhavana Sallapam'] as $vol): ?>
                <div class="card-neo p-3 text-center">
                    <?php echo renderAvatar($vol); ?>
                    <p class="member-name"><?php echo htmlspecialchars($vol['name']); ?></p>
                    <p class="member-role"><?php echo htmlspecialchars($vol['role']); ?></p>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

</main>

<!-- Scripts -->
<script src="https://unpkg.com/vanilla-tilt@1.7.2/dist/vanilla-tilt.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
/* -------------------------
   DATA: Admin Desk members
   (from your uploaded Admin PDF)
   kept in original / transliterated forms
   ------------------------- */
// const adminMembers = [
//   { name: "റഫീഖ് കളത്തിൽ", role: "Admin Desk" },
//   { name: "റയീസ് പി എം", role: "Admin Desk" },
//   { name: "ഷഹനാസ് ഷറഫു", role: "Admin Desk" },
//   { name: "അൻഷൽ ഖദീജ് എംസി", role: "Admin Desk" },
//   { name: "ഷറഫു മൈലാടി", role: "Admin Desk" },
//   { name: "റാസിഖ് സി എച്ച്", role: "Admin Desk" },
//   { name: "ഐഷബ ടീച്ചർ", role: "Admin Desk" },
//   { name: "ഫൗസിയ നിസാർ", role: "Admin Desk" },
//   { name: "ഖദീജ അബു", role: "Admin Desk" },
//   { name: "മുഹമ്മദ് ഷബീർ എം സി", role: "Admin Desk" },
//   { name: "അബു അൽമാസ്", role: "Admin Desk" }
// ];

/* Helper: create initial avatar text (two letters, fallback) */
function initials(name){
  if(!name) return "NA";
  // take first two non-space chars or first letters of two words
  const parts = name.trim().split(/\s+/);
  if(parts.length === 1) return parts[0].slice(0,2).toUpperCase();
  return (parts[0][0] + (parts[1][0] || '')).toUpperCase();
}

/* Render admin desk into grid */
// function renderAdminDesk(){
//   const container = document.getElementById('adminDeskGrid');
//   container.innerHTML = '';
//   adminMembers.forEach(m=>{
//     const el = document.createElement('div');
//     el.className = 'card-neo p-3 text-center';
//     el.setAttribute('data-role', 'Admin Desk');
//     el.setAttribute('data-name', m.name);

//     el.innerHTML = `
//       <div class="d-flex flex-column align-items-center">
//         <div class="avatar mb-3" aria-hidden="true">${initials(m.name)}</div>
//         <p class="member-name">${m.name}</p>
//         <p class="member-role">${m.role}</p>
//         <button class="btn btn-sm btn-outline-primary view-member mt-2" data-member='${JSON.stringify(m).replace(/'/g,"&#39;")}'>View</button>
//       </div>
//     `;
//     container.appendChild(el);
//   });
// }

/* Initialize tilt & AOS & GSAP */ 
AOS.init({ once:true, duration:700, easing:'power2.out' });
VanillaTilt.init(document.querySelectorAll('.card-neo'), { max:10, speed:500, glare:true, "max-glare":0.12 });

// GSAP entrance animations
gsap.registerPlugin(ScrollTrigger);
gsap.from('.card-neo', {
  y: 24, opacity:0, duration: .9, stagger: .06, ease:'power3.out',
  scrollTrigger: { trigger: '.card-neo', start: 'top 90%' }
});

/* Counters (animated) */
function animateCounter(id, end, duration=1400){
  const el = document.getElementById(id);
  let start = 0, startTime = null;
  requestAnimationFrame(function step(ts){
    if(!startTime) startTime = ts;
    const prog = Math.min((ts - startTime)/duration, 1);
    el.textContent = Math.floor(prog * (end - start) + start).toLocaleString();
    if(prog < 1) requestAnimationFrame(step);
  });
}
animateCounter('counterVol', 120); // sample numbers
animateCounter('counterProg', 28);
animateCounter('counterFam', 2300);

/* Donation progress demo */
(function donationInit(){
  const fill = document.getElementById('donFill');
  const pct = document.getElementById('donPct');
  const goal = 50000;
  const current = 18500; // sample
  const percent = Math.round(100 * current / goal);
  setTimeout(()=> {
    fill.style.width = percent + '%';
    pct.innerText = percent + '%';
  }, 500);
})();

/* Member modal handling */
const memberModal = new bootstrap.Modal(document.getElementById('memberModal'));
document.addEventListener('click', (e)=>{
  const btn = e.target.closest('.view-member');
  if(!btn) return;
  const data = btn.getAttribute('data-member');
  let member;
  try { member = JSON.parse(data); } catch(e){ member = { name: btn.closest('[data-name]')?.dataset?.name || 'Member', role: '' }; }
  document.getElementById('modalName').innerText = member.name || 'Member';
  document.getElementById('modalRole').innerText = member.role || '';
  document.getElementById('modalBio').innerText = member.bio || 'Details not available.';
  const contact = (member.email? `Email: ${member.email}` : '') + (member.phone? ` • Phone: ${member.phone}` : '');
  document.getElementById('modalContact').innerText = contact || 'Contact details not provided.';
  document.getElementById('modalAvatar').innerText = initials(member.name || '');
  memberModal.show();
});

/* Search & Filter (client-side) */
const searchInput = document.getElementById('searchInput');
const filterDept = document.getElementById('filterDept');
searchInput.addEventListener('input', applyFilter);
filterDept.addEventListener('change', applyFilter);

function applyFilter(){
  const q = searchInput.value.trim().toLowerCase();
  const dept = filterDept.value.trim();
  // find all member cards (card-neo)
  document.querySelectorAll('.card-neo').forEach(card=>{
    const name = (card.dataset.name || card.querySelector('.member-name')?.innerText || '').toLowerCase();
    const role = (card.dataset.role || card.querySelector('.member-role')?.innerText || '').toLowerCase();
    const deptAttr = (card.dataset.dept || '').toLowerCase();
    const matchesQuery = !q || name.includes(q) || role.includes(q);
    const matchesDept = !dept || deptAttr === dept.toLowerCase() || role.includes(dept.toLowerCase());
    card.style.display = (matchesQuery && matchesDept) ? '' : 'none';
  });
}

/* Render admin desk on load */
// renderAdminDesk();

/* Accessibility: make keyboard focus visible for cards */
document.querySelectorAll('.card-neo').forEach(c => c.setAttribute('tabindex','0'));

/* Small smoothing for anchor buttons */
document.querySelectorAll('a[href^="#"]').forEach(a=>{
  a.addEventListener('click', (e)=>{
    const target = document.querySelector(a.getAttribute('href'));
    if(target){ e.preventDefault(); target.scrollIntoView({ behavior:'smooth', block:'start' }); }
  });
});
</script>
</body>
</html>
