<?php include 'includes/header.php'; ?>

<main class="page">
<section class="hero h460">
  <div class="bg desk_none_sk" style="background-image:url(assets/img/checkout_us_hero.png);background-position:center 30%"></div>
  <div class="bg mobile_none_sk" style="background-image:url(assets/img/checkout_us_hero_ph.png);background-position:center 30%"></div>
  <div class="ov check_ov_mo"></div>
  <div class="inner">
    <p class="mono kick" data-r>Secure checkout</p>
    <h1 data-r>Something went wrong</h1>
    <div class="steps" data-r>
      <span class="on"><i>1</i>Your details</span>
      <span><i>2</i>Done</span>
    </div>
  </div>
</section>

<section class="result">
  <div class="panel" data-r>
    <span class="ic fail"><img src="assets/img/icon-alert.svg" alt="" width="28" height="28"></span>
    <p class="lbl fail">Payment not taken</p>
    <h2>That payment didn&rsquo;t go through</h2>
    <p class="sub">Nothing has been charged. Check the card details and try again, or use a<br> different card.</p>
    <div class="acts">
      <a class="btn blue" href="checkout.php">Try again</a>
      <a class="btn gl" href="contact.php">Contact us</a>
    </div>
  </div>
</section>
</main>

<?php include 'includes/footer.php'; ?>
