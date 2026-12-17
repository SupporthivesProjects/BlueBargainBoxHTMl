<?php include 'includes/header.php'; ?>

<style>
  html {
    scroll-behavior: auto !important;
  }

  body {
    overflow-y: auto;
  }
</style>

<main class="page">
  <section class="gcp-hero">
    <div class="gcp-row">
      <div class="gcp-stage in" data-r="" style="transition-delay: 0s;">
                        <img src="./assets/img/amazon_gc.png" alt="" class="gift_card_max">

      </div>
      <div class="gcp-copy">
        <p class="mono crumb in" data-r="" id="crumb" style="transition-delay: 0s;">
          <a href="shop.html">SHOP</a>
          <span>/</span>
          <a href="shop.html?cat=General">GENERAL</a>
          <span>/</span>
          <span>AMAZON</span>
        </p>
        <h1 class="h1 in" data-r="" id="brand-title" style="transition-delay: 0.08s;">Amazon gift cards</h1>
        <p class="lead in" data-r="" id="brand-lead" style="transition-delay: 0.16s;">Good for almost anything at
          Amazon. You pay less than the card is worth.</p>
        <div class="gcp-pair in" data-r="" style="transition-delay: 0.24s;">
          <div class="gcp-group">
            <p class="mono">Who is it for</p>
            <div class="gcp-opts" id="who" role="radiogroup">
              <button type="button" class="opt-chip" data-who="gift" role="radio" aria-checked="false">
                <span class="l">A gift for someone else</span>
              </button>

              <button type="button" class="opt-chip on" data-who="me" role="radio" aria-checked="true">
                <span class="l">For me</span>
              </button>
            </div>
          </div>
          <div class="gcp-group">
            <p class="mono">Card currency</p>
            <div class="gcp-opts" id="currencies" role="group" aria-label="Card currency">
              <button type="button" class="opt-chip" data-c="GBP">
                <span class="l">GBP</span>
              </button>
              <button type="button" class="opt-chip" data-c="USD">
                <span class="l">USD</span>
              </button>
              <button type="button" class="opt-chip on" data-c="EUR">
                <span class="l">EUR</span>
              </button>
              <button type="button" class="opt-chip" data-c="AUD">
                <span class="l">AUD</span>
              </button>
              <button type="button" class="opt-chip" data-c="CAD">
                <span class="l">CAD</span>
              </button>
            </div>
          </div>
        </div>
        <div class="gcp-group in" data-r="" style="transition-delay: 0.32s;">
          <p class="mono">Amount</p>
          <div class="gcp-opts" id="amounts" role="group" aria-label="Amount">
            <button type="button" class="opt-chip on" data-code="BB007-EUR50">
              <span class="l">€50</span>
              <span class="p">you pay €45.00</span>
            </button>
            <button type="button" class="opt-chip" data-code="BB007-EUR60">
              <span class="l">€60</span>
              <span class="p">you pay €52.80</span>
            </button>
            <button type="button" class="opt-chip" data-code="BB007-EUR80">
              <span class="l">€80</span>
              <span class="p">you pay €67.20</span>
            </button>
            <button type="button" class="opt-chip" data-code="BB007-EUR100">
              <span class="l">€100</span>
              <span class="p">you pay €94.00</span>
            </button>
            <button type="button" class="opt-chip" data-code="BB007-EUR150">
              <span class="l">€150</span>
              <span class="p">you pay €121.50</span>
            </button>
          </div>
        </div>
        <div class="gcp-group gcp-fields in" data-r="" id="recipient" style="transition-delay: 0.4s;">
          <p class="mono">Send it to them</p>
          <div class="frow">
            <div class="field">
              <div class="box">
                <div class="copy">
                  <label for="to-name">Their name</label>
                  <input id="to-name" type="text" placeholder="Tom Hughes">
                </div>
              </div>
            </div>
            <div class="field">
              <div class="box">
                <div class="copy">
                  <label for="to-email">Their email</label>
                  <input id="to-email" type="email" placeholder="tom@example.com">
                </div>
              </div>
            </div>
          </div>
          <div class="field ta">
            <div class="box">
              <div class="copy" style="align-self:stretch">
                <label for="to-msg">Your message</label>
                <textarea id="to-msg" rows="3"
                  placeholder="Happy birthday, Tom. Treat yourself to something nice."></textarea>
              </div>
            </div>
          </div>
        </div>
        <div class="gcp-price in" data-r="" style="transition-delay: 0.48s;">
          <div class="stat">
            <p class="mono">Card value</p>
            <b id="pr-value">€50.00</b>
          </div>
          <div class="stat">
            <p class="mono">You pay</p>
            <b id="pr-pay">€45.00</b>
          </div>
          <div class="stat">
            <p class="mono">You save</p>
            <b id="pr-save">€5.00, that’s 10% off</b>
          </div>
        </div>
        <div class="gcp-actions in" data-r="" style="transition-delay: 0.56s;">
          <button class="btn black" id="add">Add to cart</button>
        </div>
      </div>
    </div>
  </section>
  <section class="gcp-more">
    <div class="top">
      <h2 class="h2 in" data-r="" style="transition-delay: 0s;">More they’d love</h2>
      <a class="btn small gl in" href="shop.html" data-r="" style="transition-delay: 0.08s;">All brands</a>
    </div>
    <div class="grid in" id="more-grid" data-r="" style="transition-delay: 0s;">
      <a class="bcard" href="gift-card.html?brand=BB012">
        <span class="art">
          <span class="off">Up to 14% off</span>
                          <img src="./assets/img/amazon_gc.png" alt="" class="gift_card">

        </span>
        <span class="head">
          <span>
            <span class="nm">Argos</span>
            <span class="meta" style="display:block">General</span>
          </span>
          <span class="arrow">
            <img src="assets/img/arrow-right.svg" alt="" width="16" height="16">
          </span>
        </span>
        <span class="amts">
          <span>€10</span>
          <span>€20</span>
          <span>€50</span>
        </span>
      </a>
      <a class="bcard" href="gift-card.html?brand=BB021">
        <span class="art">
          <span class="off">Up to 20% off</span>
                          <img src="./assets/img/amazon_gc.png" alt="" class="gift_card">

        </span>
        <span class="head">
          <span>
            <span class="nm">Belk</span>
            <span class="meta" style="display:block">General</span>
          </span>
          <span class="arrow">
            <img src="assets/img/arrow-right.svg" alt="" width="16" height="16">
          </span>
        </span>
        <span class="amts">
          <span>$20</span>
          <span>$40</span>
          <span>$50</span>
          <span>More</span>
        </span>
      </a>
      <a class="bcard" href="gift-card.html?brand=BB064">
        <span class="art">
          <span class="off">Up to 18% off</span>
          <span class="gc logo" style="--bg: #2a2036; --ink: #f0ecf6;">
            <i class="edge"></i>
            <span class="lg word">Duluth Trading</span>
            <span class="k">Gift card</span>
            <span class="by">bluebargainbox</span>
          </span>
        </span>
        <span class="head">
          <span>
            <span class="nm">Duluth Trading</span>
            <span class="meta" style="display:block">General</span>
          </span>
          <span class="arrow">
            <img src="assets/img/arrow-right.svg" alt="" width="16" height="16">
          </span>
        </span>
        <span class="amts">
          <span>$25</span>
          <span>$50</span>
        </span>
      </a>
      <a class="bcard" href="gift-card.html?brand=BB094">
        <span class="art">
          <span class="off">Up to 18% off</span>
          <span class="gc logo" style="--bg: #2a2036; --ink: #f0ecf6;">
            <i class="edge"></i>
            <span class="lg word">Halfords</span>
            <span class="k">Gift card</span>
            <span class="by">bluebargainbox</span>
          </span>
        </span>
        <span class="head">
          <span>
            <span class="nm">Halfords</span>
            <span class="meta" style="display:block">General</span>
          </span>
          <span class="arrow">
            <img src="assets/img/arrow-right.svg" alt="" width="16" height="16">
          </span>
        </span>
        <span class="amts">
          <span>€25</span>
          <span>€50</span>
          <span>£20</span>
          <span>More</span>
        </span>
      </a>
    </div>
  </section>
  <section class="qa">
    <div class="intro">
      <h2 class="h2 in" data-r="" style="transition-delay: 0s;">Got questions?</h2>
      <p data-r="" style="transition-delay: 0.08s;" class="in">Anything you want to know before it goes out. Still
        stuck? A real person is one message away.</p>
      <a class="btn gl in" href="contact.html" data-r="" style="transition-delay: 0.16s;">Contact us</a>
    </div>
    <div class="acc in" id="brand-qa" data-r="" style="transition-delay: 0s;">
      <div class="q open">
        <button type="button" aria-expanded="true" aria-controls="brand-qa-a0">
          <span class="t">Is it a physical card or a code?</span>
          <span class="pm" aria-hidden="true" style="--rot: 180.00deg; --bar: 0.000;"></span>
        </button>
        <div class="a" id="brand-qa-a0" role="region" style="height: auto;">
          <div>
            <p style="--ao: 1.000;">A code, sent by email. They enter it at Amazon’s checkout, or add it to their Amazon
              balance and spend it whenever they like.</p>
          </div>
        </div>
      </div>
      <div class="q">
        <button type="button" aria-expanded="false" aria-controls="brand-qa-a1">
          <span class="t">Where can they spend it?</span>
          <span class="pm" aria-hidden="true" style="--rot: 0.00deg; --bar: 1.000;"></span>
        </button>
        <div class="a" id="brand-qa-a1" role="region" style="height: 0px;">
          <div>
            <p style="--ao: 0.000;">On anything Amazon UK sells. Books, tech, kitchen, the lot.</p>
          </div>
        </div>
      </div>
      <div class="q">
        <button type="button" aria-expanded="false" aria-controls="brand-qa-a2">
          <span class="t">Can I send one to myself?</span>
          <span class="pm" aria-hidden="true" style="--rot: 0.00deg; --bar: 1.000;"></span>
        </button>
        <div class="a" id="brand-qa-a2" role="region" style="height: 0px;">
          <div>
            <p style="--ao: 0.000;">Yes. Choose For me and it lands in your inbox, ready to pass on however you like.
            </p>
          </div>
        </div>
      </div>
      <div class="q">
        <button type="button" aria-expanded="false" aria-controls="brand-qa-a3">
          <span class="t">Can I change the email after paying?</span>
          <span class="pm" aria-hidden="true" style="--rot: 0.00deg; --bar: 1.000;"></span>
        </button>
        <div class="a" id="brand-qa-a3" role="region" style="height: 0px;">
          <div>
            <p style="--ao: 0.000;">Write to us from the Contact page straight away, with your order number, and we do
              what we can before it goes out.</p>
          </div>
        </div>
      </div>
      <div class="q">
        <button type="button" aria-expanded="false" aria-controls="brand-qa-a4">
          <span class="t">Does the card expire?</span>
          <span class="pm" aria-hidden="true" style="--rot: 0.00deg; --bar: 1.000;"></span>
        </button>
        <div class="a" id="brand-qa-a4" role="region" style="height: 0px;">
          <div>
            <p style="--ao: 0.000;">Amazon’s own terms set that, not us. The card email carries the brand’s conditions,
              so everything they need is in one place.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  
  <section class="foot new_low_bg">
   <div class="band">
    <div class="media" aria-hidden="true"><video data-film="" muted="" loop="" playsinline="" preload="metadata" poster="assets/img/cta-card.jpg" class="ldimg on"><source src="assets/film/cta-card.mp4" type="video/mp4"></video></div>
    <div class="cta">
      <h2 class="h2 in" data-r="" style="transition-delay: 0s;">Holding a card you’ll never use?</h2>
      <p class="lead in" data-r="" style="transition-delay: 0.08s;">Turn it into cash instead. Name the brand and the balance, and our offer lands in your inbox.</p>
      <div class="row in" data-r="" style="transition-delay: 0.16s;"><a class="btn white" href="/sell">Sell a gift card</a></div>
    </div>
  </div>
  </section>

