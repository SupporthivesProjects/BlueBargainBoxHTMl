<?php include 'includes/header.php'; ?>

<main class="page auth">
  <div class="visual">
    <img src="assets/img/signup-hero.png" alt="A woman on a sofa ordering a gift card on her laptop" width="1600" height="2400">
  </div>
  <div class="panel">
    <form class="form" id="su-form" novalidate>
      <p class="mono kicker" data-r>Create an account</p>
      <h1 data-r>Make it yours</h1>
      <p class="sub" data-r>Keep your orders, your sent cards and any cards you sell in one place, with every receipt there when you need it.</p>
      <div class="frow frow1" data-r>
        <div class="field">
          <div class="box">
            <div class="copy">
              <label for="su-first">First name</label>
              <input id="su-first" type="text" placeholder="John" autocomplete="given-name">
            </div>
          </div>
          <p class="msg">Check this and try again.</p>
        </div>
        <div class="field">
          <div class="box">
            <div class="copy">
              <label for="su-last">Last name</label>
              <input id="su-last" type="text" placeholder="Smith" autocomplete="family-name">
            </div>
          </div>
          <p class="msg">Check this and try again.</p>
        </div>
      </div>
      <div class="field" data-r>
        <div class="box">
          <div class="copy">
            <label for="su-email">Email</label>
            <input id="su-email" type="email" placeholder="john@example.com" autocomplete="email">
          </div>
        </div>
        <p class="msg">Check this and try again.</p>
      </div>
      <div class="frow frow1" data-r>
        <div class="field">
          <div class="box">
            <div class="copy">
              <label for="su-pass">Password</label>
              <input id="su-pass" type="password" autocomplete="new-password">
            </div>
            <button class="eye" type="button" aria-label="Show password">
              <img src="assets/img/icon-eye.svg" alt="" width="18" height="18">
            </button>
          </div>
          <p class="msg">At least 8 characters.</p>
        </div>
        <div class="field">
          <div class="box">
            <div class="copy">
              <label for="su-pass2">Confirm password</label>
              <input id="su-pass2" type="password" autocomplete="new-password">
            </div>
            <button class="eye" type="button" aria-label="Show password">
              <img src="assets/img/icon-eye.svg" alt="" width="18" height="18">
            </button>
          </div>
          <p class="msg">These don&rsquo;t match yet.</p>
        </div>
      </div>
      <div class="recap" id="su-recap" data-r role="checkbox" aria-checked="false" tabindex="0">
        <span class="bx">
          <svg viewBox="0 0 13 13" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M2 7l3 3L11 3" />
          </svg>
        </span>
        <p>I&rsquo;m not a robot</p>
        <span class="badge">
          <img src="assets/img/icon-recaptcha.svg" alt="" width="28" height="28">
          <span>reCAPTCHA</span>
        </span>
      </div>
      <label class="check" data-r>
        <input type="checkbox" id="su-terms">
        <span class="bx">
          <svg viewBox="0 0 12 12" fill="none" stroke="#fff" stroke-width="2">
            <path d="M2 6.2l2.6 2.6L10 3.4" />
          </svg>
        </span>
        <span class="agree">I agree to the <a href="terms.html" style="text-decoration:underline;text-underline-offset:3px">Terms</a> and the <a href="privacy.html" style="text-decoration:underline;text-underline-offset:3px">Privacy policy</a>
        </span>
      </label>
      <button class="btn black" type="submit" data-r>Create account</button>
      <p class="switch" data-r>
        <span>Already have an account?</span>
        <a href="login.html" id="su-signin">Sign in</a>
      </p>
    </form>
  </div>
</main>
<div class="pop-ov" id="su-done">
  <div class="pop">
    <span class="ic">
      <img src="assets/img/icon-check.svg" alt="" width="28" height="28">
    </span>
    <p class="lbl">Welcome</p>
    <h3>You&rsquo;re in, John</h3>
    <p>Your account is sorted. Every order and every card you send now lives in one place, receipts included.</p>
    <div class="acts">
      <a class="btn black" href="shop.html" id="su-primary">Shop gift cards</a>
      <a class="btn gl" href="account-details.html">Go to my account</a>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
