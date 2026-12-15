<?php include 'includes/header.php'; ?>

<main class="page">
  <section class="ac-hero">
    <div class="row">
      <div class="copy">
        <p class="mono in" data-r="" style="transition-delay: 0s;">My account</p>
        <h1 class="h1 in" data-r="" style="transition-delay: 0.08s;">Hello, John</h1>
      </div>
      <div class="photo in" data-r="" style="transition-delay: 0s;">
        <img src="assets/img/account-hero-sell.png" alt="A woman checking a gift card against her phone" width="2400" height="1350" data-ld="1" class="ldimg on">
      </div>
    </div>
  </section>
  <section class="account">
    <nav class="acnav" aria-label="Account">
      <a href="account-details.php">
        <img src="assets/img/icon-user.svg" alt="" width="20" height="20">Account details </a>
      <a href="order-history.php">
        <img src="assets/img/icon-receipt.svg" alt="" width="20" height="20">Order history </a>
      <a class="on" href="sell-requests.php">
        <img src="assets/img/icon-receipt-on.svg" alt="" width="20" height="20">Sell requests </a>
      <button type="button" data-signout="">
        <img src="assets/img/icon-out.svg" alt="" width="20" height="20">Sign out </button>
    </nav>
    <div class="field select acnav-select">
      <div class="box" tabindex="0" role="combobox" aria-haspopup="listbox" aria-expanded="false" style="position: relative;">
        <div class="copy">
          <label for="ac-nav">My account</label>
          <span data-value="" class="val">Sell requests</span>
        </div>
        <img class="chev" src="assets/img/chevron-field.svg" alt="" width="16" height="16">
        <select id="ac-nav" tabindex="-1" style="position: absolute; opacity: 0; pointer-events: none;">
          <option value="account-details.php">Account details</option>
          <option value="order-history.php">Order history</option>
          <option value="sell-requests.php" selected="">Sell requests</option>
          <option value="signout">Sign out</option>
        </select>
        <div class="lb" role="listbox">
          <div role="option" data-i="0" aria-selected="false">Account details</div>
          <div role="option" data-i="1" aria-selected="false">Order history</div>
          <div role="option" data-i="2" aria-selected="true" class="hl">Sell requests</div>
          <div role="option" data-i="3" aria-selected="false">Sign out</div>
        </div>
      </div>
    </div>
    <div class="content">
      <div class="shead in" data-r="" style="transition-delay: 0s;">
        <div>
          <h2>Sell requests</h2>
          <p class="sub">Your cards, and where each one is at.</p>
        </div>
        <p class="mono">Showing 4 of 4 requests</p>
      </div>
      <div class="table in" data-r="" style="transition-delay: 0.08s;">
        <div class="tr head">
          <span class="c-id" style="width:160px">Request</span>
          <span class="c-date" style="width:220px">Date</span>
          <span class="c-main">Card</span>
          <span class="c-status" style="width:200px">Status</span>
        </div>
        <div class="tr">
          <span class="c-id" style="width:160px">SR1048</span>
          <span class="c-date" style="width:220px">7 Dec 2026</span>
          <span class="c-main" style="color:var(--black);font-weight:500">Amazon</span>
          <span class="c-status" style="width:200px">
            <span class="status hold">
              <i></i>Pending </span>
          </span>
        </div>
        <div class="tr">
          <span class="c-id" style="width:160px">SR1041</span>
          <span class="c-date" style="width:220px">3 Dec 2026</span>
          <span class="c-main" style="color:var(--black);font-weight:500">Next</span>
          <span class="c-status" style="width:200px">
            <span class="status">
              <i></i>Accepted </span>
          </span>
        </div>
        <div class="tr">
          <span class="c-id" style="width:160px">SR1033</span>
          <span class="c-date" style="width:220px">21 Nov 2026</span>
          <span class="c-main" style="color:var(--black);font-weight:500">John Lewis</span>
          <span class="c-status" style="width:200px">
            <span class="status">
              <i></i>Accepted </span>
          </span>
        </div>
        <div class="tr">
          <span class="c-id" style="width:160px">SR1020</span>
          <span class="c-date" style="width:220px">2 Nov 2026</span>
          <span class="c-main" style="color:var(--black);font-weight:500">Costa</span>
          <span class="c-status" style="width:200px">
            <span class="status hold">
              <i></i>Declined </span>
          </span>
        </div>
      </div>
      <p data-r="" style="font-size: 13px; color: var(--grey); transition-delay: 0.16s;" class="in">We read every request and reply by email with a cash offer. Nothing is sold until you say yes.</p>
    </div>
  </section>
</main>
<?php include 'includes/footer.php'; ?>
