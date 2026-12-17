<?php include 'includes/header.php'; ?>
<main class="page">
  <section class="ac-hero pb-32">
    <div class="row flex-rev-mb">
      <div class="copy">
        <p class="mono in" data-r="" style="transition-delay: 0s;">My account</p>
        <h1 class="h1 in dashboard-h1" data-r="" style="transition-delay: 0.08s;">Hello, John</h1>
      </div>
      <div class="photo in" data-r="" style="transition-delay: 0s;">
        <img src="assets/img/account-hero-orders.png" alt="Two friends laughing with shopping bags" width="2400" height="1350" data-ld="1" class="ldimg on br-24px">
      </div>
    </div>
  </section>
  <section class="account account-mb">
    <nav class="acnav" aria-label="Account">
      <a href="/account-details">
        <img src="assets/img/icon-user.svg" alt="" width="20" height="20">Account details </a>
      <a class="on" href="/order-history">
        <img src="assets/img/icon-receipt-on.svg" alt="" width="20" height="20">Order history </a>
      <a href="/sell-requests">
        <img src="assets/img/icon-receipt.svg" alt="" width="20" height="20">Sell requests </a>
      <button type="button" data-signout="">
        <img src="assets/img/icon-out.svg" alt="" width="20" height="20">Sign out </button>
    </nav>
    <div class="field select acnav-select">
      <div class="box" tabindex="0" role="combobox" aria-haspopup="listbox" style="position: relative;">
        <div class="copy">
          <label for="ac-nav">My account</label>
          <span data-value="" class="val">Order history</span>
        </div>
        <img class="chev" src="assets/img/chevron-field.svg" alt="" width="16" height="16">
        <select id="ac-nav" tabindex="-1" style="position: absolute; opacity: 0; pointer-events: none;">
          <option value="account-details.php">Account details</option>
          <option value="order-history.php" selected="">Order history</option>
          <option value="sell-requests.php">Sell requests</option>
          <option value="signout">Sign out</option>
        </select>
        <div class="lb" role="listbox">
          <div role="option" data-i="0" aria-selected="false">Account details</div>
          <div role="option" data-i="1" aria-selected="true" class="hl">Order history</div>
          <div role="option" data-i="2" aria-selected="false">Sell requests</div>
          <div role="option" data-i="3" aria-selected="false">Sign out</div>
        </div>
      </div>
    </div>
    <div class="content">
      <div class="shead shead-mb" data-r="" style="transition-delay: 0s;">
        <div>
          <h2 class="ad-black">Order history</h2>
          <p class="sub">Every card you’ve bought and when.</p>
        </div>
        <p class="mono" id="oh-count">SHOWING 6 OF 6 ORDERS</p>
      </div>
      <div class="table mb-0px" id="oh-table" data-r="" style="transition-delay: 0.08s;">
        <div class="tr head d-none d-md-block">
          <span class="c-id">Order</span>
          <span class="c-date">Date</span>
          <span class="c-main">Cards</span>
          <span class="c-total">Total</span>
          <span class="c-status">Status</span>
          <span class="c-act">Receipt</span>
        </div>
        <div class="tr">
          <span class="c-id">BB20431</span>
          <span class="c-date">7 Dec 2026</span>
          <span class="c-main">Amazon £75, Next £60</span>
          <span class="c-total">£112.00</span>
          <span class="c-status">
            <span class="status">
              <i></i>Sent </span>
          </span>
          <span class="c-act">
            <button class="receipt ready" data-stub="Downloads are stubbed in this demo">
              <img src="assets/img/icon-down.svg" alt="" width="16" height="16">Download </button>
          </span>
        </div>
        <div class="tr">
          <span class="c-id">BB20388</span>
          <span class="c-date">28 Nov 2026</span>
          <span class="c-main">Amazon £40</span>
          <span class="c-total">£36.00</span>
          <span class="c-status">
            <span class="status">
              <i></i>Sent </span>
          </span>
          <span class="c-act">
            <button class="receipt ready" data-stub="Downloads are stubbed in this demo">
              <img src="assets/img/icon-down.svg" alt="" width="16" height="16">Download </button>
          </span>
        </div>
        <div class="tr">
          <span class="c-id">BB20214</span>
          <span class="c-date">14 Nov 2026</span>
          <span class="c-main">Charlotte Tilbury £90</span>
          <span class="c-total">£82.80</span>
          <span class="c-status">
            <span class="status">
              <i></i>Sent </span>
          </span>
          <span class="c-act">
            <button class="receipt ready" data-stub="Downloads are stubbed in this demo">
              <img src="assets/img/icon-down.svg" alt="" width="16" height="16">Download </button>
          </span>
        </div>
        <div class="tr">
          <span class="c-id">BB19987</span>
          <span class="c-date">30 Oct 2026</span>
          <span class="c-main">Costa £20, Costa £20</span>
          <span class="c-total">£32.80</span>
          <span class="c-status">
            <span class="status">
              <i></i>Sent </span>
          </span>
          <span class="c-act">
            <button class="receipt ready" data-stub="Downloads are stubbed in this demo">
              <img src="assets/img/icon-down.svg" alt="" width="16" height="16">Download </button>
          </span>
        </div>
        <div class="tr">
          <span class="c-id">BB19802</span>
          <span class="c-date">12 Oct 2026</span>
          <span class="c-main">John Lewis £30</span>
          <span class="c-total">£27.30</span>
          <span class="c-status">
            <span class="status">
              <i></i>Sent </span>
          </span>
          <span class="c-act">
            <button class="receipt ready" data-stub="Downloads are stubbed in this demo">
              <img src="assets/img/icon-down.svg" alt="" width="16" height="16">Download </button>
          </span>
        </div>
        <div class="tr">
          <span class="c-id">BB19655</span>
          <span class="c-date">25 Sep 2026</span>
          <span class="c-main">Amazon £75</span>
          <span class="c-total">£67.50</span>
          <span class="c-status">
            <span class="status">
              <i></i>Sent </span>
          </span>
          <span class="c-act">
            <button class="receipt ready" data-stub="Downloads are stubbed in this demo">
              <img src="assets/img/icon-down.svg" alt="" width="16" height="16">Download </button>
          </span>
        </div>
      </div>
      <div class="ac-empty" id="oh-empty" hidden="">
        <span class="ic" style="background:#fff">
          <img src="assets/img/icon-bag.svg" alt="" width="26" height="26">
        </span>
        <b>No orders yet</b>
        <p>When you send a gift card, the order shows up here with its receipt.</p>
        <a class="btn black" href="/shop">Shop gift cards</a>
      </div>
    </div>
  </section>
</main>
<?php include 'includes/footer.php'; ?>
