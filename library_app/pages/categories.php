<?php
require_once '../includes/header.php';
$conn=getConnection(); $msg='';
if(isset($_GET['delete'])){ $conn->query("DELETE FROM category WHERE category_id=".(int)$_GET['delete']); $msg='Deleted.'; }
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['category_id']??0); $n=$conn->real_escape_string($_POST['category_name']);
    if($id>0){ $conn->query("UPDATE category SET category_name='$n' WHERE category_id=$id"); $msg='Updated.'; }
    else { $conn->query("INSERT INTO category(category_name)VALUES('$n')"); $msg='Added.'; }
}
$rows=$conn->query("SELECT c.*,COUNT(b.book_id) AS books FROM category c LEFT JOIN book b ON c.category_id=b.category_id GROUP BY c.category_id ORDER BY c.category_name");
$edit=null; if(isset($_GET['edit'])){ $r=$conn->query("SELECT * FROM category WHERE category_id=".(int)$_GET['edit']); $edit=$r->fetch_assoc(); }
?>
<?php if($msg): ?><div class="alert alert-success"><i class="fa fa-check-circle"></i> <?=$msg?></div><?php endif; ?>
<div class="card">
  <div class="card-header"><div class="card-title">Categories</div>
    <div style="display:flex;gap:10px"><div class="search-bar"><i class="fa fa-search"></i><input id="tableSearch" placeholder="Search…"/></div>
    <button class="btn btn-primary" onclick="openModal('cModal')"><i class="fa fa-plus"></i> Add</button></div>
  </div>
  <div class="table-wrap"><table><thead><tr><th>#</th><th>Category Name</th><th>Books</th><th>Actions</th></tr></thead><tbody>
  <?php while($r=$rows->fetch_assoc()): ?>
    <tr><td><?=$r['category_id']?></td><td><?=htmlspecialchars($r['category_name'])?></td>
      <td><span class="badge badge-info"><?=$r['books']?></span></td>
      <td><a href="?edit=<?=$r['category_id']?>" class="btn btn-info btn-sm"><i class="fa fa-pen"></i></a>
          <a href="?delete=<?=$r['category_id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="fa fa-trash"></i></a></td>
    </tr>
  <?php endwhile; ?>
  </tbody></table></div>
</div>
<div class="modal-overlay" id="cModal"><div class="modal">
  <div class="modal-header"><div class="modal-title"><?=$edit?'Edit':'Add'?> Category</div>
    <button class="modal-close" onclick="closeModal('cModal')"><i class="fa fa-times"></i></button></div>
  <form method="POST"><div class="form-grid">
    <?php if($edit): ?><input type="hidden" name="category_id" value="<?=$edit['category_id']?>"><?php endif; ?>
    <div class="form-group" style="grid-column:1/-1"><label>Category Name</label><input type="text" name="category_name" class="form-control" value="<?=htmlspecialchars($edit['category_name']??'')?>" required/></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" onclick="closeModal('cModal')">Cancel</button>
    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save</button></div>
  </form>
</div></div>
<?php if($edit): ?><script>document.addEventListener('DOMContentLoaded',()=>openModal('cModal'));</script><?php endif; ?>
<?php $conn->close(); require_once '../includes/footer.php'; ?>
