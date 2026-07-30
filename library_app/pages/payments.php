<?php
require_once '../includes/header.php';
$conn=getConnection(); $msg='';
if(isset($_GET['delete'])){ $conn->query("DELETE FROM fine_payment WHERE fine_payment_id=".(int)$_GET['delete']); $msg='Deleted.'; }
if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=(int)($_POST['fine_payment_id']??0);
    $mem=(int)$_POST['member_id'];
    $dt=$conn->real_escape_string($_POST['payment_date']);
    $amt=(float)$_POST['payment_amount'];
    if($id>0){ $conn->query("UPDATE fine_payment SET member_id=$mem,payment_date='$dt',payment_amount=$amt WHERE fine_payment_id=$id"); $msg='Updated.'; }
    else { $conn->query("INSERT INTO fine_payment(member_id,payment_date,payment_amount)VALUES($mem,'$dt',$amt)"); $msg='Payment recorded.'; }
}
$members=$conn->query("SELECT member_id,CONCAT(first_name,' ',last_name) AS name FROM member ORDER BY first_name");
$rows=$conn->query("SELECT fp.*,CONCAT(m.first_name,' ',m.last_name) AS mname FROM fine_payment fp JOIN member m ON fp.member_id=m.member_id ORDER BY fp.fine_payment_id DESC");
$total=$conn->query("SELECT SUM(payment_amount) as t FROM fine_payment")->fetch_assoc()['t'];
$edit=null; if(isset($_GET['edit'])){ $r=$conn->query("SELECT * FROM fine_payment WHERE fine_payment_id=".(int)$_GET['edit']); $edit=$r->fetch_assoc(); }
?>
<?php if($msg): ?><div class="alert alert-success"><i class="fa fa-check-circle"></i> <?=$msg?></div><?php endif; ?>
<div class="stat-grid" style="margin-bottom:20px">
  <div class="stat-card green"><div class="stat-icon"><i class="fa fa-credit-card"></i></div>
    <div><div class="stat-value">PKR <?=number_format($total,0)?></div><div class="stat-label">Total Collected</div></div></div>
</div>
<div class="card">
  <div class="card-header"><div class="card-title">Fine Payments</div>
    <div style="display:flex;gap:10px"><div class="search-bar"><i class="fa fa-search"></i><input id="tableSearch" placeholder="Search…"/></div>
    <button class="btn btn-primary" onclick="openModal('pyModal')"><i class="fa fa-plus"></i> Record Payment</button></div>
  </div>
  <div class="table-wrap"><table><thead><tr><th>#</th><th>Member</th><th>Payment Date</th><th>Amount (PKR)</th><th>Actions</th></tr></thead><tbody>
  <?php while($r=$rows->fetch_assoc()): ?>
    <tr><td><?=$r['fine_payment_id']?></td><td><?=htmlspecialchars($r['mname'])?></td><td><?=$r['payment_date']?></td>
      <td style="color:var(--success);font-weight:600"><?=number_format($r['payment_amount'],2)?></td>
      <td><a href="?edit=<?=$r['fine_payment_id']?>" class="btn btn-info btn-sm"><i class="fa fa-pen"></i></a>
          <a href="?delete=<?=$r['fine_payment_id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete?')"><i class="fa fa-trash"></i></a></td>
    </tr>
  <?php endwhile; ?>
  </tbody></table></div>
</div>
<div class="modal-overlay" id="pyModal"><div class="modal">
  <div class="modal-header"><div class="modal-title"><?=$edit?'Edit':'Record'?> Payment</div>
    <button class="modal-close" onclick="closeModal('pyModal')"><i class="fa fa-times"></i></button></div>
  <form method="POST"><div class="form-grid">
    <?php if($edit): ?><input type="hidden" name="fine_payment_id" value="<?=$edit['fine_payment_id']?>"><?php endif; ?>
    <div class="form-group"><label>Member</label><select name="member_id" class="form-control"><?php $members->data_seek(0); while($m=$members->fetch_assoc()): ?><option value="<?=$m['member_id']?>" <?=($edit['member_id']??'')==$m['member_id']?'selected':''?>><?=htmlspecialchars($m['name'])?></option><?php endwhile; ?></select></div>
    <div class="form-group"><label>Payment Date</label><input type="date" name="payment_date" class="form-control" value="<?=$edit['payment_date']??date('Y-m-d')?>"/></div>
    <div class="form-group"><label>Amount (PKR)</label><input type="number" step="0.01" name="payment_amount" class="form-control" value="<?=$edit['payment_amount']??0?>"/></div>
  </div>
  <div class="modal-footer"><button type="button" class="btn btn-ghost" onclick="closeModal('pyModal')">Cancel</button>
    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save</button></div>
  </form>
</div></div>
<?php if($edit): ?><script>document.addEventListener('DOMContentLoaded',()=>openModal('pyModal'));</script><?php endif; ?>
<?php $conn->close(); require_once '../includes/footer.php'; ?>
