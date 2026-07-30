<?php
session_start();
require_once __DIR__ . '/../config/database.php';

// Fetch dashboard stats
$conn = getConnection();
$stats = [];

$res = $conn->query("SELECT COUNT(*) as c FROM book"); $stats['books'] = $res->fetch_assoc()['c'];
$res = $conn->query("SELECT COUNT(*) as c FROM member"); $stats['members'] = $res->fetch_assoc()['c'];
$res = $conn->query("SELECT COUNT(*) as c FROM book_issue WHERE issue_status='issued'"); $stats['issued'] = $res->fetch_assoc()['c'];
$res = $conn->query("SELECT COALESCE(SUM(fine_total),0) as c FROM fine_due"); $stats['fines'] = $res->fetch_assoc()['c'];
$conn->close();

$current_page = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>LibraFlow – <?= ucfirst($current_page) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<link rel="stylesheet" href="../assets/css/style.css"/>
</head>
<body>
<!-- Sidebar -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <span class="brand-icon"><i class="fa-solid fa-book-open"></i></span>
    <div>
      <div class="brand-name">LibraFlow</div>
      <div class="brand-sub">Library Management</div>
    </div>
  </div>
  <nav class="sidebar-nav">
    <a href="dashboard.php" class="nav-item <?= $current_page==='dashboard'?'active':'' ?>">
      <i class="fa fa-gauge-high"></i><span>Dashboard</span>
    </a>
    <div class="nav-section">Catalog</div>
    <a href="books.php" class="nav-item <?= $current_page==='books'?'active':'' ?>">
      <i class="fa fa-book"></i><span>Books</span>
    </a>
    <a href="authors.php" class="nav-item <?= $current_page==='authors'?'active':'' ?>">
      <i class="fa fa-pen-nib"></i><span>Authors</span>
    </a>
    <a href="categories.php" class="nav-item <?= $current_page==='categories'?'active':'' ?>">
      <i class="fa fa-tags"></i><span>Categories</span>
    </a>
    <a href="publishers.php" class="nav-item <?= $current_page==='publishers'?'active':'' ?>">
      <i class="fa fa-building"></i><span>Publishers</span>
    </a>
    <div class="nav-section">Circulation</div>
    <a href="members.php" class="nav-item <?= $current_page==='members'?'active':'' ?>">
      <i class="fa fa-users"></i><span>Members</span>
    </a>
    <a href="issues.php" class="nav-item <?= $current_page==='issues'?'active':'' ?>">
      <i class="fa fa-arrow-right-from-bracket"></i><span>Book Issues</span>
    </a>
    <a href="requests.php" class="nav-item <?= $current_page==='requests'?'active':'' ?>">
      <i class="fa fa-clock-rotate-left"></i><span>Requests</span>
    </a>
    <div class="nav-section">Finance</div>
    <a href="fines.php" class="nav-item <?= $current_page==='fines'?'active':'' ?>">
      <i class="fa fa-triangle-exclamation"></i><span>Fines Due</span>
    </a>
    <a href="payments.php" class="nav-item <?= $current_page==='payments'?'active':'' ?>">
      <i class="fa fa-credit-card"></i><span>Payments</span>
    </a>
    <div class="nav-section">Admin</div>
    <a href="staff.php" class="nav-item <?= $current_page==='staff'?'active':'' ?>">
      <i class="fa fa-id-badge"></i><span>Staff</span>
    </a>
    <a href="locations.php" class="nav-item <?= $current_page==='locations'?'active':'' ?>">
      <i class="fa fa-location-dot"></i><span>Locations</span>
    </a>
  </nav>
</aside>

<!-- Main -->
<div class="main-wrapper">
  <header class="topbar">
    <button class="menu-toggle" id="menuToggle"><i class="fa fa-bars"></i></button>
    <div class="topbar-title"><?= ucfirst($current_page) ?></div>
    <div class="topbar-right">
      <span class="topbar-stat"><i class="fa fa-book"></i> <?= $stats['books'] ?> Books</span>
      <span class="topbar-stat"><i class="fa fa-users"></i> <?= $stats['members'] ?> Members</span>
      <span class="topbar-stat alert-stat"><i class="fa fa-triangle-exclamation"></i> PKR <?= number_format($stats['fines'],0) ?> Fines</span>
    </div>
  </header>
  <div class="page-content">
