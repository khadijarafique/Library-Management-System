<?php
require_once '../includes/header.php';
$conn = getConnection();
$msg = '';

if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM member WHERE member_id=".(int)$_GET['delete']);
    $msg = 'Member deleted.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id   = (int)($_POST['member_id'] ?? 0);
    $fn   = $conn->real_escape_string($_POST['first_name']);
    $ln   = $conn->real_escape_string($_POST['last_name']);
    $city = $conn->real_escape_string($_POST['city']);
    $mob  = $conn->real_escape_string($_POST['mobile_no']);
    $em   = $conn->real_escape_string($_POST['email_id']);
    $dob  = $conn->real_escape_string($_POST['date_of_birth']);
    $sid  = (int)$_POST['active_status_id'];

    if ($id > 0) {
        $conn->query("UPDATE member SET first_name='$fn',last_name='$ln',city='$city',mobile_no='$mob',email_id='$em',date_of_birth='$dob',active_status_id=$sid WHERE member_id=$id");
        $msg = 'Member updated.';
    } else {
        $conn->query("INSERT INTO member (first_name,last_name,city,mobile_no,email_id,date_of_birth,active_status_id) VALUES ('$fn','$ln','$city','$mob','$em','$dob',$sid)");
        $msg = 'Member added.';
    }
}

$statuses = $conn->query("SELECT * FROM member_status");
$members  = $conn->query("
  SELECT m.*, ms.account_type, ms.account_status
  FROM member m
  LEFT JOIN member_status ms ON m.active_status_id=ms.active_status_id
  ORDER BY m.member_id DESC
");
$edit = null;
if (isset($_GET['edit'])) {
    $r = $conn->query("SELECT * FROM member WHERE member_id=".(int)$_GET['edit']);
    $edit = $r->fetch_assoc();
}
?>

<?php if($msg): ?><div class="alert alert-success"><i class="fa fa-check-circle"></i> <?= $msg ?></div><?php endif; ?>

<div class="card">
  <div class="card-header">
    <div class="card-title">Members</div>
    <div style="display:flex;gap:10px;align-items:center;">
      <div class="search-bar"><i class="fa fa-search"></i><input id="tableSearch" placeholder="Search members…"/></div>
      <button class="btn btn-primary" onclick="openModal('memberModal')"><i class="fa fa-plus"></i> Add Member</button>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>#</th><th>Name</th><th>City</th><th>Mobile</th><th>Email</th><th>DOB</th><th>Type</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
      <?php while($r = $members->fetch_assoc()): ?>
        <tr>
          <td><?= $r['member_id'] ?></td>
          <td style="font-weight:500"><?= htmlspecialchars($r['first_name'].' '.$r['last_name']) ?></td>
          <td><?= htmlspecialchars($r['city']) ?></td>
          <td><?= htmlspecialchars($r['mobile_no']) ?></td>
          <td><?= htmlspecialchars($r['email_id']) ?></td>
          <td><?= $r['date_of_birth'] ?></td>
          <td><?= htmlspecialchars($r['account_type'] ?? '—') ?></td>
          <td>
            <?php $s = strtolower($r['account_status'] ?? ''); ?>
            <span class="badge <?= $s==='active'?'badge-success':'badge-danger' ?>">
              <?= ucfirst($r['account_status'] ?? 'N/A') ?>
            </span>
          </td>
          <td>
            <a href="?edit=<?= $r['member_id'] ?>" class="btn btn-info btn-sm"><i class="fa fa-pen"></i></a>
            <a href="?delete=<?= $r['member_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-overlay" id="memberModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title"><?= $edit ? 'Edit Member' : 'Add Member' ?></div>
      <button class="modal-close" onclick="closeModal('memberModal')"><i class="fa fa-times"></i></button>
    </div>
    <form method="POST">
      <?php if($edit): ?><input type="hidden" name="member_id" value="<?= $edit['member_id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <div class="form-group"><label>First Name</label>
          <input type="text" name="first_name" class="form-control" value="<?= htmlspecialchars($edit['first_name'] ?? '') ?>" required/>
        </div>
        <div class="form-group"><label>Last Name</label>
          <input type="text" name="last_name" class="form-control" value="<?= htmlspecialchars($edit['last_name'] ?? '') ?>" required/>
        </div>
        <div class="form-group"><label>City</label>
          <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($edit['city'] ?? '') ?>"/>
        </div>
        <div class="form-group"><label>Mobile</label>
          <input type="text" name="mobile_no" class="form-control" value="<?= htmlspecialchars($edit['mobile_no'] ?? '') ?>"/>
        </div>
        <div class="form-group" style="grid-column:1/-1"><label>Email</label>
          <input type="email" name="email_id" class="form-control" value="<?= htmlspecialchars($edit['email_id'] ?? '') ?>"/>
        </div>
        <div class="form-group"><label>Date of Birth</label>
          <input type="date" name="date_of_birth" class="form-control" value="<?= $edit['date_of_birth'] ?? '' ?>"/>
        </div>
        <div class="form-group"><label>Membership Status</label>
          <select name="active_status_id" class="form-control">
            <?php $statuses->data_seek(0); while($s=$statuses->fetch_assoc()): ?>
              <option value="<?=$s['active_status_id']?>" <?= ($edit['active_status_id']??'')==$s['active_status_id']?'selected':'' ?>>
                <?= htmlspecialchars($s['account_type'].' – '.$s['account_status']) ?>
              </option>
            <?php endwhile; ?>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('memberModal')">Cancel</button>
        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> <?= $edit?'Update':'Save' ?></button>
      </div>
    </form>
  </div>
</div>
<?php if($edit): ?><script>document.addEventListener('DOMContentLoaded',()=>openModal('memberModal'));</script><?php endif; ?>
<?php $conn->close(); require_once '../includes/footer.php'; ?>
