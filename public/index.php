<?php
require_once __DIR__ . '/../app/bootstrap.php';
require_once __DIR__ . '/../app/layout.php';
page_start('Welcome');
?>
<section class="hero">
  <div class="hero-copy">
    <span class="eyebrow">ACADEMIC APPLICATIONS, SIMPLIFIED</span>
    <h1>Your next step<br><span>starts here.</span></h1>
    <p>Create your student account, submit an application, and follow its progress from one simple portal.</p>
    <div class="hero-actions"><a class="button primary" href="register.php">Get started</a><a class="button secondary" href="login.php">Sign in</a></div>
    <div class="trust-row"><span>✓ Guided application</span><span>✓ Status updates</span><span>✓ Student dashboard</span></div>
  </div>
  <div class="hero-card">
    <div class="mini-top"><span class="dot"></span><span class="dot"></span><span class="dot"></span><span class="mini-label">APPLICATION OVERVIEW</span></div>
    <div class="progress-title"><span>Application progress</span><strong>Trackable</strong></div>
    <div class="progress"><span></span></div>
    <div class="step done"><span>✓</span><div><b>Account created</b><small>Your profile is ready</small></div></div>
    <div class="step active"><span>2</span><div><b>Application submitted</b><small>Details sent for review</small></div></div>
    <div class="step"><span>3</span><div><b>Review and decision</b><small>Check back for updates</small></div></div>
    <p class="demo-note">Illustrative preview — actual status depends on the application record.</p>
  </div>
</section>
<section class="feature-grid">
  <article class="feature"><div class="feature-icon">01</div><h3>One student profile</h3><p>Keep your contact details and application information together.</p></article>
  <article class="feature"><div class="feature-icon">02</div><h3>Clear status</h3><p>See whether your application is submitted, under review, or needs action.</p></article>
  <article class="feature"><div class="feature-icon">03</div><h3>Staff review</h3><p>Administrators can review applications and record decisions.</p></article>
</section>
<?php page_end(); ?>
