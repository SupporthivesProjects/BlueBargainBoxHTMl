<?php include 'includes/header.php'; ?>
<main class="page auth">
  <div class="visual">
    <img src="assets/img/auth-reset.jpg" alt="Hands typing on a laptop on a sofa" width="1600" height="2400">
  </div>
  <div class="panel">
    <form class="form" id="rp-form" novalidate>
      <p class="mono kicker" data-r>Reset password</p>
      <h1 data-r>Choose a new password</h1>
      <p class="sub" data-r>Pick something you haven&rsquo;t used here before, at least 8 characters, and make it one only you would guess.</p>
      <div class="field" data-r>
        <div class="box">
          <div class="copy">
            <label for="rp-pass">New password</label>
            <input id="rp-pass" type="password" autocomplete="new-password">
          </div>
          <button class="eye" type="button" aria-label="Show password">
            <img src="assets/img/icon-eye.svg" alt="" width="18" height="18">
          </button>
        </div>
        <p class="msg">At least 8 characters.</p>
      </div>
      <div class="field" data-r>
        <div class="box">
          <div class="copy">
            <label for="rp-pass2">Confirm new password</label>
            <input id="rp-pass2" type="password" autocomplete="new-password">
          </div>
          <button class="eye" type="button" aria-label="Show password">
            <img src="assets/img/icon-eye.svg" alt="" width="18" height="18">
          </button>
        </div>
        <p class="msg">These don&rsquo;t match yet.</p>
      </div>
      <button class="btn black" type="submit" data-r>Set new password</button>
      <p class="switch" data-r>
        <span>Remembered it?</span>
        <a href="login.php">Back to sign in</a>
      </p>
    </form>
  </div>
</main>
<div class="pop-ov" id="rp-done">
  <div class="pop">
    <span class="ic">
      <img src="assets/img/icon-lock.svg" alt="" width="28" height="28">
    </span>
    <p class="lbl">Password updated</p>
    <h3>New password set</h3>
    <p>You can sign in with your new password now.</p>
    <div class="acts">
      <a class="btn black" href="login.php">Sign in</a>
      <a class="btn gl" href="index.php">Back to home</a>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
