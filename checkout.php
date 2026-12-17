<?php include 'includes/header.php'; ?>

<main class="page">
  <section class="hero h460">
    <div class="bg ldimg on" style="background-image:url(assets/img/hero-checkout.png)"></div>
    <div class="ov"></div>
    <div class="inner">
      <h1 data-r="" style="transition-delay: 0s;" class="in">Checkout</h1>
      <div class="steps in" data-r="" style="transition-delay: 0.08s;">
        <span class="on">
          <i>1</i>Your details </span>
        <span>
          <i>2</i>Done </span>
      </div>
    </div>
  </section>
  <section class="co">
    <form class="form" id="co-form" novalidate="">
      <h2 data-r="" style="transition-delay: 0s;" class="in">Your details</h2>
      <p class="sub in" data-r="" style="transition-delay: 0.08s;">We send your receipt here. Gifts go to the emails in your cart.</p>
      <div class="frow in" data-r="" style="transition-delay: 0.16s;">
        <div class="field">
          <div class="box">
            <div class="copy">
              <label for="co-first">First name</label>
              <input id="co-first" type="text" value="John" autocomplete="given-name">
            </div>
          </div>
        </div>
        <div class="field">
          <div class="box">
            <div class="copy">
              <label for="co-last">Last name</label>
              <input id="co-last" type="text" value="Smith" autocomplete="family-name">
            </div>
          </div>
        </div>
      </div>
      <div class="field in" data-r="" style="transition-delay: 0.24s;">
        <div class="box">
          <div class="copy">
            <label for="co-email">Email</label>
            <input id="co-email" type="email" value="john@example.com" autocomplete="email">
          </div>
        </div>
        <p class="msg">Check this and try again.</p>
      </div>
      <div class="frow in" data-r="" style="transition-delay: 0.32s;">
        <div class="field">
          <div class="box">
            <div class="copy">
              <label for="co-phone">Phone</label>
              <input id="co-phone" type="tel" value="+44 7700 900123" autocomplete="tel">
            </div>
          </div>
        </div>
        <div class="field">
          <div class="box">
            <div class="copy">
              <label for="co-dob">Date of birth</label>
              <input id="co-dob" type="text" value="12 / 05 / 1990" autocomplete="bday" inputmode="numeric">
            </div>
          </div>
          <p class="msg">Day, month and year, like 12 / 05 / 1990.</p>
        </div>
      </div>
      <p class="mono in" style="color: var(--grey); transition-delay: 0.4s;" data-r="">Billing address</p>
      <div class="frow in" data-r="" style="transition-delay: 0.48s;">
        <div class="field">
          <div class="box">
            <div class="copy">
              <label for="co-a1">Address line 1</label>
              <input id="co-a1" type="text" value="14 Birch Lane" autocomplete="address-line1">
            </div>
          </div>
        </div>
        <div class="field">
          <div class="box">
            <div class="copy">
              <label for="co-a2">Address line 2</label>
              <input id="co-a2" type="text" value="" autocomplete="address-line2">
            </div>
          </div>
        </div>
      </div>
      <div class="frow in" data-r="" style="transition-delay: 0.56s;">
        <div class="field">
          <div class="box">
            <div class="copy">
              <label for="co-city">Town or city</label>
              <input id="co-city" type="text" value="Bristol" autocomplete="address-level2">
            </div>
          </div>
        </div>
        <div class="field">
          <div class="box">
            <div class="copy">
              <label for="co-post">Postcode</label>
              <input id="co-post" type="text" value="BS1 4DJ" autocomplete="postal-code">
            </div>
          </div>
        </div>
      </div>
      <div class="field select in" data-r="" style="width: 100%; transition-delay: 0.64s;">
        <div class="box" tabindex="0" role="combobox" aria-haspopup="listbox" style="position: relative;">
          <div class="copy">
            <label for="co-country">Country</label>
            <span data-value="" class="val">United Kingdom</span>
          </div>
          <img class="chev" src="assets/img/chevron-field.svg" alt="" width="16" height="16">
          <select id="co-country" autocomplete="country-name" tabindex="-1" style="position: absolute; opacity: 0; pointer-events: none;">
            <option selected="">United Kingdom</option>
            <option>Ireland</option>
            <option>France</option>
            <option>Germany</option>
            <option>Spain</option>
            <option>Italy</option>
            <option>Netherlands</option>
            <option>United States</option>
            <option>Canada</option>
            <option>Australia</option>
          </select>
          <div class="lb" role="listbox">
            <div role="option" data-i="0" aria-selected="true" class="hl">United Kingdom</div>
            <div role="option" data-i="1" aria-selected="false">Ireland</div>
            <div role="option" data-i="2" aria-selected="false">France</div>
            <div role="option" data-i="3" aria-selected="false">Germany</div>
            <div role="option" data-i="4" aria-selected="false">Spain</div>
            <div role="option" data-i="5" aria-selected="false">Italy</div>
            <div role="option" data-i="6" aria-selected="false">Netherlands</div>
            <div role="option" data-i="7" aria-selected="false">United States</div>
            <div role="option" data-i="8" aria-selected="false">Canada</div>
            <div role="option" data-i="9" aria-selected="false">Australia</div>
          </div>
        </div>
      </div>
      <div class="agree in" data-r="" style="transition-delay: 0.72s;">
        <label class="check" id="co-agree">
          <input type="checkbox" id="co-terms">
          <span class="bx">
            <svg viewBox="0 0 12 12" fill="none" stroke="#fff" stroke-width="2">
              <path d="M2 6.2l2.6 2.6L10 3.4"></path>
            </svg>
          </span>
          <span>I agree to the <a href="/terms">Terms</a> and the <a href="/privacy">Privacy policy</a>
          </span>
        </label>
        <button class="btn blue" type="submit">Continue to secure payment</button>
      </div>
    </form>
    <aside class="summary">
      <p class="mono kicker" id="co-kicker">YOUR ORDER · 3 CARDS</p>
      <div id="co-items">
        <div class="item">
          <span class="thumb">
            <span class="gc logo" style="--bg: #0a2240; --ink: #fff;">
              <i class="edge"></i>
              <span class="lg word">Ralph Lauren</span>
              <span class="k">Gift card</span>
              <span class="by">bluebargainbox</span>
            </span>
          </span>
          <span class="it">
            <span class="row1">
              <span class="nm">Ralph Lauren gift card</span>
              <span class="pr">$45.00</span>
            </span>
            <span class="for">$50 for Tom Hughes</span>
            <span class="save">You save $5.00</span>
            <span class="sub em">tom@example.com</span>
            <span class="sub ms">“Happy birthday, Tom. Treat yourself to something nice.”</span>
          </span>
        </div>
        <div class="item">
          <span class="thumb">
            <span class="gc logo" style="--bg: #f1f1ee; --ink: #111111;">
              <i class="edge"></i>
              <span class="lg word" style="font-weight: 600; letter-spacing: 0.06em;">JOHN LEWIS</span>
              <span class="k">Gift card</span>
              <span class="by">bluebargainbox</span>
            </span>
          </span>
          <span class="it">
            <span class="row1">
              <span class="nm">John Lewis gift card</span>
              <span class="pr">£27.30</span>
            </span>
            <span class="for">£30 for Tom Hughes</span>
            <span class="save">You save £2.70</span>
            <span class="sub em">tom@example.com</span>
            <span class="sub ms">“Happy birthday, Tom. Treat yourself to something nice.”</span>
          </span>
        </div>
        <div class="item">
          <span class="thumb">
            <span class="gc logo" style="--bg: #fbfaf6; --ink: #111111;">
              <i class="edge"></i>
              <span class="lg word" style="letter-spacing: 0.08em;">EATALY</span>
              <span class="k">Gift card</span>
              <span class="by">bluebargainbox</span>
            </span>
          </span>
          <span class="it">
            <span class="row1">
              <span class="nm">Eataly gift card</span>
              <span class="pr">$91.00</span>
            </span>
            <span class="for">$100 for Tom Hughes</span>
            <span class="save">You save $9.00</span>
            <span class="sub em">tom@example.com</span>
            <span class="sub ms">“Happy birthday, Tom. Treat yourself to something nice.”</span>
          </span>
        </div>
      </div>
      <div class="disc">
        <div class="field">
          <div class="box">
            <div class="copy">
              <label for="co-code">Discount code</label>
              <input id="co-code" type="text" value="SORTED5">
            </div>
          </div>
          <p class="msg">That code isn’t live. Check it and try again.</p>
        </div>
        <button class="btn small black" type="button" id="co-apply">Apply</button>
      </div>
      <div class="lines">
        <div class="line">
          <span>Subtotal</span>
          <b id="co-sub">£163.30</b>
        </div>
        <div class="line" id="co-off-line" hidden="">
          <span>Discount · SORTED5</span>
          <b id="co-off">£0.00 off</b>
        </div>
        <div class="line total">
          <b>Total</b>
          <span class="fig" id="co-total">£163.30</span>
        </div>
      </div>
      <div class="accept">
        <span>We accept Visa and Mastercard</span>
        <img src="assets/img/pay-visa.svg" alt="Visa" width="28" height="28">
        <img src="assets/img/pay-mastercard.svg" alt="Mastercard" width="28" height="28">
      </div>
    </aside>
  </section>
</main>

<?php include 'includes/footer.php'; ?>
