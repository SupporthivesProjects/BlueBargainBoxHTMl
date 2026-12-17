<?php include 'includes/header.php'; ?>

  <style>
    html {
      scroll-behavior: auto !important;
    }

    body {
      overflow-y: auto;
    }

    .acc .q .a {
      height: 0;
      overflow: hidden;
      transition: all .6s;
    }

    .q.open a {
      height: auto;
    }

    .open .a p {
      transition: all .5s
    }

    .open .a p {
      opacity: 1!important;
    }
  </style>




  <main class="page">
    <section class="hero faq-hero">
      <div class="bg ldimg on" style="background-image:url(assets/img/hero-faq.png);background-position:center 30%">
      </div>
      <div class="ov"></div>
      <div class="inner">
        <h6 class="desktop_nonet new_t_stylefaq">FAQ</h6>
        <h1 data-r="" class="in" style="transition-delay: 0s;">Questions answered</h1>
        <p class="lead in" data-r="" style="transition-delay: 0.08s;">Buying, selling and your account, all in plain
          words. Anything else, a real person reads it and replies by email.</p>
      </div>
    </section>
    <section class="faqgroup alt" id="buying">
      <div class="intro">
        <h2 class="h2 in" data-r="" style="transition-delay: 0s;">Buying</h2>
        <p data-r="" style="transition-delay: 0.08s;" class="in">How paying, sending and currencies work, before you
          pick a card.</p>
      </div>
      <div class="acc in" id="faq-buying" data-r="" style="transition-delay: 0s;">
        <div class="q open">
          <button type="button" aria-expanded="true" aria-controls="faq-buying-a0">
            <span class="t">How do I pay?</span>
            <span class="pm" aria-hidden="true" style="--rot: 180.00deg; --bar: 0.000;"></span>
          </button>
          <div class="a" id="faq-buying-a0" role="region" style="height: auto;">
            <div>
              <p style="--ao: 1.000;">By credit or debit card on our payment provider’s secure page. We never see your
                full card number.</p>
            </div>
          </div>
        </div>
        <div class="q">
          <button type="button" aria-expanded="false" aria-controls="faq-buying-a1">
            <span class="t">How is the card sent?</span>
            <span class="pm" aria-hidden="true" style="--rot: 0.00deg; --bar: 1.000;"></span>
          </button>
          <div class="a" id="faq-buying-a1" role="region" style="height: 0px;">
            <div>
              <p style="--ao: 0.000;">By email, to the address you give us, in your name and with your message. Nothing
                comes in the post, so there’s nothing to lose down the back of the sofa.</p>
            </div>
          </div>
        </div>
        <div class="q">
          <button type="button" aria-expanded="false" aria-controls="faq-buying-a2">
            <span class="t">Can I buy for more than one person?</span>
            <span class="pm" aria-hidden="true" style="--rot: 0.00deg; --bar: 1.000;"></span>
          </button>
          <div class="a" id="faq-buying-a2" role="region" style="height: 0px;">
            <div>
              <p style="--ao: 0.000;">Yes. Add a card for each person to your cart, each with its own name, email and
                message, and pay for the lot in one go.</p>
            </div>
          </div>
        </div>
        <div class="q">
          <button type="button" aria-expanded="false" aria-controls="faq-buying-a3">
            <span class="t">Which currencies can I pay in?</span>
            <span class="pm" aria-hidden="true" style="--rot: 0.00deg; --bar: 1.000;"></span>
          </button>
          <div class="a" id="faq-buying-a3" role="region" style="height: 0px;">
            <div>
              <p style="--ao: 0.000;">GBP, USD, EUR or AUD. Switch currency at the top of the page and every price
                follows. Some brands issue their cards in their own currency, and we show that on the card.</p>
            </div>
          </div>
        </div>
        <div class="q">
          <button type="button" aria-expanded="false" aria-controls="faq-buying-a4">
            <span class="t">Something went wrong with my order</span>
            <span class="pm" aria-hidden="true" style="--rot: 0.00deg; --bar: 1.000;"></span>
          </button>
          <div class="a" id="faq-buying-a4" role="region" style="height: 0px;">
            <div>
              <p style="--ao: 0.000;">Write to us from the Contact page with your order number and we’ll sort it. A real
                person reads every message and replies by email.</p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="faqgroup" id="selling">
      <div class="intro">
        <h2 class="h2" data-r="" style="transition-delay: 0s;">Selling</h2>
        <p data-r="" style="transition-delay: 0.08s;">The short version: tell us about the card and your price, get our
          offer, and only sell if you like it.</p>
      </div>
      <div class="acc" id="faq-selling" data-r="" style="transition-delay: 0s;">
        <div class="q open">
          <button type="button" aria-expanded="true" aria-controls="faq-selling-a0">
            <span class="t">Which gift cards can I sell?</span>
            <span class="pm" aria-hidden="true" style="--rot: 180.00deg; --bar: 0.000;"></span>
          </button>
          <div class="a" id="faq-selling-a0" role="region" style="height: auto;">
            <div>
              <p style="--ao: 1.000;">Cards from the brands we stock, in GBP, USD, EUR or AUD, with money left on them
                and still in date.</p>
            </div>
          </div>
        </div>
        <div class="q">
          <button type="button" aria-expanded="false" aria-controls="faq-selling-a1">
            <span class="t">How do you work out the offer?</span>
            <span class="pm" aria-hidden="true" style="--rot: 0.00deg; --bar: 1.000;"></span>
          </button>
          <div class="a" id="faq-selling-a1" role="region" style="height: 0px;">
            <div>
              <p style="--ao: 0.000;">We look at the brand and the balance on the card, then reply with a figure by
                email. Nothing moves until you’ve seen it and said yes.</p>
            </div>
          </div>
        </div>
        <div class="q">
          <button type="button" aria-expanded="false" aria-controls="faq-selling-a2">
            <span class="t">Can I say no to the offer?</span>
            <span class="pm" aria-hidden="true" style="--rot: 0.00deg; --bar: 1.000;"></span>
          </button>
          <div class="a" id="faq-selling-a2" role="region" style="height: 0px;">
            <div>
              <p style="--ao: 0.000;">Yes, and nothing happens. The card stays yours, and there’s nothing to cancel.</p>
            </div>
          </div>
        </div>
        <div class="q">
          <button type="button" aria-expanded="false" aria-controls="faq-selling-a3">
            <span class="t">How do I get paid?</span>
            <span class="pm" aria-hidden="true" style="--rot: 0.00deg; --bar: 1.000;"></span>
          </button>
          <div class="a" id="faq-selling-a3" role="region" style="height: 0px;">
            <div>
              <p style="--ao: 0.000;">Once the card checks out, we send your money. We confirm the details with you by
                email first.</p>
            </div>
          </div>
        </div>
        <div class="q">
          <button type="button" aria-expanded="false" aria-controls="faq-selling-a4">
            <span class="t">Can I sell more than one card?</span>
            <span class="pm" aria-hidden="true" style="--rot: 0.00deg; --bar: 1.000;"></span>
          </button>
          <div class="a" id="faq-selling-a4" role="region" style="height: 0px;">
            <div>
              <p style="--ao: 0.000;">Yes. Send each card as its own request so every one gets its own reply. Your
                account keeps them all under Sell requests.</p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="faqgroup alt" id="account">
      <div class="intro">
        <h2 class="h2" data-r="" style="transition-delay: 0s;">Your account</h2>
        <p data-r="" style="transition-delay: 0.08s;">Signing in, your orders and the cards you’ve sold.</p>
      </div>
      <div class="acc" id="faq-account" data-r="" style="transition-delay: 0s;">
        <div class="q open">
          <button type="button" aria-expanded="true" aria-controls="faq-account-a0">
            <span class="t">Do I need an account to buy?</span>
            <span class="pm" aria-hidden="true" style="--rot: 180.00deg; --bar: 0.000;"></span>
          </button>
          <div class="a" id="faq-account-a0" role="region" style="height: auto;">
            <div>
              <p style="--ao: 1.000;">Yes. It keeps your orders, receipts and sell requests in one place.</p>
            </div>
          </div>
        </div>
        <div class="q">
          <button type="button" aria-expanded="false" aria-controls="faq-account-a1">
            <span class="t">I’ve forgotten my password</span>
            <span class="pm" aria-hidden="true" style="--rot: 0.00deg; --bar: 1.000;"></span>
          </button>
          <div class="a" id="faq-account-a1" role="region" style="height: 0px;">
            <div>
              <p style="--ao: 0.000;">Pick Forgot password on the sign in page and we email you a link. Follow it, set a
                new one, and you’re back in.</p>
            </div>
          </div>
        </div>
        <div class="q">
          <button type="button" aria-expanded="false" aria-controls="faq-account-a2">
            <span class="t">Can I change my email or address?</span>
            <span class="pm" aria-hidden="true" style="--rot: 0.00deg; --bar: 1.000;"></span>
          </button>
          <div class="a" id="faq-account-a2" role="region" style="height: 0px;">
            <div>
              <p style="--ao: 0.000;">Yes. Open Account details, change what you need and press Update details. Orders
                already on their way keep the details they were sent with.</p>
            </div>
          </div>
        </div>
        <div class="q">
          <button type="button" aria-expanded="false" aria-controls="faq-account-a3">
            <span class="t">Where are my receipts?</span>
            <span class="pm" aria-hidden="true" style="--rot: 0.00deg; --bar: 1.000;"></span>
          </button>
          <div class="a" id="faq-account-a3" role="region" style="height: 0px;">
            <div>
              <p style="--ao: 0.000;">Under Order history in your account. Every order has its receipt next to it, ready
                to download whenever you need it.</p>
            </div>
          </div>
        </div>
        <div class="q">
          <button type="button" aria-expanded="false" aria-controls="faq-account-a4">
            <span class="t">How do I close my account?</span>
            <span class="pm" aria-hidden="true" style="--rot: 0.00deg; --bar: 1.000;"></span>
          </button>
          <div class="a" id="faq-account-a4" role="region" style="height: 0px;">
            <div>
              <p style="--ao: 0.000;">Write to us from the Contact page from the email on the account and we close it
                for you. Your past receipts stay available until then, so download anything you want to keep first.</p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>




  <script>
    
    document.addEventListener('DOMContentLoaded', () => {

      document.querySelectorAll('.acc').forEach(accordion => {

        const items = accordion.querySelectorAll('.q');

        // Close all questions in this accordion
        function closeAll() {
          items.forEach(item => {
            item.classList.remove('open');

            const button = item.querySelector('button');
            const answer = item.querySelector('.a');
            const icon = item.querySelector('.pm');

            button.setAttribute('aria-expanded', 'false');
            answer.style.height = '0px';

            if (icon) {
              icon.style.setProperty('--rot', '0deg');
              icon.style.setProperty('--bar', '1');
            }
          });
        }

        // Open a question
        function openItem(item) {
          const button = item.querySelector('button');
          const answer = item.querySelector('.a');
          const icon = item.querySelector('.pm');

          item.classList.add('open');
          button.setAttribute('aria-expanded', 'true');

          answer.style.height =
            answer.firstElementChild.scrollHeight + 'px';

          if (icon) {
            icon.style.setProperty('--rot', '180deg');
            icon.style.setProperty('--bar', '0');
          }
        }

        // Click event
        items.forEach(item => {
          item.querySelector('button').addEventListener('click', () => {
            const isOpen = item.classList.contains('open');

            closeAll();

            if (!isOpen) {
              openItem(item);
            }
          });
        });

        // First question open by default in each section
        closeAll();

        if (items.length) {
          openItem(items[0]);
        }

      });

    });
  </script>

<?php include 'includes/footer.php'; ?>