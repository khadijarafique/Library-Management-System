<?php
require_once '../includes/header.php';
$conn = getConnection();
$msg = '';

if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM book_issue WHERE issue_id=".(int)$_GET['delete']);
    $msg = 'Issue record deleted.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id     = (int)($_POST['issue_id'] ?? 0);
    $book   = (int)$_POST['book_id'];
    $mem    = (int)$_POST['member_id'];
    $idate  = $conn->real_escape_string($_POST['issue_date']);
    $rdate  = $_POST['return_date'] ? "'".$conn->real_escape_string($_POST['return_date'])."'" : 'NULL';
    $status = $conn->real_escape_string($_POST['issue_status']);
    $staff  = (int)$_POST['issued_by_id'];

    if ($id > 0) {
        $conn->query("UPDATE book_issue SET book_id=$book,member_id=$mem,issue_date='$idate',return_date=$rdate,issue_status='$status',issued_by_id=$staff WHERE issue_id=$id");
        $msg = 'Issue updated.';
    } else {
        $conn->query("INSERT INTO book_issue (book_id,member_id,issue_date,return_date,issue_status,issued_by_id) VALUES ($book,$mem,'$idate',$rdate,'$status',$staff)");
        // Decrease copies_available
        $conn->query("UPDATE book SET copies_available=copies_available-1 WHERE book_id=$book AND copies_available>0");
        $msg = 'Book issued successfully.';
    }
}

$books   = $conn->query("SELECT book_id, book_title FROM book WHERE copies_available>0 ORDER BY book_title");
$members = $conn->query("SELECT member_id, CONCAT(first_name,' ',last_name) AS name FROM member ORDER BY first_name");
$staffs  = $conn->query("SELECT * FROM library_staff");
$issues  = $conn->query("
  SELECT bi.*, b.book_title, CONCAT(m.first_name,' ',m.last_name) AS member_name, ls.staff_name
  FROM book_issue bi
  JOIN book b ON bi.book_id=b.book_id
  JOIN member m ON bi.member_id=m.member_id
  LEFT JOIN library_staff ls ON bi.issued_by_id=ls.issued_by_id
  ORDER BY bi.issue_id DESC
");
$edit = null;
if (isset($_GET['edit'])) {
    $r = $conn->query("SELECT * FROM book_issue WHERE issue_id=".(int)$_GET['edit']);
    $edit = $r->fetch_assoc();
}
?>

<?php if($msg): ?><div class="alert alert-success"><i class="fa fa-check-circle"></i> <?= $msg ?></div><?php endif; ?>

<div class="card">
  <div class="card-header">
    <div class="card-title">Book Issues</div>
    <div style="display:flex;gap:10px;align-items:center;">
      <div class="search-bar"><i class="fa fa-search"></i><input id="tableSearch" placeholder="Search issues…"/></div>
      <button class="btn btn-primary" onclick="openModal('issueModal')"><i class="fa fa-plus"></i> Issue Book</button>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>#</th><th>Book</th><th>Member</th><th>Issued By</th><th>Issue Date</th><th>Return Date</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php while($r = $issues->fetch_assoc()): ?>
        <tr>
          <td><?= $r['issue_id'] ?></td>
          <td><?= htmlspecialchars($r['book_title']) ?></td>
          <td><?= htmlspecialchars($r['member_name']) ?></td>
          <td><?= htmlspecialchars($r['staff_name'] ?? '—') ?></td>
          <td><?= $r['issue_date'] ?></td>
          <td><?= $r['return_date'] ?? '<span style="color:var(--text2)">Pending</span>' ?></td>
          <td>
            <?php $s = $r['issue_status']; ?>
            <span class="badge <?= $s==='issued'?'badge-info':'badge-success' ?>"><?= ucfirst($s) ?></span>
          </td>
          <td>
            <a href="?edit=<?= $r['issue_id'] ?>" class="btn btn-info btn-sm"><i class="fa fa-pen"></i></a>
            <a href="?delete=<?= $r['issue_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="issueModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title"><?= $edit ? 'Edit Issue' : 'Issue a Book' ?></div>
      <button class="modal-close" onclick="closeModal('issueModal')"><i class="fa fa-times"></i></button>
    </div>
    <form method="POST">
      <?php if($edit): ?><input type="hidden" name="issue_id" value="<?= $edit['issue_id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <div class="form-group"><label>Book</label>
          <select name="book_id" class="form-control" required>
            <?php $books->data_seek(0); while($b=$books->fetch_assoc()): ?>
              <option value="<?=$b['book_id']?>" <?= ($edit['book_id']??'')==$b['book_id']?'selected':'' ?>><?= htmlspecialchars($b['book_title']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-group"><label>Member</label>
          <select name="member_id" class="form-control" required>
            <?php $members->data_seek(0); while($m=$members->fetch_assoc()): ?>
              <option value="<?=$m['member_id']?>" <?= ($edit['member_id']??'')==$m['member_id']?'selected':'' ?>><?= htmlspecialchars($m['name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-group"><label>Issue Date</label>
          <input type="date" name="issue_date" class="form-control" value="<?= $edit['issue_date'] ?? date('Y-m-d') ?>" required/>
        </div>
        <div class="form-group"><label>Return Date</label>
          <input type="date" name="return_date" class="form-control" value="<?= $edit['return_date'] ?? '' ?>"/>
        </div>
        <div class="form-group"><label>Status</label>
          <select name="issue_status" class="form-control">
            <option value="issued" <?= ($edit['issue_status']??'')==='issued'?'selected':'' ?>>Issued</option>
            <option value="returned" <?= ($edit['issue_status']??'')==='returned'?'selected':'' ?>>Returned</option>
          </select>
        </div>
        <div class="form-group"><label>Issued By (Staff)</label>
          <select name="issued_by_id" class="form-control">
            <?php $staffs->data_seek(0); while($s=$staffs->fetch_assoc()): ?>
              <option value="<?=$s['issued_by_id']?>" <?= ($edit['issued_by_id']??'')==$s['issued_by_id']?'selected':'' ?>><?= htmlspecialchars($s['staff_name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('issueModal')">Cancel</button>
        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> <?= $edit?'Update':'Issue Book' ?></button>
      </div>
    </form>
  </div>
</div>
<?php if($edit): ?><script>document.addEventListener('DOMContentLoaded',()=>openModal('issueModal'));</script><?php endif; ?>
<?php $conn->close(); require_once '../includes/footer.php'; ?>
