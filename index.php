<?php
$pageTitle = "ETTS | Vehicle Tracking & Fleet Management";
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="description" content="ETTS vehicle tracking and fleet management solutions. Monitor vehicles, routes and fleet activity in one place.">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link rel="icon" href="assets/img/logo.svg" type="image/svg+xml">
  <link rel="preconnect" href="https://unpkg.com">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="app-shell">
    <aside class="sidebar" id="sidebar">
      <a class="brand" href="#"><img src="assets/img/logo.svg" alt="ETTS logo"><span><b>ETTS</b><small>Fleet Intelligence</small></span></a>
      <div class="side-label">WORKSPACE</div>
      <nav class="nav">
        <a class="nav-link active" href="#overview"><span>▦</span> Overview</a>
        <a class="nav-link" href="#vehicles"><span>▣</span> Vehicles <em>12</em></a>
        <a class="nav-link" href="#live-map"><span>⌖</span> Live Map</a>
        <a class="nav-link" href="#trips"><span>⇄</span> Trips & Routes</a>
        <a class="nav-link" href="#reports"><span>▤</span> Reports</a>
      </nav>
      <div class="side-label tools-label">MANAGEMENT</div>
      <nav class="nav">
        <a class="nav-link" href="#drivers"><span>♙</span> Drivers</a>
        <a class="nav-link" href="#alerts"><span>♧</span> Alerts <em class="alert-count">3</em></a>
        <a class="nav-link" href="#settings"><span>⚙</span> Settings</a>
      </nav>
      <div class="sidebar-bottom">
        <div class="support-card"><div class="support-icon">✦</div><b>Need assistance?</b><p>Our support team is ready to help.</p><a href="mailto:info@eagletradingandtrackersolution.com">Contact support ↗</a></div>
        <div class="user-mini"><div class="avatar">AD</div><div><b>Administrator</b><small>Fleet Manager</small></div><button aria-label="User menu">•••</button></div>
      </div>
    </aside>
    <main class="main-content" id="overview">
      <header class="topbar"><button class="mobile-menu" id="menuToggle" aria-label="Open menu">☰</button><div class="breadcrumb">Workspace <span>/</span> <b>Overview</b></div><div class="top-actions"><span class="live-pill"><i></i> System operational</span><button class="icon-button" title="Notifications">♧<i class="notification-dot"></i></button><div class="top-date" id="todayLabel"></div></div></header>
      <section class="page-heading"><div><div class="eyebrow">FLEET OVERVIEW</div><h1>Good morning, Administrator <span>✦</span></h1><p>Here’s what’s happening with your fleet today.</p></div><div class="heading-actions"><button class="btn btn-light" id="exportBtn">⇩ Export report</button><button class="btn btn-primary" id="addVehicleBtn">＋ Add vehicle</button></div></section>
      <section class="stats-grid" aria-label="Fleet statistics">
        <article class="stat-card"><div class="stat-top"><span>Total vehicles</span><span class="stat-icon green">▣</span></div><div class="stat-value" id="totalVehicles">12</div><div class="stat-foot"><span class="trend up">↗ 2 added</span> this month</div></article>
        <article class="stat-card"><div class="stat-top"><span>Moving</span><span class="stat-icon blue">➤</span></div><div class="stat-value" id="movingVehicles">08</div><div class="stat-foot"><span class="status-dot moving"></span> Currently on the road</div></article>
        <article class="stat-card"><div class="stat-top"><span>Parked</span><span class="stat-icon amber">▤</span></div><div class="stat-value" id="parkedVehicles">03</div><div class="stat-foot"><span class="status-dot parked"></span> Ignition turned off</div></article>
        <article class="stat-card"><div class="stat-top"><span>Offline</span><span class="stat-icon red">⌁</span></div><div class="stat-value" id="offlineVehicles">01</div><div class="stat-foot"><span class="status-dot offline"></span> Requires attention</div></article>
      </section>
      <section class="content-grid">
        <article class="panel map-panel" id="live-map"><div class="panel-heading"><div><h2>Live vehicle locations</h2><p>Monitor your fleet in real time</p></div><div class="map-tools"><span class="live-pill"><i></i> Live demo</span><button class="square-btn" id="fitMap" title="Fit map">⛶</button></div></div><div id="fleetMap" role="application" aria-label="Map showing sample fleet locations"></div><div class="map-legend"><span><i class="legend-dot green-dot"></i> Moving <b id="movingLegend">08</b></span><span><i class="legend-dot amber-dot"></i> Parked <b id="parkedLegend">03</b></span><span><i class="legend-dot red-dot"></i> Offline <b id="offlineLegend">01</b></span></div></article>
        <article class="panel activity-panel" id="alerts"><div class="panel-heading"><div><h2>Recent activity</h2><p>Latest fleet updates</p></div><a href="#reports" class="text-link">View all ↗</a></div><div class="activity-list" id="activityList"><div class="activity-item"><span class="activity-symbol green">↗</span><div><b>ETTS-102 started moving</b><p>Korangi Industrial Area, Karachi</p><small>2 minutes ago</small></div></div><div class="activity-item"><span class="activity-symbol amber">Ⅱ</span><div><b>ETTS-108 stopped</b><p>Shahrah-e-Faisal, Karachi</p><small>18 minutes ago</small></div></div><div class="activity-item"><span class="activity-symbol red">!</span><div><b>ETTS-111 signal lost</b><p>Last seen: Gulshan-e-Iqbal, Karachi</p><small>42 minutes ago</small></div></div><div class="activity-item"><span class="activity-symbol blue">✓</span><div><b>Daily trip report generated</b><p>Fleet summary is ready</p><small>1 hour ago</small></div></div></div><a class="activity-footer" href="#alerts">See all activity <span>→</span></a></article>
      </section>
      <section class="panel vehicles-panel" id="vehicles"><div class="panel-heading vehicle-heading"><div><h2>Fleet vehicles</h2><p>Track and manage your registered vehicles</p></div><div class="table-actions"><label class="search-box">⌕ <input type="search" id="vehicleSearch" placeholder="Search vehicle..."></label><select id="statusFilter" aria-label="Filter by status"><option value="all">All statuses</option><option value="Moving">Moving</option><option value="Parked">Parked</option><option value="Offline">Offline</option></select></div></div><div class="table-wrap"><table><thead><tr><th>VEHICLE</th><th>STATUS</th><th>DRIVER</th><th>LAST LOCATION</th><th>LAST UPDATE</th><th></th></tr></thead><tbody id="vehicleRows"></tbody></table></div><div class="table-footer"><span id="vehicleCount">Showing 5 of 12 vehicles</span><a href="#vehicles">View all vehicles →</a></div></section>
      <footer class="footer"><span>© <?= date('Y') ?> Eagle Tech and Trading Solutions (Pvt) Ltd.</span><span>ETTS Fleet Management <b>•</b> Demo dashboard</span></footer>
    </main>
  </div>
  <div class="modal-backdrop" id="vehicleModal" hidden><div class="modal"><button class="modal-close" id="closeModal" aria-label="Close">×</button><div class="eyebrow">FLEET MANAGEMENT</div><h2>Add a vehicle</h2><p>This demo form shows the planned workflow. Connect the database API to save records.</p><form id="addVehicleForm"><label>Vehicle registration<input name="registration" required placeholder="ABC-123"></label><label>Vehicle type<select name="type"><option>Car</option><option>Van</option><option>Truck</option><option>Motorcycle</option></select></label><label>Driver name<input name="driver" placeholder="Driver name"></label><button class="btn btn-primary" type="submit">Add to demo list</button></form></div></div>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
  <script src="assets/js/app.js"></script>
</body></html>