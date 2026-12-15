<?php include 'includes/header.php'; ?>
<main class="page">
<section class="nf-hero">
  <div class="nf-row">
    <div class="nf-copy">
      <p class="mono" data-r>404 &middot; Page not found</p>
      <h1 class="h1" data-r>This page has wandered off</h1>
      <p class="sub" data-r>The link may be old or the page has moved. Every brand is still here, and so is your account.</p>
      <div class="row" data-r>
        <a class="btn black" href="index.html">Back to home</a>
        <a class="btn blue" href="shop.html">Shop gift cards</a>
      </div>
    </div>
    <div class="nf-fan" data-r aria-hidden="true">
      <div class="gc" data-fan="John Lewis"></div>
      <div class="gc" data-fan="Next"></div>
      <div class="gc" data-fan="Amazon"></div>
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
