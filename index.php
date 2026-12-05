<?php
$currentPage = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KBPD Handbook</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Mobile Header -->
<div class="mobile-header">
    <div class="brand">
        <img src="assets/KBPD.png" alt="KBPD" onerror="this.style.display='none'">
        <span>KBPD HANDBOOK</span>
    </div>
    <button class="hamburger" id="sidebarToggle"><i class="fas fa-bars"></i></button>
</div>

<!-- Sidebar Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <img src="assets/KBPD.png" alt="KBPD" onerror="this.style.display='none'">
        <span>KBPD HANDBOOK</span>
    </div>

    <div class="sidebar-section">Main Menu</div>
    <ul class="sidebar-menu">
        <li><a href="?page=dashboard" class="<?= $currentPage=='dashboard'?'active':'' ?>"><i class="fa-solid fa-house"></i> Dashboard</a></li>
        <li><a href="?page=basic" class="<?= $currentPage=='basic'?'active':'' ?>"><i class="fa-solid fa-book"></i> Basic</a></li>
        <li><a href="?page=roster" class="<?= $currentPage=='roster'?'active':'' ?>"><i class="fa-solid fa-users"></i> Officer & Roster</a></li>
        <li><a href="?page=rules" class="<?= $currentPage=='rules'?'active':'' ?>"><i class="fa-solid fa-scroll"></i> Rules</a></li>
        <li><a href="?page=penalcode" class="<?= $currentPage=='penalcode'?'active':'' ?>"><i class="fa-solid fa-scale-balanced"></i> Penal Code</a></li>
        <li><a href="?page=incident" class="<?= $currentPage=='incident'?'active':'' ?>"><i class="fa-solid fa-book-bookmark"></i> Incident / Panduan Kasus</a></li>
        <li><a href="?page=tencode" class="<?= $currentPage=='tencode'?'active':'' ?>"><i class="fa-solid fa-walkie-talkie"></i> Ten Code</a></li>
    </ul>

    <div class="sidebar-section">Information</div>
    <ul class="sidebar-menu">
        <li><a href="?page=promosi" class="<?= $currentPage=='promosi'?'active':'' ?>"><i class="fa-solid fa-star"></i> Kualifikasi Promosi</a></li>
        <li><a href="?page=ic_recommendation" class="<?= $currentPage=='ic_recommendation'?'active':'' ?>"><i class="fa-solid fa-user-tie"></i> IC Recommendation</a></li>
        <li><a href="?page=prosedur_taktis" class="<?= $currentPage=='prosedur_taktis'?'active':'' ?>"><i class="fa-solid fa-shield-halved"></i> Prosedur Taktis</a></li>
        <li><a href="?page=proses_hukum" class="<?= $currentPage=='proses_hukum'?'active':'' ?>"><i class="fa-solid fa-gavel"></i> Proses Hukum</a></li>
        <li><a href="?page=court_verdict" class="<?= $currentPage=='court_verdict'?'active':'' ?>"><i class="fa-solid fa-scale-balanced"></i> Alur Court Verdict</a></li>
        <li><a href="?page=weapon" class="<?= $currentPage=='weapon'?'active':'' ?>"><i class="fa-solid fa-gun"></i> Weapon Classes</a></li>
    </ul>

    <div class="sidebar-section">Tools & Reports</div>
    <ul class="sidebar-menu">
        <li><a href="?page=report" class="<?= $currentPage=='report'?'active':'' ?>"><i class="fa-solid fa-file-lines"></i> Patrol Report Generator</a></li>
    </ul>

    <div class="sidebar-section">Administrator</div>
    <ul class="sidebar-menu">
        <li><a href="admin.php"><i class="fa-solid fa-lock"></i> Admin Panel</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">
<?php
$validPages = ['dashboard','basic','roster','rules','penalcode','incident','tencode','promosi','ic_recommendation','prosedur_taktis','proses_hukum','court_verdict','weapon','report'];
if (in_array($currentPage, $validPages)) {
    include "pages/{$currentPage}.php";
} else {
    include "pages/maintenance.php";
}
?>
</div>

<script>
const toggle = document.getElementById('sidebarToggle');
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('sidebarOverlay');
toggle.addEventListener('click', () => {
    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');
});
overlay.addEventListener('click', () => {
    sidebar.classList.remove('show');
    overlay.classList.remove('show');
});
</script>
</body>
</html>
