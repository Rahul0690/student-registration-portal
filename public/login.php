<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
if (current_user()) redirect(current_user()['role'] === 'admin' ? 'admin.php' : 'dashboard.php');
$error = ''; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') $error = 'Enter your email and password.';
    else {
        try {
            $stmt = db()->prepare('SELECT id,full_name,email,password_hash,role FROM users WHERE email = ? LIMIT 1');
            $stmt->execute([$email]); $user = $stmt->fetch();
            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = ['id'=>(int)$user['id'],'full_name'=>$user['full_name'],'email'=>$user['email'],'role'=>$user['role']];
                redirect($user['role'] === 'admin' ? 'admin.php' : 'dashboard.php');
            }
            $error = 'Invalid email or password.';
        } catch (Throwable $ex) {
            error_log($ex->getMessage()); $error = 'Sign-in is temporarily unavailable.';
        }
    }
}
page_start('Sign in');
?>
<div class="auth-wrap"><section class="auth-card">
  <span class="eyebrow">WELCOME BACK</span><h1>Sign in</h1><p class="muted">Access your student application dashboard.</p>
  <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="form-stack">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <label>Email address<input type="email" name="email" value="<?= e($email) ?>" autocomplete="email" required></label>
    <label>Password<input type="password" name="password" autocomplete="current-password" required></label>
    <button class="button primary full" type="submit">Sign in securely</button>
  </form><p class="auth-foot">New here? <a href="register.php">Create an account</a></p>
</section></div>
<?php page_end(); ?>
