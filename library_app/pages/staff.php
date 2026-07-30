<?php
require_once '../includes/header.php';
$conn=getConnection(); $msg='';
if(isset($_GET['delete'])){ $conn->query("DELETE FROM library_staff WHERE issued_by_id=".(int)$_GET['delete']); $msg='Staff deleted.'; }
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['issued_by_id']??0);
    $n=$conn->real_escape_string($_POST['staff_name']);
    $d=$conn->real_escape_string($_POST['staff_designation']);
    if($id>0){ $conn->query("UPDATE library_staff SET staff_name='$n',staff_designation='$d' WHERE issued_by_id=$id"); $msg='Updated.'; }
    else { $conn->query("INSERT INTO library_staff(staff_name,staff_designation)VALUES('$n','$d')"); $msg='Added.'; }
}
$rows=$conn->query("SELECT * FROM library_staff ORDER BY issued_by_id DESC");
$edit=null; if(isset($_GET['edit'])){ $r=$conn->query("SELECT * FROM library_staff WHERE issued_by_id=".(int)$_GET['edit']); $edit=$r->fetch_assoc(); }
?>
<?php if($msg): ?><div class="alert alert-success"><i class="fa fa-check-circle"></i> <?=$msg?></div><?php endif; ?>
<div class="card">
  <div class="card-header"><div class="card-title">Library Staff</div>
    <div style="display:flex;gap:10px"><div class="search-bar"><i class="fa fa-search"></i><input id="tableSearch" placeholder="Search…"/></div>
    <button class="btn btn-primary" onclick="openModal('sModal')"><i class="fa fa-plus"></i> Add Staff</button></div>
  </div>
  <div class="table-wrap"><table><thead><tr><th>#</th><th>Name</th><th>Designation</th><th>Actions</th></tr></thead><tbody>
  <?php while($r=$rows->fetch_assoc()): ?>
    <tr><td><?=$r['issued_by_id']?></td><td style="font-weight:500"><?=htmlspecialchars($r['staff_name'])?></td><td><?=htmlspecialchars($r['staff_designation'])?></td>
      <td><a href="?edit=<?=$r['issued_by_id']?>" class="btn btn-info btn-sm"><i class="fa fa-pen"></i></a>
          <a href="?delete=<?=$r['issued_by_id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="fa fa-trash"></i></a></td>
    </tr>
  <?php endwhile; ?>
  </tbody></table></div>
</div>
<div class="modal-overlay" id="sModal"><div class="modal">
  <div class="modal-header"><div class="modal-title"><?=$edit?'Edit':'Add'?> Staff</div>
    <button class="modal-close" onclick="closeModal('sModal')"><i class="fa fa-times"></i></button></div>
  <form method="POST"><div class="form-grid">
    <?php if($edit): ?><input type="hidden" name="issued_by_id" value="<?=$edit['issued_by_id']?>"><?php endif; ?>
    <div class="form-group" style="grid-column:1/-1"><label>Staff Name</label><input type="text" name="staff_name" class="form-control" value="<?=htmlspecialchars($edit['staff_name']??'')?>" required/></div>
    <div class="form-group" style="grid-column:1/-1"><label>Designation</label><input type="text" name="staff_designation" class="form-control" value="<?=htmlspecialchars($edit['staff_designation']??'')?>"/></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" onclick="closeModal('sModal')">Cancel</button>
    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save</button></div>
  </form>
</div></div>
<?php if($edit): ?><script>document.addEventListener('DOMContentLoaded',()=>openModal('sModal'));</script><?php endif; ?>
<?php $conn->close(); require_once '../includes/footer.php'; ?>
