<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
if (current_user()) redirect('dashboard.php');
$errors = []; $name = ''; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string)($_POST['full_name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');
    if (mb_strlen($name) < 2 || mb_strlen($name) > 120) $errors[] = 'Name must be between 2 and 120 characters.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) $errors[] = 'Enter a valid email address.';
    if (strlen($password) < 12 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) $errors[] = 'Password must be at least 12 characters and include letters and numbers.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';
    if (!$errors) {
        try {
            $stmt = db()->prepare('INSERT INTO users (full_name,email,password_hash) VALUES (?,?,?)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            flash('success', 'Account created. You can now sign in.');
            redirect('login.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') $errors[] = 'An account with this email already exists.';
            else { error_log($ex->getMessage()); $errors[] = 'Unable to create your account right now. Please try again.'; }
        }
    }
}
page_start('Create account');
?>
<div class="auth-wrap"><section class="auth-card">
  <span class="eyebrow">STUDENT ACCESS</span><h1>Create your account</h1><p class="muted">Use an email address you can access.</p>
  <?php foreach ($errors as $err): ?><div class="alert error"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" class="form-stack">
    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
    <label>Full name<input name="full_name" value="<?= e($name) ?>" maxlength="120" autocomplete="name" required></label>
    <label>Email address<input type="email" name="email" value="<?= e($email) ?>" maxlength="190" autocomplete="email" required></label>
    <label>Password<input type="password" name="password" minlength="12" autocomplete="new-password" required><small>At least 12 characters, including letters and numbers.</small></label>
    <label>Confirm password<input type="password" name="confirm_password" minlength="12" autocomplete="new-password" required></label>
    <button class="button primary full" type="submit">Create account</button>
  </form><p class="auth-foot">Already registered? <a href="login.php">Sign in</a></p>
</section></div>
<?php page_end(); ?>
