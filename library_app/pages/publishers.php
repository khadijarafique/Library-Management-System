<?php
require_once '../includes/header.php';
$conn=getConnection(); $msg='';
if(isset($_GET['delete'])){ $conn->query("DELETE FROM publisher WHERE publisher_id=".(int)$_GET['delete']); $msg='Deleted.'; }
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['publisher_id']??0);
    $n=$conn->real_escape_string($_POST['publisher_name']);
    $l=$conn->real_escape_string($_POST['publication_language']);
    $t=$conn->real_escape_string($_POST['publication_type']);
    if($id>0){ $conn->query("UPDATE publisher SET publisher_name='$n',publication_language='$l',publication_type='$t' WHERE publisher_id=$id"); $msg='Updated.'; }
    else { $conn->query("INSERT INTO publisher(publisher_name,publication_language,publication_type)VALUES('$n','$l','$t')"); $msg='Added.'; }
}
$rows=$conn->query("SELECT p.*,COUNT(b.book_id) as books FROM publisher p LEFT JOIN book b ON p.publisher_id=b.publisher_id GROUP BY p.publisher_id ORDER BY p.publisher_name");
$edit=null; if(isset($_GET['edit'])){ $r=$conn->query("SELECT * FROM publisher WHERE publisher_id=".(int)$_GET['edit']); $edit=$r->fetch_assoc(); }
?>
<?php if($msg): ?><div class="alert alert-success"><i class="fa fa-check-circle"></i> <?=$msg?></div><?php endif; ?>
<div class="card">
  <div class="card-header"><div class="card-title">Publishers</div>
    <div style="display:flex;gap:10px"><div class="search-bar"><i class="fa fa-search"></i><input id="tableSearch" placeholder="Search…"/></div>
    <button class="btn btn-primary" onclick="openModal('pModal')"><i class="fa fa-plus"></i> Add</button></div>
  </div>
  <div class="table-wrap"><table><thead><tr><th>#</th><th>Name</th><th>Language</th><th>Type</th><th>Books</th><th>Actions</th></tr></thead><tbody>
  <?php while($r=$rows->fetch_assoc()): ?>
    <tr><td><?=$r['publisher_id']?></td><td><?=htmlspecialchars($r['publisher_name'])?></td>
      <td><?=htmlspecialchars($r['publication_language'])?></td><td><?=htmlspecialchars($r['publication_type'])?></td>
      <td><span class="badge badge-info"><?=$r['books']?></span></td>
      <td><a href="?edit=<?=$r['publisher_id']?>" class="btn btn-info btn-sm"><i class="fa fa-pen"></i></a>
          <a href="?delete=<?=$r['publisher_id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="fa fa-trash"></i></a></td>
    </tr>
  <?php endwhile; ?>
  </tbody></table></div>
</div>
<div class="modal-overlay" id="pModal"><div class="modal">
  <div class="modal-header"><div class="modal-title"><?=$edit?'Edit':'Add'?> Publisher</div>
    <button class="modal-close" onclick="closeModal('pModal')"><i class="fa fa-times"></i></button></div>
  <form method="POST"><div class="form-grid">
    <?php if($edit): ?><input type="hidden" name="publisher_id" value="<?=$edit['publisher_id']?>"><?php endif; ?>
    <div class="form-group" style="grid-column:1/-1"><label>Publisher Name</label><input type="text" name="publisher_name" class="form-control" value="<?=htmlspecialchars($edit['publisher_name']??'')?>" required/></div>
    <div class="form-group"><label>Language</label><input type="text" name="publication_language" class="form-control" value="<?=htmlspecialchars($edit['publication_language']??'')?>"/></div>
    <div class="form-group"><label>Type</label>
      <select name="publication_type" class="form-control"><option value="Print" <?=($edit['publication_type']??'')==='Print'?'selected':''?>>Print</option><option value="Digital" <?=($edit['publication_type']??'')==='Digital'?'selected':''?>>Digital</option></select>
    </div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" onclick="closeModal('pModal')">Cancel</button>
    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save</button></div>
  </form>
</div></div>
<?php if($edit): ?><script>document.addEventListener('DOMContentLoaded',()=>openModal('pModal'));</script><?php endif; ?>
<?php $conn->close(); require_once '../includes/footer.php'; ?>
