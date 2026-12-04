<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
$admin = require_admin();
$allowedStatuses = ['Submitted','Under Review','Action Required','Approved','Rejected'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = filter_input(INPUT_POST, 'application_id', FILTER_VALIDATE_INT) ?: 0;
    $status = (string)($_POST['status'] ?? '');
    $note = trim((string)($_POST['admin_notes'] ?? ''));
    if (!$id || !in_array($status,$allowedStatuses,true) || mb_strlen($note)>3000) {
        flash('error','Please provide a valid status and note.');
        redirect('admin.php');
    }
    try {
        $pdo=db(); $pdo->beginTransaction();
        $stmt=$pdo->prepare('SELECT id,status FROM applications WHERE id=? FOR UPDATE');
        $stmt->execute([$id]); $app=$stmt->fetch();
        if (!$app) throw new RuntimeException('Application not found.');
        $upd=$pdo->prepare('UPDATE applications SET status=?,admin_notes=? WHERE id=?');
        $upd->execute([$status,$note,$id]);
        $hist=$pdo->prepare('INSERT INTO application_status_history (application_id,changed_by,old_status,new_status,note) VALUES (?,?,?,?,?)');
        $hist->execute([$id,$admin['id'],$app['status'],$status,$note !== '' ? $note : null]);
        $pdo->commit(); flash('success','Application status updated.');
    } catch (Throwable $ex) {
        if (db()->inTransaction()) db()->rollBack();
        error_log($ex->getMessage()); flash('error','Unable to update this application.');
    }
    redirect('admin.php');
}
$filter = (string)($_GET['status'] ?? '');
$validFilters = ['Draft','Submitted','Under Review','Action Required','Approved','Rejected'];
if ($filter !== '' && !in_array($filter,$validFilters,true)) $filter='';
$sql='SELECT a.*,u.full_name,u.email FROM applications a JOIN users u ON u.id=a.user_id';
$params=[];
if ($filter!=='') { $sql.=' WHERE a.status=?'; $params[]=$filter; }
$sql.=' ORDER BY a.created_at DESC LIMIT 200';
$stmt=db()->prepare($sql); $stmt->execute($params); $apps=$stmt->fetchAll();
page_start('Administrator dashboard');
?>
<div class="page-heading"><div><span class="eyebrow">ADMINISTRATION</span><h1>Application review</h1><p class="muted">Review submissions and record the next status.</p></div><div class="metric"><strong><?= count($apps) ?></strong><span>records shown</span></div></div>
<form class="filter-bar" method="get"><label>Filter by status<select name="status"><option value="">All statuses</option><?php foreach ($validFilters as $s): ?><option <?= $filter===$s?'selected':'' ?> value="<?= e($s) ?>"><?= e($s) ?></option><?php endforeach; ?></select></label><button class="button secondary">Apply filter</button></form>
<?php if (!$apps): ?><section class="empty-state"><h2>No applications found</h2><p>New submissions will appear here.</p></section>
<?php else: ?><div class="admin-list"><?php foreach ($apps as $a): ?><article class="admin-card">
  <div class="admin-card-head"><div><span class="eyebrow"><?= e($a['application_no']) ?></span><h2><?= e($a['full_name']) ?></h2><p class="muted"><?= e($a['email']) ?> · <?= e($a['programme']) ?> · <?= e($a['academic_year']) ?></p></div><span class="status status-<?= e(strtolower(str_replace(' ','-',$a['status']))) ?>"><?= e($a['status']) ?></span></div>
  <div class="application-details"><p><b>Phone:</b> <?= e($a['phone'] ?: 'Not provided') ?></p><p><b>Qualification:</b> <?= e($a['previous_qualification'] ?: 'Not provided') ?></p><p><b>Statement:</b> <?= nl2br(e($a['statement'] ?: 'Not provided')) ?></p><p><b>Address:</b> <?= nl2br(e($a['address'] ?: 'Not provided')) ?></p></div>
  <form method="post" class="review-form"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="application_id" value="<?= (int)$a['id'] ?>"><label>Update status<select name="status" required><?php foreach ($allowedStatuses as $s): ?><option value="<?= e($s) ?>" <?= $a['status']===$s?'selected':'' ?>><?= e($s) ?></option><?php endforeach; ?></select></label><label>Staff note<textarea name="admin_notes" rows="2" maxlength="3000"><?= e($a['admin_notes']) ?></textarea></label><button class="button primary" type="submit">Save review</button></form>
</article><?php endforeach; ?></div><?php endif; ?>
<?php page_end(); ?>
