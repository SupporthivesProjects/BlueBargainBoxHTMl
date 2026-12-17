<?php include 'includes/header.php'; ?>
<main class="page">
<section class="nf-hero">
  <div class="nf-row">
    <div class="nf-copy">
      <p class="mono in" data-r="" style="transition-delay: 0s;">404 · Page not found</p>
      <h1 class="h1 in" data-r="" style="transition-delay: 0.08s;">This page has wandered off</h1>
      <p class="sub in" data-r="" style="transition-delay: 0.16s;">The link may be old or the page has moved. Every brand is still here, and so is your account.</p>
      <div class="row in" data-r="" style="transition-delay: 0.24s;">
        <a class="btn black" href="index.html">Back to home</a>
        <a class="btn blue" href="shop.html">Shop gift cards</a>
      </div>
    </div>
    <div class="nf-fan in" data-r="" aria-hidden="true" style="transition-delay: 0s;">
      <div class="gc logo" data-fan="John Lewis" style="--bg: #f1f1ee; --ink: #111111;"><i class="edge"></i><span class="lg word" style="font-weight: 600; letter-spacing: 0.06em;">JOHN LEWIS</span><span class="k">Gift card</span><span class="by">bluebargainbox</span></div>
      <div class="gc logo" data-fan="Next" style="--bg: #0f0d0b; --ink: #fff;"><i class="edge"></i><span class="lg word" style="font-weight: 300;">next</span><span class="k">Gift card</span><span class="by">bluebargainbox</span></div>
      <div class="gc logo" data-fan="Amazon" style="--bg: #232f3e; --ink: #fff;"><i class="edge"></i><span class="lg img"><img src="assets/img/amazon-wordmark.png" alt="" width="120" height="36" loading="lazy" data-ld="1" class="ldimg on"></span><span class="k">Gift card</span><span class="by">bluebargainbox</span></div>
    </div>
  </div>
</section>
</main>

<script>
window.__bbbPage = (site) => {
  document.querySelectorAll("[data-fan]").forEach((el) => {
    site.paintCard(el, el.dataset.fan);
    el.classList.add("logo");
  });
};
</script>
<?php include 'includes/footer.php'; ?>
