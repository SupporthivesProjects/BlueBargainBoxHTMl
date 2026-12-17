<?php include 'includes/header.php'; ?>

<main class="page">
  <section class="ac-hero pb-32">
    <div class="row flex-rev-mb">
      <div class="copy">
        <p class="mono in" data-r="" style="transition-delay: 0s;">My account</p>
        <h1 class="h1 in dashboard-h1" data-r="" style="transition-delay: 0.08s;">Hello, John</h1>
      </div>
      <div class="photo in" data-r="" style="transition-delay: 0s;">
        <img src="assets/img/account-hero-sell.png" alt="A woman checking a gift card against her phone" width="2400" height="1350" data-ld="1" class="ldimg on br-24px">
      </div>
    </div>
  </section>
  <section class="account account-mb">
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
      <div class="shead in shead-mb" data-r="" style="transition-delay: 0s;">
        <div>
          <h2 class="ad-black">Sell requests</h2>
          <p class="sub">Your cards, and where each one is at.</p>
        </div>
        <p class="mono">Showing 4 of 4 requests</p>
      </div>
      <div class="table in mb-0px d-none d-md-block" data-r="" style="transition-delay: 0.08s;margin-bottom:0px;">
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
              <i></i>Pending 
            </span>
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

      <!-- sell info mobile -->
      <div class="sell-info-mb d-flex d-md-none">
        <div class="sell-mb-items">
          <div class="s-info-l1">
            <h1 class="sinfo-h1">SR1048</h1>
            <span class="c-status">
              <span class="status hold">
               <i></i>Pending 
              </span>
            </span>
          </div>
          <div class="s-info-l2">
            <div class="sl2-inner">
              <span class="info1">
                DATE
              </span>
              <span class="info2">
                7 Dec 2026
              </span>
            </div>
            <div class="sl2-inner">
              <span class="info1">
                CARD
              </span>
              <span class="info2">
                Amazon
              </span>
            </div>
          </div>
        </div>

        <div class="sell-mb-items">
          <div class="s-info-l1">
            <h1 class="sinfo-h1">SR1048</h1>
            <span class="c-status">
              <span class="status hold">
               <i></i>Pending 
              </span>
            </span>
          </div>
          <div class="s-info-l2">
            <div class="sl2-inner">
              <span class="info1">
                DATE
              </span>
              <span class="info2">
                7 Dec 2026
              </span>
            </div>
            <div class="sl2-inner">
              <span class="info1">
                CARD
              </span>
              <span class="info2">
                Amazon
              </span>
            </div>
          </div>
        </div>
      </div>
      <!-- sell info mobile end -->

      <p data-r="" style="font-size: 13px; color: var(--grey); transition-delay: 0.16s;" class="in">We read every request and reply by email with a cash offer. Nothing is sold until you say yes.</p>
    </div>
  </section>
</main>
<?php include 'includes/footer.php'; ?>
