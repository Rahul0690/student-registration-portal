<?php
function page_start(string $title): void {
    $user = current_user();
    $flash = get_flash();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> · <?= e(env_value('APP_NAME', 'Student Portal')) ?></title>
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php"><span class="brand-mark">SP</span><span>Student Portal<small>Registration & application tracking</small></span></a>
  <nav>
    <?php if ($user): ?>
      <a href="<?= $user['role'] === 'admin' ? 'admin.php' : 'dashboard.php' ?>"><?= $user['role'] === 'admin' ? 'Admin dashboard' : 'Dashboard' ?></a>
      <form method="post" action="logout.php" class="nav-form"><input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>"><button class="nav-button" type="submit">Sign out</button></form>
    <?php else: ?>
      <a href="login.php">Sign in</a><a class="nav-cta" href="register.php">Create account</a>
    <?php endif; ?>
  </nav>
</header>
<main class="container">
<?php if ($flash): ?><div class="alert <?= e($flash['kind']) ?>" role="status"><?= e($flash['message']) ?></div><?php endif; ?>
<?php
}
function page_end(): void {
?>
</main>
<footer class="footer"><span>Online Student Registration Portal</span><span>Academic prototype · Protect personal information</span><span>Created by <strong>Rahul Singh</strong></span></footer>
</body>
</html>
<?php } ?>
