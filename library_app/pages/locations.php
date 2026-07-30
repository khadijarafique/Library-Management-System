<?php
require_once '../includes/header.php';
$conn=getConnection(); $msg='';
if(isset($_GET['delete'])){ $conn->query("DELETE FROM location WHERE location_id=".(int)$_GET['delete']); $msg='Deleted.'; }
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['location_id']??0);
    $sn=$conn->real_escape_string($_POST['shelf_no']);
    $nm=$conn->real_escape_string($_POST['shelf_name']);
    $fn=(int)$_POST['floor_no'];
    if($id>0){ $conn->query("UPDATE location SET shelf_no='$sn',shelf_name='$nm',floor_no=$fn WHERE location_id=$id"); $msg='Updated.'; }
    else { $conn->query("INSERT INTO location(shelf_no,shelf_name,floor_no)VALUES('$sn','$nm',$fn)"); $msg='Added.'; }
}
$rows=$conn->query("SELECT * FROM location ORDER BY floor_no,shelf_no");
$edit=null; if(isset($_GET['edit'])){ $r=$conn->query("SELECT * FROM location WHERE location_id=".(int)$_GET['edit']); $edit=$r->fetch_assoc(); }
?>
<?php if($msg): ?><div class="alert alert-success"><i class="fa fa-check-circle"></i> <?=$msg?></div><?php endif; ?>
<div class="card">
  <div class="card-header"><div class="card-title">Shelf Locations</div>
    <div style="display:flex;gap:10px"><div class="search-bar"><i class="fa fa-search"></i><input id="tableSearch" placeholder="Search…"/></div>
    <button class="btn btn-primary" onclick="openModal('lModal')"><i class="fa fa-plus"></i> Add Location</button></div>
  </div>
  <div class="table-wrap"><table><thead><tr><th>#</th><th>Shelf No</th><th>Shelf Name</th><th>Floor</th><th>Actions</th></tr></thead><tbody>
  <?php while($r=$rows->fetch_assoc()): ?>
    <tr><td><?=$r['location_id']?></td><td><?=htmlspecialchars($r['shelf_no'])?></td><td><?=htmlspecialchars($r['shelf_name'])?></td><td><?=$r['floor_no']?></td>
      <td><a href="?edit=<?=$r['location_id']?>" class="btn btn-info btn-sm"><i class="fa fa-pen"></i></a>
          <a href="?delete=<?=$r['location_id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="fa fa-trash"></i></a></td>
    </tr>
  <?php endwhile; ?>
  </tbody></table></div>
</div>
<div class="modal-overlay" id="lModal"><div class="modal">
  <div class="modal-header"><div class="modal-title"><?=$edit?'Edit':'Add'?> Location</div>
    <button class="modal-close" onclick="closeModal('lModal')"><i class="fa fa-times"></i></button></div>
  <form method="POST"><div class="form-grid">
    <?php if($edit): ?><input type="hidden" name="location_id" value="<?=$edit['location_id']?>"><?php endif; ?>
    <div class="form-group"><label>Shelf No</label><input type="text" name="shelf_no" class="form-control" value="<?=htmlspecialchars($edit['shelf_no']??'')?>" required/></div>
    <div class="form-group"><label>Shelf Name</label><input type="text" name="shelf_name" class="form-control" value="<?=htmlspecialchars($edit['shelf_name']??'')?>" required/></div>
    <div class="form-group"><label>Floor No</label><input type="number" name="floor_no" class="form-control" value="<?=$edit['floor_no']??1?>" min="1"/></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" onclick="closeModal('lModal')">Cancel</button>
    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save</button></div>
  </form>
</div></div>
<?php if($edit): ?><script>document.addEventListener('DOMContentLoaded',()=>openModal('lModal'));</script><?php endif; ?>
<?php $conn->close(); require_once '../includes/footer.php'; ?>
