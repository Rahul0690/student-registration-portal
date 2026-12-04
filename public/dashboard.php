<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
$user = require_login();
if ($user['role'] === 'admin') redirect('admin.php');
$stmt = db()->prepare('SELECT * FROM applications WHERE user_id=? ORDER BY created_at DESC');
$stmt->execute([$user['id']]); $apps = $stmt->fetchAll();
page_start('Student dashboard');
?>
<div class="page-heading"><div><span class="eyebrow">STUDENT WORKSPACE</span><h1>Hello, <?= e($user['full_name']) ?></h1><p class="muted">Manage your registration and track application progress.</p></div><a class="button primary" href="application.php">＋ New application</a></div>
<?php if (!$apps): ?><section class="empty-state"><div class="empty-icon">✦</div><h2>Start your application</h2><p>You haven't created an application yet. Begin when you're ready.</p><a class="button primary" href="application.php">Create application</a></section>
<?php else: ?><div class="table-wrap"><table><thead><tr><th>Application No.</th><th>Programme</th><th>Submitted</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($apps as $app): ?><tr><td><strong><?= e($app['application_no']) ?></strong></td><td><?= e($app['programme']) ?></td><td><?= e($app['submitted_at'] ? date('d M Y', strtotime($app['submitted_at'])) : 'Not submitted') ?></td><td><span class="status status-<?= e(strtolower(str_replace(' ','-',$app['status']))) ?>"><?= e($app['status']) ?></span></td><td><a href="application.php?id=<?= (int)$app['id'] ?>">View details →</a></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?>
<?php page_end(); ?>
