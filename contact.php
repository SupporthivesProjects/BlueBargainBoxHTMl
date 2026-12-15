<?php include 'includes/header.php'; ?>
<main class="page">
  <section class="contact-hero">
    <div class="row">
      <div class="photo in" data-r="" style="transition-delay: 0s;">
        <img src="assets/img/contact-hero.png" alt="A woman in headphones writing a message on her laptop" width="2000" height="1333" data-ld="1" class="ldimg on">
      </div>
      <form class="form" id="ct-form" novalidate="">
        <p class="mono kicker in" data-r="" style="transition-delay: 0s;">Contact us</p>
        <h1 class="h1 in" data-r="" style="transition-delay: 0.08s;">Drop us a line</h1>
        <p class="lead in" data-r="" style="transition-delay: 0.16s;">Whatever it’s about, write it below. A real person reads it and replies by email, in plain English.</p>
        <div class="frow in" data-r="" style="transition-delay: 0.24s;">
          <div class="field">
            <div class="box">
              <div class="copy">
                <label for="ct-name">Your name</label>
                <input id="ct-name" type="text" placeholder="John Smith" autocomplete="name">
              </div>
            </div>
            <p class="msg">Check this and try again.</p>
          </div>
          <div class="field">
            <div class="box">
              <div class="copy">
                <label for="ct-email">Your email</label>
                <input id="ct-email" type="email" placeholder="john@example.com" autocomplete="email">
              </div>
            </div>
            <p class="msg">Check this and try again.</p>
          </div>
        </div>
        <div class="frow in" data-r="" style="transition-delay: 0.32s;">
          <div class="field select">
            <div class="box" tabindex="0" role="combobox" aria-haspopup="listbox" style="position: relative;">
              <div class="copy">
                <label for="ct-topic">What’s it about</label>
                <span data-value="" class="val">An order I’ve placed</span>
              </div>
              <img class="chev" src="assets/img/chevron-field.svg" alt="" width="16" height="16">
              <select id="ct-topic" tabindex="-1" style="position: absolute; opacity: 0; pointer-events: none;">
                <option selected="">An order I’ve placed</option>
                <option>Selling a gift card</option>
                <option>My account</option>
                <option>Something else</option>
              </select>
              <div class="lb" role="listbox">
                <div role="option" data-i="0" aria-selected="true" class="hl">An order I’ve placed</div>
                <div role="option" data-i="1" aria-selected="false">Selling a gift card</div>
                <div role="option" data-i="2" aria-selected="false">My account</div>
                <div role="option" data-i="3" aria-selected="false">Something else</div>
              </div>
            </div>
          </div>
          <div class="field">
            <div class="box">
              <div class="copy">
                <label for="ct-order">Order number (optional)</label>
                <input id="ct-order" type="text" placeholder="BB20431">
              </div>
            </div>
          </div>
        </div>
        <div class="field ta in" data-r="" style="transition-delay: 0.4s;">
          <div class="box">
            <div class="copy" style="align-self:stretch">
              <label for="ct-msg">Your message</label>
              <textarea id="ct-msg" rows="4" placeholder="The Next card I sent on Friday hasn’t arrived yet. Order BB20431. Could you check it for me?"></textarea>
            </div>
          </div>
          <p class="msg">Check this and try again.</p>
        </div>
        <div class="recap in" id="ct-recap" data-r="" role="checkbox" aria-checked="false" tabindex="0" style="transition-delay: 0.48s;">
          <span class="bx">
            <svg viewBox="0 0 13 13" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M2 7l3 3L11 3"></path>
            </svg>
          </span>
          <p>I’m not a robot</p>
          <span class="badge">
            <img src="assets/img/icon-recaptcha.svg" alt="" width="28" height="28">
            <span>reCAPTCHA</span>
          </span>
        </div>
        <div class="agree in" data-r="" style="transition-delay: 0.56s;">
          <label class="check">
            <input type="checkbox" id="ct-terms">
            <span class="bx">
              <svg viewBox="0 0 12 12" fill="none" stroke="#fff" stroke-width="2">
                <path d="M2 6.2l2.6 2.6L10 3.4"></path>
              </svg>
            </span>
            <span>I agree to the <a href="terms.html" style="text-decoration:underline;text-underline-offset:3px">Terms</a> and the <a href="privacy.html" style="text-decoration:underline;text-underline-offset:3px">Privacy policy</a>
            </span>
          </label>
          <button class="btn black" type="submit">Send message</button>
        </div>
      </form>
    </div>
  </section>
  <section class="ways">
    <h2 data-r="" style="transition-delay: 0s;">Other ways to reach us</h2>
    <div class="row">
      <div class="way" data-r="" style="transition-delay: 0s;">
        <p class="mono">Email</p>
        <b>hello@bluebargainbox.com</b>
        <p>For anything at all.</p>
      </div>
      <div class="way" data-r="" style="transition-delay: 0.08s;">
        <p class="mono">Phone</p>
        <b>+44 117 496 0123</b>
        <p>For anything quicker than email.</p>
      </div>
      <div class="way" data-r="" style="transition-delay: 0.16s;">
        <p class="mono">Selling</p>
        <a class="big" href="sell.html">Sell a gift card</a>
        <p>Tell us about the card on the sell page and we come back with an offer.</p>
      </div>
    </div>
  </section>
</main>

<?php include 'includes/footer.php'; ?>
