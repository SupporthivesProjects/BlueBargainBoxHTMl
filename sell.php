<?php include 'includes/header.php'; ?>

<main class="page">
<section class="sell-hero">
  <div class="bg" style="background-image:url(assets/img/hero-sell.png)"></div>
  <div class="ov"></div>
  <div class="inner">
    <p class="mono" data-r>Sell a gift card</p>
    <h1 class="h1" data-r>Turn a spare gift card into cash</h1>
    <p class="lead" data-r>Tell us the brand and what&rsquo;s left on it. We reply by email with our offer. The card is yours until you say yes.</p>
    <div class="row" data-r>
      <a class="btn white" href="#sell-form">Get my cash offer</a>
      <a class="btn gd" href="#how-selling-works">How it works</a>
    </div>
  </div>
</section>

<section class="sell-steps" id="how-selling-works">
  <div class="top">
    <h2 class="h2" data-r>Drawer to bank in four steps</h2>
    <p class="lead" data-r>No fees to ask, and you decide whether to take our offer.</p>
  </div>
  <div class="row">
    <div class="stepcard" data-r><p class="mono">01</p><b>Submit your card</b><p>Pick the brand and the currency, then tell us what&rsquo;s left on it.</p></div>
    <div class="stepcard" data-r><p class="mono">02</p><b>Get a cash offer</b><p>We reply by email with our offer for your card, and what we based it on.</p></div>
    <div class="stepcard" data-r><p class="mono">03</p><b>Say yes by email</b><p>Say yes and send the card details. We check the balance.</p></div>
    <div class="stepcard" data-r><p class="mono">04</p><b>Get paid</b><p>Once it checks out, we pay you.</p></div>
  </div>
  <p class="foot" data-r>More questions? They&rsquo;re answered on the <a href="faq.html" style="text-decoration:underline;text-underline-offset:3px">FAQ page</a>.</p>
</section>

<section class="sell-form" id="sell-form">
  <form class="form" id="sl-form" novalidate>
    <div data-r>
      <h2>Tell us about your card</h2>
      <p class="sub" style="margin-top:12px">We&rsquo;ll email you our cash offer. Nothing is sold until you say yes.</p>
    </div>
    <div class="frow" data-r>
      <div class="field"><div class="box"><div class="copy"><label for="sl-name">Your name</label><input id="sl-name" type="text" placeholder="John Smith" autocomplete="name"></div></div><p class="msg">Check this and try again.</p></div>
      <div class="field"><div class="box"><div class="copy"><label for="sl-email">Your email</label><input id="sl-email" type="email" placeholder="john@example.com" autocomplete="email"></div></div><p class="msg">Check this and try again.</p></div>
    </div>
    <div class="frow" data-r>
      <div class="field select">
        <div class="box">
          <div class="copy"><label for="sl-brand">Brand</label><span data-value class="val"></span></div>
          <img class="chev" src="assets/img/chevron-field.svg" alt="" width="16" height="16">
          <select id="sl-brand"></select>
        </div>
      </div>
      <div class="field select">
        <div class="box">
          <div class="copy"><label for="sl-cur">Card currency</label><span data-value class="val"></span></div>
          <img class="chev" src="assets/img/chevron-field.svg" alt="" width="16" height="16">
          <select id="sl-cur">
            <option value="GBP" selected>GBP &pound;</option>
            <option value="USD">USD $</option>
            <option value="EUR">EUR &euro;</option>
            <option value="AUD">AUD $</option>
          </select>
        </div>
      </div>
    </div>
    <div class="frow" data-r>
      <div class="field"><div class="box"><div class="copy"><label for="sl-balance">Card balance</label><input id="sl-balance" type="text" inputmode="decimal" placeholder="&pound;50.00"></div></div><p class="msg">Check this and try again.</p></div>
      <div class="field"><div class="box"><div class="copy"><label for="sl-ask">Asking price</label><input id="sl-ask" type="text" inputmode="decimal" placeholder="&pound;40.00"></div></div><p class="msg">Check this and try again.</p></div>
    </div>
    <div class="field ta" data-r><div class="box"><div class="copy" style="align-self:stretch"><label for="sl-notes">Anything we should know</label><textarea id="sl-notes" rows="3" placeholder="A birthday present I never used. No expiry date on the card."></textarea></div></div></div>
    <div class="recap" id="sl-recap" data-r role="checkbox" aria-checked="false" tabindex="0">
      <span class="bx"><svg viewBox="0 0 13 13" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 7l3 3L11 3"/></svg></span>
      <p>I&rsquo;m not a robot</p>
      <span class="badge"><img src="assets/img/icon-recaptcha.svg" alt="" width="28" height="28"><span>reCAPTCHA</span></span>
    </div>
    <div class="agree" data-r>
      <label class="check"><input type="checkbox" id="sl-terms"><span class="bx"><svg viewBox="0 0 12 12" fill="none" stroke="#fff" stroke-width="2"><path d="M2 6.2l2.6 2.6L10 3.4"/></svg></span><span>I agree to the <a href="terms.html" style="text-decoration:underline;text-underline-offset:3px">Terms</a> and the <a href="privacy.html" style="text-decoration:underline;text-underline-offset:3px">Privacy policy</a></span></label>
      <button class="btn black" type="submit">Get my cash offer</button>
    </div>
  </form>

  <aside class="panel">
    <div class="stage" data-r><div class="gc logo" id="sl-card"></div></div>
    <p class="mono">Your card</p>
    <div class="line"><span>Brand</span><b id="sum-brand" style="font-weight:400"></b></div>
    <div class="line"><span>Currency</span><b id="sum-cur" style="font-weight:400"></b></div>
    <div class="line"><span>Card balance</span><b id="sum-balance" style="font-weight:400"></b></div>
    <div class="rule"></div>
    <div class="line ask"><span>Asking price</span><b id="sum-ask"></b></div>
    <p class="note">We read every request and reply with an offer by email.</p>
  </aside>
</section>
</main>

<div class="pop-ov" id="sl-done">
  <div class="pop">
    <div class="stage"><div class="gc logo" id="sl-pop-card"></div></div>
    <p class="lbl">Request received</p>
    <h3>Thanks! We&rsquo;ll review your gift card</h3>
    <p id="sl-pop-body">We&rsquo;ve received your request to sell your Amazon &pound;50.00 gift card. Our team will review the details and email you with an offer, or let you know if we&rsquo;re unable to buy it.</p>
    <div class="acts">
      <a class="btn black" href="index.html">Back to home</a>
      <button class="btn gl" type="button" data-again>Sell another card</button>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>
