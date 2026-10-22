<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
$user = require_login();
if ($user['role'] === 'admin') redirect('admin.php');
$allowedProgrammes = ['MCA','MBA','BCA','BBA','Other'];
$errors = [];
$appId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$app = null;
if ($appId) {
    $stmt = db()->prepare('SELECT * FROM applications WHERE id=? AND user_id=?');
    $stmt->execute([$appId,$user['id']]); $app = $stmt->fetch();
    if (!$app) { http_response_code(404); exit('Application not found.'); }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $appId = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
    $programme = trim((string)($_POST['programme'] ?? ''));
    $year = trim((string)($_POST['academic_year'] ?? ''));
    $dob = trim((string)($_POST['date_of_birth'] ?? ''));
    $phone = trim((string)($_POST['phone'] ?? ''));
    $address = trim((string)($_POST['address'] ?? ''));
    $qualification = trim((string)($_POST['previous_qualification'] ?? ''));
    $statement = trim((string)($_POST['statement'] ?? ''));
    $submitNow = ($_POST['action'] ?? 'save') === 'submit';
    if (!in_array($programme, $allowedProgrammes, true)) $errors[] = 'Choose a valid programme.';
    if (!preg_match('/^\d{4}-\d{4}$/', $year)) $errors[] = 'Academic year must look like 2026-2027.';
    if ($dob !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob)) $errors[] = 'Enter a valid date of birth.';
    if ($phone !== '' && !preg_match('/^[0-9+(). -]{7,20}$/', $phone)) $errors[] = 'Enter a valid phone number.';
    if (mb_strlen($address)>500 || mb_strlen($qualification)>160 || mb_strlen($statement)>3000) $errors[] = 'One or more fields are too long.';
    if (!$errors) {
        try {
            $pdo = db();
            if ($appId) {
                $check = $pdo->prepare('SELECT id,status FROM applications WHERE id=? AND user_id=? FOR UPDATE');
                $pdo->beginTransaction(); $check->execute([$appId,$user['id']]); $existing=$check->fetch();
                if (!$existing) throw new RuntimeException('Application not found.');
                if (in_array($existing['status'], ['Approved','Rejected'], true)) throw new RuntimeException('A decided application cannot be edited.');
                $status = $submitNow ? 'Submitted' : ($existing['status'] === 'Draft' ? 'Draft' : $existing['status']);
                $submittedAt = $submitNow ? date('Y-m-d H:i:s') : null;
                $upd=$pdo->prepare('UPDATE applications SET programme=?,academic_year=?,date_of_birth=NULLIF(?, ""),phone=?,address=?,previous_qualification=?,statement=?,status=?,submitted_at=COALESCE(?,submitted_at) WHERE id=? AND user_id=?');
                $upd->execute([$programme,$year,$dob,$phone,$address,$qualification,$statement,$status,$submittedAt,$appId,$user['id']]);
                if ($status !== $existing['status']) {
                    $hist=$pdo->prepare('INSERT INTO application_status_history (application_id,changed_by,old_status,new_status,note) VALUES (?,?,?,?,?)');
                    $hist->execute([$appId,$user['id'],$existing['status'],$status,'Student submitted application']);
                }
                $pdo->commit();
            } else {
                $number = 'SRP-' . date('ym') . '-' . strtoupper(bin2hex(random_bytes(3)));
                $status = $submitNow ? 'Submitted' : 'Draft';
                $ins=$pdo->prepare('INSERT INTO applications (user_id,application_no,programme,academic_year,date_of_birth,phone,address,previous_qualification,statement,status,submitted_at) VALUES (?,?,?, ?,NULLIF(?, ""),?,?,?,?,?,?)');
                $ins->execute([$user['id'],$number,$programme,$year,$dob,$phone,$address,$qualification,$statement,$status,$submitNow?date('Y-m-d H:i:s'):null]);
                $appId=(int)$pdo->lastInsertId();
                $hist=$pdo->prepare('INSERT INTO application_status_history (application_id,changed_by,old_status,new_status,note) VALUES (?,?,?,?,?)');
                $hist->execute([$appId,$user['id'],null,$status,$submitNow?'Student submitted application':'Draft created']);
            }
            if ($pdo->inTransaction()) $pdo->commit();
            flash('success', $submitNow ? 'Application submitted successfully.' : 'Application draft saved.');
            redirect('dashboard.php');
        } catch (Throwable $ex) {
            if (db()->inTransaction()) db()->rollBack();
            error_log($ex->getMessage()); $errors[] = $ex instanceof RuntimeException ? $ex->getMessage() : 'Unable to save application. Please check the fields and try again.';
        }
    }
    $app = ['id'=>$appId,'programme'=>$programme,'academic_year'=>$year,'date_of_birth'=>$dob,'phone'=>$phone,'address'=>$address,'previous_qualification'=>$qualification,'statement'=>$statement,'status'=>$app['status'] ?? 'Draft'];
}
$isLocked = $app && in_array($app['status'], ['Approved','Rejected'], true);
page_start($app ? 'Edit application' : 'New application');
?>
<div class="narrow">
  <div class="page-heading"><div><span class="eyebrow">APPLICATION FORM</span><h1><?= $app ? 'Application details' : 'Start an application' ?></h1><p class="muted">Fields are validated before they are saved.</p></div></div>
  <?php foreach ($errors as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
  <?php if ($app): ?><div class="notice">Application <strong><?= e($app['application_no'] ?? '') ?></strong> · Status: <strong><?= e($app['status']) ?></strong></div><?php endif; ?>
  <?php if ($isLocked): ?><div class="alert info">This application has a final decision and can no longer be edited.</div><?php endif; ?>
  <form method="post" class="panel form-stack">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)($app['id'] ?? 0) ?>">
    <div class="form-grid">
      <label>Programme<select name="programme" required <?= $isLocked?'disabled':'' ?>><?php foreach ($allowedProgrammes as $p): ?><option value="<?= e($p) ?>" <?= ($app['programme']??'')===$p?'selected':'' ?>><?= e($p) ?></option><?php endforeach; ?></select></label>
      <label>Academic year<input name="academic_year" value="<?= e($app['academic_year']??'2026-2027') ?>" pattern="\d{4}-\d{4}" placeholder="2026-2027" required <?= $isLocked?'disabled':'' ?>></label>
      <label>Date of birth<input type="date" name="date_of_birth" value="<?= e($app['date_of_birth']??'') ?>" <?= $isLocked?'disabled':'' ?>></label>
      <label>Phone number<input name="phone" value="<?= e($app['phone']??'') ?>" maxlength="20" autocomplete="tel" <?= $isLocked?'disabled':'' ?>></label>
    </div>
    <label>Address<textarea name="address" rows="2" maxlength="500" <?= $isLocked?'disabled':'' ?>><?= e($app['address']??'') ?></textarea></label>
    <label>Previous qualification<input name="previous_qualification" value="<?= e($app['previous_qualification']??'') ?>" maxlength="160" <?= $isLocked?'disabled':'' ?>></label>
    <label>Statement / additional information<textarea name="statement" rows="4" maxlength="3000" <?= $isLocked?'disabled':'' ?>><?= e($app['statement']??'') ?></textarea><small>Do not enter passwords or unnecessary sensitive personal data.</small></label>
    <?php if (!$isLocked): ?><div class="form-actions"><button class="button secondary" name="action" value="save">Save draft</button><button class="button primary" name="action" value="submit" onclick="return confirm('Submit this application for review?')">Submit application</button></div><?php endif; ?>
  </form>
</div>
<?php page_end(); ?>
