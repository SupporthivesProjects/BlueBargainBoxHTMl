<?php include 'includes/header.php'; ?>

<main class="page auth">
  <div class="visual">
    <img src="assets/img/auth-visual.png" alt="A woman on a sofa ordering a gift card on her laptop" width="1600" height="2400">
  </div>
  <div class="panel">
    <form class="form" id="login-form" novalidate>
      <p class="mono kicker" data-r>Sign in</p>
      <h1 data-r>Welcome back</h1>
      <p class="sub" data-r>Sign in to see your orders and every card you&rsquo;ve sent.</p>
      <div class="field" data-r>
        <div class="box">
          <div class="copy">
            <label for="li-email">Email</label>
            <input id="li-email" type="email" placeholder="john@example.com" autocomplete="email">
          </div>
        </div>
        <p class="msg">Check this and try again.</p>
      </div>
      <div class="field" data-r>
        <div class="box">
          <div class="copy">
            <label for="li-pass">Password</label>
            <input id="li-pass" type="password" autocomplete="current-password">
          </div>
          <button class="eye" type="button" aria-label="Show password">
            <img src="assets/img/icon-eye.svg" alt="" width="18" height="18">
          </button>
        </div>
        <p class="msg">That password doesn&rsquo;t match this email. Try again or reset it.</p>
      </div>
      <div class="options" data-r>
        <label class="check">
          <input type="checkbox" checked>
          <span class="bx">
            <svg viewBox="0 0 12 12" fill="none" stroke="#fff" stroke-width="2">
              <path d="M2 6.2l2.6 2.6L10 3.4" />
            </svg>
          </span>Keep me signed in </label>
        <a href="#" data-pop="forgot">Forgot password?</a>
      </div>
      <button class="btn black" type="submit" data-r>Sign in</button>
      <div class="rule" data-r></div>
      <p class="switch" data-r>
        <span>New here?</span>
        <a href="signup.php" id="li-signup">Create an account</a>
      </p>
    </form>
  </div>
</main>
<div class="pop-ov" id="forgot">
  <div class="pop">
    <span class="ic">
      <img src="assets/img/icon-key.svg" alt="" width="28" height="28">
    </span>
    <h3>Forgot your password?</h3>
    <p>Pop in your email and we&rsquo;ll send a link to choose a new one.</p>
    <div class="field">
      <div class="box">
        <div class="copy">
          <label for="fp-email">Email</label>
          <input id="fp-email" type="email" placeholder="john@example.com">
        </div>
      </div>
    </div>
    <button class="btn black wide" type="button" id="fp-send">Send reset link</button>
    <button class="plain" type="button" data-close>Back to sign in</button>
  </div>
</div>
<div class="pop-ov" id="reset-sent">
  <div class="pop">
    <span class="ic">
      <img src="assets/img/icon-mail.svg" alt="" width="28" height="28">
    </span>
    <p class="lbl">Check your email</p>
    <h3>Reset link on its way</h3>
    <p>A link is on its way to john@example.com. Open it, choose a new password, and you&rsquo;re back in.</p>
    <div class="acts">
      <button class="btn black" type="button" data-close>Back to sign in</button>
      <button class="btn gl" type="button" data-stub="Emails are stubbed in this demo">Send it again</button>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
