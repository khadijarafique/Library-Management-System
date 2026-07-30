<?php
require_once '../includes/header.php';
$conn = getConnection();
$msg = ''; $err = '';

// ── DELETE ──────────────────────────────────────────
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM book WHERE book_id=$id");
    $msg = 'Book deleted successfully.';
}

// ── CREATE / UPDATE ──────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id    = (int)($_POST['book_id'] ?? 0);
    $isbn  = $conn->real_escape_string($_POST['ISBN_Code']);
    $title = $conn->real_escape_string($_POST['book_title']);
    $cat   = (int)$_POST['category_id'];
    $pub   = (int)$_POST['publisher_id'];
    $year  = (int)$_POST['publication_year'];
    $ed    = $conn->real_escape_string($_POST['book_edition']);
    $total = (int)$_POST['copies_total'];
    $avail = (int)$_POST['copies_available'];
    $loc   = (int)$_POST['location_id'];

    if ($id > 0) {
        $conn->query("UPDATE book SET ISBN_Code='$isbn',book_title='$title',category_id=$cat,publisher_id=$pub,
            publication_year=$year,book_edition='$ed',copies_total=$total,copies_available=$avail,location_id=$loc
            WHERE book_id=$id");
        $msg = 'Book updated.';
    } else {
        $conn->query("INSERT INTO book (ISBN_Code,book_title,category_id,publisher_id,publication_year,book_edition,copies_total,copies_available,location_id)
            VALUES ('$isbn','$title',$cat,$pub,$year,'$ed',$total,$avail,$loc)");
        $msg = 'Book added.';
    }
}

// ── Dropdowns ───────────────────────────────────────
$cats  = $conn->query("SELECT * FROM category ORDER BY category_name");
$pubs  = $conn->query("SELECT * FROM publisher ORDER BY publisher_name");
$locs  = $conn->query("SELECT * FROM location ORDER BY shelf_name");

// ── List ─────────────────────────────────────────────
$books = $conn->query("
  SELECT b.*, c.category_name, p.publisher_name, l.shelf_name,
         GROUP_CONCAT(CONCAT(a.first_name,' ',a.last_name) SEPARATOR ', ') AS authors
  FROM book b
  LEFT JOIN category c ON b.category_id=c.category_id
  LEFT JOIN publisher p ON b.publisher_id=p.publisher_id
  LEFT JOIN location l ON b.location_id=l.location_id
  LEFT JOIN book_author ba ON b.book_id=ba.book_id
  LEFT JOIN author a ON ba.author_id=a.author_id
  GROUP BY b.book_id ORDER BY b.book_id DESC
");

// Prefill for edit
$edit = null;
if (isset($_GET['edit'])) {
    $eid  = (int)$_GET['edit'];
    $res  = $conn->query("SELECT * FROM book WHERE book_id=$eid");
    $edit = $res->fetch_assoc();
}
?>

<?php if($msg): ?><div class="alert alert-success"><i class="fa fa-check-circle"></i><?= $msg ?></div><?php endif; ?>

<div class="card">
  <div class="card-header">
    <div class="card-title">Books</div>
    <div style="display:flex;gap:10px;align-items:center;">
      <div class="search-bar"><i class="fa fa-search"></i><input id="tableSearch" placeholder="Search books…"/></div>
      <button class="btn btn-primary" onclick="openModal('bookModal')"><i class="fa fa-plus"></i> Add Book</button>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr>
        <th>#</th><th>Title</th><th>Authors</th><th>Category</th>
        <th>Publisher</th><th>Year</th><th>Edition</th>
        <th>Available</th><th>Location</th><th>Actions</th>
      </tr></thead>
      <tbody>
      <?php while($b = $books->fetch_assoc()): ?>
        <tr>
          <td><?= $b['book_id'] ?></td>
          <td>
            <div style="font-weight:500"><?= htmlspecialchars($b['book_title']) ?></div>
            <div style="font-size:11px;color:var(--text2)"><?= htmlspecialchars($b['ISBN_Code']) ?></div>
          </td>
          <td style="color:var(--text2)"><?= htmlspecialchars($b['authors'] ?? '—') ?></td>
          <td><?= htmlspecialchars($b['category_name'] ?? '—') ?></td>
          <td><?= htmlspecialchars($b['publisher_name'] ?? '—') ?></td>
          <td><?= $b['publication_year'] ?></td>
          <td><?= htmlspecialchars($b['book_edition']) ?></td>
          <td>
            <?php $pct = $b['copies_total']>0 ? $b['copies_available']/$b['copies_total'] : 0; ?>
            <?php $cls = $pct==0 ? 'badge-danger' : ($pct<0.5 ? 'badge-warning' : 'badge-success'); ?>
            <span class="badge <?= $cls ?>"><?= $b['copies_available'] ?> / <?= $b['copies_total'] ?></span>
          </td>
          <td><?= htmlspecialchars($b['shelf_name'] ?? '—') ?></td>
          <td>
            <a href="?edit=<?= $b['book_id'] ?>" class="btn btn-info btn-sm" onclick="openModal('bookModal')"><i class="fa fa-pen"></i></a>
            <a href="?delete=<?= $b['book_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this book?')"><i class="fa fa-trash"></i></a>
          </td>
        </tr>
      <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal -->
<div class="modal-overlay" id="bookModal">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title"><?= $edit ? 'Edit Book' : 'Add New Book' ?></div>
      <button class="modal-close" onclick="closeModal('bookModal')"><i class="fa fa-times"></i></button>
    </div>
    <form method="POST">
      <?php if($edit): ?><input type="hidden" name="book_id" value="<?= $edit['book_id'] ?>"><?php endif; ?>
      <div class="form-grid">
        <div class="form-group">
          <label>ISBN Code</label>
          <input type="text" name="ISBN_Code" class="form-control" value="<?= htmlspecialchars($edit['ISBN_Code'] ?? '') ?>" required/>
        </div>
        <div class="form-group" style="grid-column:1/-1">
          <label>Book Title</label>
          <input type="text" name="book_title" class="form-control" value="<?= htmlspecialchars($edit['book_title'] ?? '') ?>" required/>
        </div>
        <div class="form-group">
          <label>Category</label>
          <select name="category_id" class="form-control">
            <?php $cats->data_seek(0); while($c=$cats->fetch_assoc()): ?>
              <option value="<?=$c['category_id']?>" <?= ($edit['category_id']??'')==$c['category_id']?'selected':'' ?>><?= htmlspecialchars($c['category_name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Publisher</label>
          <select name="publisher_id" class="form-control">
            <?php $pubs->data_seek(0); while($p=$pubs->fetch_assoc()): ?>
              <option value="<?=$p['publisher_id']?>" <?= ($edit['publisher_id']??'')==$p['publisher_id']?'selected':'' ?>><?= htmlspecialchars($p['publisher_name']) ?></option>
            <?php endwhile; ?>
          </select>
        </div>
        <div class="form-group">
          <label>Publication Year</label>
          <input type="number" name="publication_year" class="form-control" value="<?= $edit['publication_year'] ?? date('Y') ?>"/>
        </div>
        <div class="form-group">
          <label>Edition</label>
          <input type="text" name="book_edition" class="form-control" value="<?= htmlspecialchars($edit['book_edition'] ?? '') ?>"/>
        </div>
        <div class="form-group">
          <label>Total Copies</label>
          <input type="number" name="copies_total" class="form-control" value="<?= $edit['copies_total'] ?? 1 ?>" min="1"/>
        </div>
        <div class="form-group">
          <label>Available Copies</label>
          <input type="number" name="copies_available" class="form-control" value="<?= $edit['copies_available'] ?? 1 ?>" min="0"/>
        </div>
        <div class="form-group">
          <label>Location</label>
          <select name="location_id" class="form-control">
            <?php $locs->data_seek(0); while($l=$locs->fetch_assoc()): ?>
              <option value="<?=$l['location_id']?>" <?= ($edit['location_id']??'')==$l['location_id']?'selected':'' ?>><?= htmlspecialchars($l['shelf_name']) ?> (Floor <?= $l['floor_no'] ?>)</option>
            <?php endwhile; ?>
          </select>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="closeModal('bookModal')">Cancel</button>
        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> <?= $edit?'Update':'Save' ?></button>
      </div>
    </form>
  </div>
</div>

<?php if($edit): ?><script>document.addEventListener('DOMContentLoaded',()=>openModal('bookModal'));</script><?php endif; ?>
<?php $conn->close(); require_once '../includes/footer.php'; ?>
