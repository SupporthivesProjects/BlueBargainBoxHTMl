<?php include 'includes/header.php'; ?>

<main class="page">
<section class="hero h460">
  <div class="bg desk_none_sk" style="background-image:url(assets/img/hero-payment.png);background-position:center 30%"></div>
  <div class="bg mobile_none_sk" style="background-image:url(assets/img/checkout_s_hero_ph.png);background-position:center 30%"></div>
  <div class="ov check_ov_mo"></div>
  <div class="inner">
    <p class="mono kick in" data-r="" style="transition-delay: 0s;">Secure checkout</p>
    <h1 data-r="" style="transition-delay: 0.08s;" class="in">Order confirmed</h1>
    <div class="steps in" data-r="" style="transition-delay: 0.16s;">
      <span class="done"><img src="assets/img/icon-check-12.svg" alt="" width="12" height="12">Your details</span>
      <span class="on"><i>2</i>Done</span>
    </div>
  </div>
</section>

<section class="result">
  <div class="panel in" data-r="" style="transition-delay: 0s;">
    <span class="ic"><img src="assets/img/icon-check.svg" alt="" width="28" height="28"></span>
    <p class="lbl">Payment complete</p>
    <h2>Sent and sorted</h2>
    <p class="sub" id="pc-sub">Order BB20431: £180.00 of gift cards for £163.30, so £16.70 stays with you. Your receipt is with john@example.com.</p>
    <div class="sent" id="pc-sent"><div class="line"><b>Ralph Lauren $50 gift card</b><span>Sent to Tom Hughes, tom@example.com</span></div><div class="line"><b>John Lewis £30 gift card</b><span>Sent to Tom Hughes, tom@example.com</span></div><div class="line"><b>Eataly $100 gift card</b><span>Sent to Tom Hughes, tom@example.com</span></div></div>
    <div class="acts">
      <a class="btn black" href="/order-history">View my orders</a>
      <a class="btn gl" href="/shop">Keep shopping</a>
    </div>
  </div>
</section>
</main>

<?php include 'includes/footer.php'; ?>
