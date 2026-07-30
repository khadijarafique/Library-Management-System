<?php
require_once '../includes/header.php';
$conn = getConnection(); $msg='';
if(isset($_GET['delete'])){ $conn->query("DELETE FROM author WHERE author_id=".(int)$_GET['delete']); $msg='Author deleted.'; }
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['author_id']??0);
    $fn=$conn->real_escape_string($_POST['first_name']);
    $ln=$conn->real_escape_string($_POST['last_name']);
    if($id>0){ $conn->query("UPDATE author SET first_name='$fn',last_name='$ln' WHERE author_id=$id"); $msg='Author updated.'; }
    else { $conn->query("INSERT INTO author(first_name,last_name)VALUES('$fn','$ln')"); $msg='Author added.'; }
}
$rows=$conn->query("SELECT a.*,COUNT(ba.book_id) as book_count FROM author a LEFT JOIN book_author ba ON a.author_id=ba.author_id GROUP BY a.author_id ORDER BY a.last_name");
$edit=null; if(isset($_GET['edit'])){ $r=$conn->query("SELECT * FROM author WHERE author_id=".(int)$_GET['edit']); $edit=$r->fetch_assoc(); }
?>
<?php if($msg): ?><div class="alert alert-success"><i class="fa fa-check-circle"></i> <?=$msg?></div><?php endif; ?>
<div class="card">
  <div class="card-header">
    <div class="card-title">Authors</div>
    <div style="display:flex;gap:10px">
      <div class="search-bar"><i class="fa fa-search"></i><input id="tableSearch" placeholder="Search…"/></div>
      <button class="btn btn-primary" onclick="openModal('aModal')"><i class="fa fa-plus"></i> Add Author</button>
    </div>
  </div>
  <div class="table-wrap"><table>
    <thead><tr><th>#</th><th>First Name</th><th>Last Name</th><th>Books</th><th>Actions</th></tr></thead>
    <tbody>
    <?php while($r=$rows->fetch_assoc()): ?>
      <tr><td><?=$r['author_id']?></td><td><?=htmlspecialchars($r['first_name'])?></td><td><?=htmlspecialchars($r['last_name'])?></td>
        <td><span class="badge badge-info"><?=$r['book_count']?></span></td>
        <td><a href="?edit=<?=$r['author_id']?>" class="btn btn-info btn-sm"><i class="fa fa-pen"></i></a>
            <a href="?delete=<?=$r['author_id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="fa fa-trash"></i></a></td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table></div>
</div>
<div class="modal-overlay" id="aModal"><div class="modal">
  <div class="modal-header"><div class="modal-title"><?=$edit?'Edit':'Add'?> Author</div>
    <button class="modal-close" onclick="closeModal('aModal')"><i class="fa fa-times"></i></button></div>
  <form method="POST"><div class="form-grid">
    <?php if($edit): ?><input type="hidden" name="author_id" value="<?=$edit['author_id']?>"><?php endif; ?>
    <div class="form-group"><label>First Name</label><input type="text" name="first_name" class="form-control" value="<?=htmlspecialchars($edit['first_name']??'')?>" required/></div>
    <div class="form-group"><label>Last Name</label><input type="text" name="last_name" class="form-control" value="<?=htmlspecialchars($edit['last_name']??'')?>" required/></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" onclick="closeModal('aModal')">Cancel</button>
    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save</button></div>
  </form>
</div></div>
<?php if($edit): ?><script>document.addEventListener('DOMContentLoaded',()=>openModal('aModal'));</script><?php endif; ?>
<?php $conn->close(); require_once '../includes/footer.php'; ?>
