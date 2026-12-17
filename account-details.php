<?php include 'includes/header.php'; ?>
<main class="page">
  <section class="ac-hero pb-32">
    <div class="row flex-rev-mb">
      <div class="copy">
        <p class="mono in" data-r="" style="transition-delay: 0s;">My account</p>
        <h1 class="h1 in dashboard-h1" data-r="" style="transition-delay: 0.08s;">Hello, John</h1>
      </div>
      <div class="photo in" data-r="" style="transition-delay: 0s;">
        <img src="assets/img/account-hero-details.png" alt="A woman at home ordering on her laptop" width="1600" height="2206" data-ld="1" class="ldimg on br-24px">
      </div>
    </div>
  </section>
  <section class="account">
    <nav class="acnav" aria-label="Account">
      <a class="on" href="/account-details">
        <img src="assets/img/icon-user-on.svg" alt="" width="20" height="20">Account details </a>
      <a href="/order-history">
        <img src="assets/img/icon-receipt.svg" alt="" width="20" height="20">Order history </a>
      <a href="/sell-requests">
        <img src="assets/img/icon-receipt.svg" alt="" width="20" height="20">Sell requests </a>
      <button type="button" data-signout="">
        <img src="assets/img/icon-out.svg" alt="" width="20" height="20">Sign out </button>
    </nav>
    <div class="field select acnav-select">
      <div class="box" tabindex="0" role="combobox" aria-haspopup="listbox" style="position: relative;">
        <div class="copy">
          <label for="ac-nav">My account</label>
          <span data-value="" class="val">Account details</span>
        </div>
        <img class="chev" src="assets/img/chevron-field.svg" alt="" width="16" height="16">
        <select id="ac-nav" tabindex="-1" style="position: absolute; opacity: 0; pointer-events: none;">
          <option value="account-details.html" selected="">Account details</option>
          <option value="order-history.html">Order history</option>
          <option value="sell-requests.html">Sell requests</option>
          <option value="signout">Sign out</option>
        </select>
        <div class="lb" role="listbox">
          <div role="option" data-i="0" aria-selected="true" class="hl">Account details</div>
          <div role="option" data-i="1" aria-selected="false">Order history</div>
          <div role="option" data-i="2" aria-selected="false">Sell requests</div>
          <div role="option" data-i="3" aria-selected="false">Sign out</div>
        </div>
      </div>
    </div>
    <form class="content" id="ad-form" novalidate="">
      <div class="sec in" data-r="" style="transition-delay: 0s;">
        <div class="shead">
          <div>
            <h2 class="ad-black">Your details</h2>
            <p class="sub">Used for receipts and so we can reach you about a sell request.</p>
          </div>
        </div>
        <div class="frow">
          <div class="field">
            <div class="box">
              <div class="copy">
                <label for="ad-first">First name</label>
                <input id="ad-first" type="text" value="John" autocomplete="given-name">
              </div>
            </div>
            <p class="msg">Check this and try again.</p>
          </div>
          <div class="field">
            <div class="box">
              <div class="copy">
                <label for="ad-last">Last name</label>
                <input id="ad-last" type="text" value="Smith" autocomplete="family-name">
              </div>
            </div>
            <p class="msg">Check this and try again.</p>
          </div>
        </div>
        <div class="frow">
          <div class="field">
            <div class="box">
              <div class="copy">
                <label for="ad-email">Email</label>
                <input id="ad-email" type="email" value="john@example.com" autocomplete="email">
              </div>
            </div>
            <p class="msg">Check this and try again.</p>
          </div>
          <div class="field">
            <div class="box">
              <div class="copy">
                <label for="ad-phone">Phone</label>
                <input id="ad-phone" type="tel" value="+44 7700 900123" autocomplete="tel">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="rule"></div>
      <div class="sec" data-r="" style="transition-delay: 0.08s;">
        <div class="shead">
          <div>
            <h2>Billing address</h2>
            <p class="sub">Shown on your receipts.</p>
          </div>
        </div>
        <div class="frow">
          <div class="field">
            <div class="box">
              <div class="copy">
                <label for="ad-a1">Address line 1</label>
                <input id="ad-a1" type="text" value="14 Birch Lane" autocomplete="address-line1">
              </div>
            </div>
          </div>
          <div class="field">
            <div class="box">
              <div class="copy">
                <label for="ad-a2">Address line 2</label>
                <input id="ad-a2" type="text" value="" autocomplete="address-line2">
              </div>
            </div>
          </div>
        </div>
        <div class="frow">
          <div class="field">
            <div class="box">
              <div class="copy">
                <label for="ad-city">Town or city</label>
                <input id="ad-city" type="text" value="Bristol" autocomplete="address-level2">
              </div>
            </div>
          </div>
          <div class="field">
            <div class="box">
              <div class="copy">
                <label for="ad-post">Postcode</label>
                <input id="ad-post" type="text" value="BS1 4DJ" autocomplete="postal-code">
              </div>
            </div>
          </div>
          <div class="field select">
            <div class="box" tabindex="0" role="combobox" aria-haspopup="listbox" style="position: relative;">
              <div class="copy">
                <label for="ad-country">Country</label>
                <span data-value="" class="val">United Kingdom</span>
              </div>
              <img class="chev" src="assets/img/chevron-field.svg" alt="" width="16" height="16">
              <select id="ad-country" autocomplete="country-name" tabindex="-1" style="position: absolute; opacity: 0; pointer-events: none;">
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
        </div>
      </div>
      <div class="rule"></div>
      <div class="sec" data-r="" style="transition-delay: 0.16s;">
        <div class="shead">
          <div>
            <h2 class="ad-black">Password</h2>
            <p class="sub">Leave blank to keep your current one.</p>
          </div>
        </div>
        <div class="frow">
          <div class="field">
            <div class="box">
              <div class="copy">
                <label for="ad-pass">New password</label>
                <input id="ad-pass" type="password" autocomplete="new-password">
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
                <label for="ad-pass2">Confirm new password</label>
                <input id="ad-pass2" type="password" autocomplete="new-password">
              </div>
              <button class="eye" type="button" aria-label="Show password">
                <img src="assets/img/icon-eye.svg" alt="" width="18" height="18">
              </button>
            </div>
            <p class="msg">These don’t match yet.</p>
          </div>
        </div>
      </div>
      <button class="btn black" type="submit" style="align-self:flex-start">Update details</button>
    </form>
  </section>
</main>
<?php include 'includes/footer.php'; ?>
