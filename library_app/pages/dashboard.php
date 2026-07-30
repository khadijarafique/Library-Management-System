<?php
require_once '../includes/header.php';
$conn = getConnection();

// Recent issues
$recent_issues = $conn->query("
  SELECT bi.issue_id, b.book_title, CONCAT(m.first_name,' ',m.last_name) AS member,
         bi.issue_date, bi.issue_status
  FROM book_issue bi
  JOIN book b ON bi.book_id=b.book_id
  JOIN member m ON bi.member_id=m.member_id
  ORDER BY bi.issue_id DESC LIMIT 7
");

// Books low on copies
$low_stock = $conn->query("SELECT book_title, copies_available, copies_total FROM book WHERE copies_available<=1 ORDER BY copies_available ASC LIMIT 5");

// Monthly issues (last 6 months)
$monthly = $conn->query("
  SELECT DATE_FORMAT(issue_date,'%b %Y') as month, COUNT(*) as total
  FROM book_issue
  WHERE issue_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
  GROUP BY YEAR(issue_date), MONTH(issue_date)
  ORDER BY issue_date
");
$months = []; $totals = [];
while($r = $monthly->fetch_assoc()) { $months[] = $r['month']; $totals[] = $r['total']; }
$conn->close();
?>

<div class="stat-grid">
  <div class="stat-card gold">
    <div class="stat-icon"><i class="fa fa-book"></i></div>
    <div><div class="stat-value"><?= $stats['books'] ?></div><div class="stat-label">Total Books</div></div>
  </div>
  <div class="stat-card blue">
    <div class="stat-icon"><i class="fa fa-users"></i></div>
    <div><div class="stat-value"><?= $stats['members'] ?></div><div class="stat-label">Members</div></div>
  </div>
  <div class="stat-card green">
    <div class="stat-icon"><i class="fa fa-arrow-right-from-bracket"></i></div>
    <div><div class="stat-value"><?= $stats['issued'] ?></div><div class="stat-label">Currently Issued</div></div>
  </div>
  <div class="stat-card red">
    <div class="stat-icon"><i class="fa fa-triangle-exclamation"></i></div>
    <div><div class="stat-value">PKR <?= number_format($stats['fines'],0) ?></div><div class="stat-label">Total Fines</div></div>
  </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px;flex-wrap:wrap;">

  <div class="card">
    <div class="card-header">
      <div class="card-title">Recent Book Issues</div>
      <a href="issues.php" class="btn btn-ghost btn-sm">View All</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr>
          <th>#</th><th>Book</th><th>Member</th><th>Issue Date</th><th>Status</th>
        </tr></thead>
        <tbody>
        <?php while($r = $recent_issues->fetch_assoc()): ?>
          <tr>
            <td><?= $r['issue_id'] ?></td>
            <td><?= htmlspecialchars($r['book_title']) ?></td>
            <td><?= htmlspecialchars($r['member']) ?></td>
            <td><?= $r['issue_date'] ?></td>
            <td>
              <?php if($r['issue_status']==='issued'): ?>
                <span class="badge badge-info">Issued</span>
              <?php else: ?>
                <span class="badge badge-success">Returned</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div class="card-title">Low Stock Alert</div>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Book</th><th>Avail.</th><th>Total</th></tr></thead>
        <tbody>
        <?php while($r = $low_stock->fetch_assoc()): ?>
          <tr>
            <td><?= htmlspecialchars(substr($r['book_title'],0,30)) ?>...</td>
            <td><span class="badge badge-danger"><?= $r['copies_available'] ?></span></td>
            <td><?= $r['copies_total'] ?></td>
          </tr>
        <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>

</div>

<?php require_once '../includes/footer.php'; ?>