</main>
<?php include 'includes/footer.php'; ?>


<!-- CHIP CHNAGES  -->
<script>

  (function () {
    "use strict";

    function initGiftCardToggle() {
      const whoGroup = document.querySelector("#who");
      const currencyGroup = document.querySelector("#currencies");
      const amountGroup = document.querySelector("#amounts");
      const recipient = document.querySelector("#recipient");

      // RADIO BUTTON GROUP HANDLER
      function initRadioGroup(group, selector, callback) {
        if (!group || group.dataset.radioInit) return;

        group.dataset.radioInit = "1";

        group.addEventListener("click", function (e) {
          const button = e.target.closest(selector);

          if (!button || !group.contains(button)) return;

          // Update active button
          group.querySelectorAll(selector).forEach(item => {
            const active = item === button;

            item.classList.toggle("on", active);
            item.setAttribute("aria-checked", String(active));
          });

          // Return selected value
          if (callback) callback(button);
        });

        // Set initial radio state
        group.querySelectorAll(selector).forEach(button => {
          button.setAttribute(
            "aria-checked",
            String(button.classList.contains("on"))
          );
        });
      }

      // WHO IS IT FOR
      initRadioGroup(whoGroup, "[data-who]", function (button) {
        const isGift = button.dataset.who === "gift";

        if (recipient) {
          recipient.hidden = !isGift;
        }
      });

      // CARD CURRENCY - VISUAL SELECTION ONLY
      initRadioGroup(currencyGroup, "[data-c]");

      // AMOUNT - VISUAL SELECTION ONLY
      initRadioGroup(amountGroup, "[data-code]");

      // Set initial recipient visibility
      if (whoGroup && recipient) {
        const selected = whoGroup.querySelector(".opt-chip.on[data-who]");
        recipient.hidden = !selected || selected.dataset.who !== "gift";
      }
    }

    if (document.readyState === "loading") {
      document.addEventListener("DOMContentLoaded", initGiftCardToggle);
    } else {
      initGiftCardToggle();
    }
  })();

