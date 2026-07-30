<?php
require_once '../includes/header.php';
$conn = getConnection();
$msg = '';

if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM fine_due WHERE fine_id=".(int)$_GET['delete']);
    $msg = 'Fine deleted.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id    = (int)($_POST['fine_id'] ?? 0);
    $mem   = (int)$_POST['member_id'];
    $issue = (int)$_POST['issue_id'];
    $date  = $conn->real_escape_string($_POST['fine_date']);
    $total = (float)$_POST['fine_total'];

    if ($id > 0) {
        $conn->query("UPDATE fine_due SET member_id=$mem,issue_id=$issue,fine_date='$date',fine_total=$total WHERE fine_id=$id");
        $msg = 'Fine updated.';
    } else {
        $conn->query("INSERT INTO fine_due (member_id,issue_id,fine_date,fine_total) VALUES ($mem,$issue,'$date',$total)");
        $msg = 'Fine added.';
    }
}

$members = $conn->query("SELECT member_id, CONCAT(first_name,' ',last_name) AS name FROM member");
$issues2 = $conn->query("SELECT issue_id, book_id FROM book_issue");
$fines   = $conn->query("
  SELECT fd.*, CONCAT(m.first_name,' ',m.last_name) AS member_name, b.book_title
  FROM fine_due fd
  JOIN member m ON fd.member_id=m.member_id
  JOIN book_issue bi ON fd.issue_id=bi.issue_id
  JOIN book b ON bi.book_id=b.book_id
  ORDER BY fd.fine_id DESC
");
$total_fines = $conn->query("SELECT SUM(fine_total) as t FROM fine_due")->fetch_assoc()['t'];
$edit = null;
if (isset($_GET['edit'])) {
    $r=$conn->query("SELECT * FROM fine_due WHERE fine_id=".(int)$_GET['edit']);
    $edit=$r->fetch_assoc();
}
?>

<?php if($msg): ?><div class="alert alert-success"><i class="fa fa-check-circle"></i> <?= $msg ?></div><?php endif; ?>

<div class="stat-grid" style="margin-bottom:20px">
  <div class="stat-card red">
    <div class="stat-icon"><i class="fa fa-triangle-exclamation"></i></div>
    <div><div class="stat-value">PKR <?= number_format($total_fines,0) ?></div><div class="stat-label">Total Fines Outstanding</div></div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <div class="card-title">Fines Due</div>
    <div style="display:flex;gap:10px;align-items:center;">
      <div class="search-bar"><i class="fa fa-search"></i><input id="tableSearch" placeholder="Search fines…"/></div>
      <button class="btn btn-primary" onclick="openModal('fineModal')"><i class="fa fa-plus"></i> Add Fine</button>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>#</th><th>Member</th><th>Book</th><th>Issue ID</th><th>Fine Date</th><th>Amount (PKR)</th><th>Actions</th></tr></thead>
      <tbody>
      <?php while($r=$fines->fetch_assoc()): ?>
        <tr>
          <td><?= $r['fine_id'] ?></td>
          <td><?= htmlspecialchars($r['member_name']) ?></td>
          <td><?= htmlspecialchars($r['book_title']) ?></td>
          <td><?= $r['issue_id'] ?></td>
          <td><?= $r['fine_date'] ?></td>
          <td><span style="color:var(--danger);font-weight:600"><?= number_format($r['fine_total'],2) ?></span></td>
          <td>
            <a href="?edit=<?= $r['fine_id'] ?>" class="btn btn-info btn-sm"><i class="fa fa-pen"></i></a>
            <a href="?delete=<?= $r['fine_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="fineModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title"><?= $edit?'Edit Fine':'Add Fine' ?></div>
      <button class="modal-close" onclick="closeModal('fineModal')"><i class="fa fa-times"></i></button>
    </div>
    <form method="POST">
      <?php if($edit): ?><input type="hidden" name="fine_id" value="<?= $edit['fine_id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <div class="form-group"><label>Member</label>
          <select name="member_id" class="form-control">
            <?php $members->data_seek(0); while($m=$members->fetch_assoc()): ?>
              <option value="<?=$m['member_id']?>" <?= ($edit['member_id']??'')==$m['member_id']?'selected':'' ?>><?= htmlspecialchars($m['name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-group"><label>Issue ID</label>
          <select name="issue_id" class="form-control">
            <?php $issues2->data_seek(0); while($i=$issues2->fetch_assoc()): ?>
              <option value="<?=$i['issue_id']?>" <?= ($edit['issue_id']??'')==$i['issue_id']?'selected':'' ?>>Issue #<?= $i['issue_id'] ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-group"><label>Fine Date</label>
          <input type="date" name="fine_date" class="form-control" value="<?= $edit['fine_date'] ?? date('Y-m-d') ?>"/>
        </div>
        <div class="form-group"><label>Amount (PKR)</label>
          <input type="number" step="0.01" name="fine_total" class="form-control" value="<?= $edit['fine_total'] ?? 0 ?>"/>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('fineModal')">Cancel</button>
        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> <?= $edit?'Update':'Save' ?></button>
      </div>
    </form>
  </div>
</div>
<?php if($edit): ?><script>document.addEventListener('DOMContentLoaded',()=>openModal('fineModal'));</script><?php endif; ?>
<?php $conn->close(); require_once '../includes/footer.php'; ?>
