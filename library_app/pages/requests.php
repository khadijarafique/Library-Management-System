<?php
require_once '../includes/header.php';
$conn=getConnection(); $msg='';
if(isset($_GET['delete'])){ $conn->query("DELETE FROM book_request WHERE request_id=".(int)$_GET['delete']); $msg='Request deleted.'; }
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['request_id']??0);
    $bk=(int)$_POST['book_id']; $mem=(int)$_POST['member_id'];
    $dt=$conn->real_escape_string($_POST['request_date']);
    $sid=(int)$_POST['available_status_id'];
    if($id>0){ $conn->query("UPDATE book_request SET book_id=$bk,member_id=$mem,request_date='$dt',available_status_id=$sid WHERE request_id=$id"); $msg='Updated.'; }
    else { $conn->query("INSERT INTO book_request(book_id,member_id,request_date,available_status_id)VALUES($bk,$mem,'$dt',$sid)"); $msg='Request added.'; }
}
$books=$conn->query("SELECT book_id,book_title FROM book ORDER BY book_title");
$members=$conn->query("SELECT member_id,CONCAT(first_name,' ',last_name) AS name FROM member ORDER BY first_name");
$statuses=$conn->query("SELECT * FROM book_request_status");
$rows=$conn->query("
  SELECT br.*,b.book_title,CONCAT(m.first_name,' ',m.last_name) AS mname,brs.available_status
  FROM book_request br
  JOIN book b ON br.book_id=b.book_id
  JOIN member m ON br.member_id=m.member_id
  LEFT JOIN book_request_status brs ON br.available_status_id=brs.available_status_id
  ORDER BY br.request_id DESC
");
$edit=null; if(isset($_GET['edit'])){ $r=$conn->query("SELECT * FROM book_request WHERE request_id=".(int)$_GET['edit']); $edit=$r->fetch_assoc(); }
?>
<?php if($msg): ?><div class="alert alert-success"><i class="fa fa-check-circle"></i> <?=$msg?></div><?php endif; ?>
<div class="card">
  <div class="card-header"><div class="card-title">Book Requests</div>
    <div style="display:flex;gap:10px"><div class="search-bar"><i class="fa fa-search"></i><input id="tableSearch" placeholder="Search…"/></div>
    <button class="btn btn-primary" onclick="openModal('rqModal')"><i class="fa fa-plus"></i> Add Request</button></div>
  </div>
  <div class="table-wrap"><table><thead><tr><th>#</th><th>Book</th><th>Member</th><th>Request Date</th><th>Status</th><th>Actions</th></tr></thead><tbody>
  <?php while($r=$rows->fetch_assoc()): ?>
    <tr><td><?=$r['request_id']?></td><td><?=htmlspecialchars($r['book_title'])?></td><td><?=htmlspecialchars($r['mname'])?></td>
      <td><?=$r['request_date']?></td>
      <td><?php $s=strtolower($r['available_status']??''); $cls=$s==='approved'?'badge-success':($s==='rejected'?'badge-danger':'badge-warning'); ?>
        <span class="badge <?=$cls?>"><?=htmlspecialchars($r['available_status']??'Pending')?></span></td>
      <td><a href="?edit=<?=$r['request_id']?>" class="btn btn-info btn-sm"><i class="fa fa-pen"></i></a>
          <a href="?delete=<?=$r['request_id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="fa fa-trash"></i></a></td>
    </tr>
  <?php endwhile; ?>
  </tbody></table></div>
</div>
<div class="modal-overlay" id="rqModal"><div class="modal">
  <div class="modal-header"><div class="modal-title"><?=$edit?'Edit':'Add'?> Request</div>
    <button class="modal-close" onclick="closeModal('rqModal')"><i class="fa fa-times"></i></button></div>
  <form method="POST"><div class="form-grid">
    <?php if($edit): ?><input type="hidden" name="request_id" value="<?=$edit['request_id']?>"><?php endif; ?>
    <div class="form-group"><label>Book</label><select name="book_id" class="form-control"><?php $books->data_seek(0); while($b=$books->fetch_assoc()): ?><option value="<?=$b['book_id']?>" <?=($edit['book_id']??'')==$b['book_id']?'selected':''?>><?=htmlspecialchars($b['book_title'])?></option><?php endwhile; ?></select></div>
    <div class="form-group"><label>Member</label><select name="member_id" class="form-control"><?php $members->data_seek(0); while($m=$members->fetch_assoc()): ?><option value="<?=$m['member_id']?>" <?=($edit['member_id']??'')==$m['member_id']?'selected':''?>><?=htmlspecialchars($m['name'])?></option><?php endwhile; ?></select></div>
    <div class="form-group"><label>Request Date</label><input type="date" name="request_date" class="form-control" value="<?=$edit['request_date']??date('Y-m-d')?>"/></div>
    <div class="form-group"><label>Status</label><select name="available_status_id" class="form-control"><?php $statuses->data_seek(0); while($s=$statuses->fetch_assoc()): ?><option value="<?=$s['available_status_id']?>" <?=($edit['available_status_id']??'')==$s['available_status_id']?'selected':''?>><?=htmlspecialchars($s['available_status'])?></option><?php endwhile; ?></select></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" onclick="closeModal('rqModal')">Cancel</button>
    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save</button></div>
  </form>
</div></div>
<?php if($edit): ?><script>document.addEventListener('DOMContentLoaded',()=>openModal('rqModal'));</script><?php endif; ?>
<?php $conn->close(); require_once '../includes/footer.php'; ?>