</script>

<!-- FAQ Working -->

<script>

(function () {
  "use strict";

  function initBrandFAQ() {
    const accordion = document.querySelector("#brand-qa");

    if (!accordion || accordion.dataset.faqInit) return;

    accordion.dataset.faqInit = "1";

    const items = [...accordion.querySelectorAll(".q")];

    function closeItem(item) {
      const button = item.querySelector("button");
      const answer = item.querySelector(".a");
      const paragraph = answer?.querySelector("p");

      if (!button || !answer) return;

      item.classList.remove("open");
      button.setAttribute("aria-expanded", "false");

      // Animate current height to zero
      answer.style.height = answer.scrollHeight + "px";

      requestAnimationFrame(() => {
        answer.style.height = "0px";
      });

      if (paragraph) {
        paragraph.style.setProperty("--ao", "0");
      }

      const icon = item.querySelector(".pm");

      if (icon) {
        icon.style.setProperty("--rot", "0deg");
        icon.style.setProperty("--bar", "1");
      }
    }

    function openItem(item) {
      const button = item.querySelector("button");
      const answer = item.querySelector(".a");
      const paragraph = answer?.querySelector("p");

      if (!button || !answer) return;

      item.classList.add("open");
      button.setAttribute("aria-expanded", "true");

      answer.style.height = answer.scrollHeight + "px";

      if (paragraph) {
        paragraph.style.setProperty("--ao", "1");
      }

      const icon = item.querySelector(".pm");

      if (icon) {
        icon.style.setProperty("--rot", "180deg");
        icon.style.setProperty("--bar", "0");
      }

      // Allow height to become auto after animation
      answer.addEventListener("transitionend", function handler(e) {
        if (e.propertyName !== "height") return;

        answer.removeEventListener("transitionend", handler);

        if (item.classList.contains("open")) {
          answer.style.height = "auto";
        }
      });
    }

    // Set initial state
    items.forEach(item => {
      const button = item.querySelector("button");
      const answer = item.querySelector(".a");

      if (!button || !answer) return;

      if (item.classList.contains("open")) {
        button.setAttribute("aria-expanded", "true");
        answer.style.height = "auto";
      } else {
        button.setAttribute("aria-expanded", "false");
        answer.style.height = "0px";
      }
    });

    // Handle clicks
    accordion.addEventListener("click", function (e) {
      const button = e.target.closest(".q > button");

      if (!button) return;

      const currentItem = button.closest(".q");
      const isOpen = currentItem.classList.contains("open");

      // Close all other questions
      items.forEach(item => {
        if (item !== currentItem && item.classList.contains("open")) {
          closeItem(item);
        }
      });

      // Toggle selected question
      if (isOpen) {
        closeItem(currentItem);
      } else {
        openItem(currentItem);
      }
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initBrandFAQ);
  } else {
    initBrandFAQ();
  }
})();

</script>