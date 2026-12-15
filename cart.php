<?php include 'includes/header.php'; ?>
<main class="page">
  <section class="hero shop-hero">
    <div class="bg ldimg on" style="background-image:url(assets/img/hero-shop.png)"></div>
    <div class="ov"></div>
    <div class="inner">
      <div>
        <h1 class="h1 in" data-r="" style="transition-delay: 0s;">Find the brand they love</h1>
        <p class="lead in" data-r="" style="transition-delay: 0.08s;">Every card under its value. Pick the one they love, pick the amount, pay less.</p>
      </div>
      <form class="search in" data-r="" role="search" style="transition-delay: 0s;">
        <input type="search" id="brand-search" placeholder="Search brands" aria-label="Search brands">
        <button class="btn blue" type="submit">Search</button>
      </form>
    </div>
  </section>
  <section class="filters" id="categories">
    <div class="cats" role="group" aria-label="Categories">
      <button class="chip on" data-cat="">All</button>
      <button class="chip" data-cat="Fashion">Fashion</button>
      <button class="chip" data-cat="Food and Drink">Food and drink</button>
      <button class="chip" data-cat="Health and Beauty">Health and beauty</button>
      <button class="chip" data-cat="Technology and Electrical">Tech</button>
      <button class="chip" data-cat="Sports, Fitness and Outdoors">Sports and fitness</button>
      <button class="chip" data-cat="Restaurants, Takeaways and Bars">Restaurants</button>
      <button class="chip" data-more="">More</button>
    </div>
    <div class="field select catselect">
      <div class="box" tabindex="0" role="combobox" aria-haspopup="listbox" aria-expanded="false" style="position: relative;">
        <div class="copy">
          <label for="cat-select">Category</label>
          <span data-value="" class="val">All</span>
        </div>
        <img class="chev" src="assets/img/chevron-field.svg" alt="" width="16" height="16">
        <select id="cat-select" tabindex="-1" style="position: absolute; opacity: 0; pointer-events: none;">
          <option value="">All</option>
          <option value="Fashion">Fashion</option>
          <option value="Food and Drink">Food and drink</option>
          <option value="General">General</option>
          <option value="Gifts and Occasions">Gifts and occasions</option>
          <option value="Health and Beauty">Health and beauty</option>
          <option value="Home and Garden">Home and garden</option>
          <option value="Kids, Babies and Toys">Kids, babies and toys</option>
          <option value="Leisure">Leisure</option>
          <option value="Music, Books, Games and Movies">Music, books, games and movies</option>
          <option value="Restaurants, Takeaways and Bars">Restaurants</option>
          <option value="Sports, Fitness and Outdoors">Sports and fitness</option>
          <option value="Technology and Electrical">Tech</option>
          <option value="Travel">Travel</option>
        </select>
        <div class="lb" role="listbox">
          <div role="option" data-i="0" aria-selected="true" class="hl">All</div>
        </div>
      </div>
    </div>
    <div class="sortwrap">
      <button class="sortdd" aria-haspopup="listbox" aria-expanded="false">
        <span>Sort: <b class="sortlabel">Most popular</b>
        </span>
        <img src="assets/img/chevron-down.svg" alt="" width="12" height="12" style="filter:invert(1) brightness(0)">
      </button>
      <div class="sortmenu" role="listbox">
        <button data-sort="popular" class="on">Most popular</button>
        <button data-sort="az">A to Z</button>
        <button data-sort="za">Z to A</button>
      </div>
    </div>
  </section>
  <section class="results" id="brands">
    <p class="mono count" aria-live="polite">SHOWING 12</p>
    <div class="grid">
      <a class="bcard" href="gift-card.html?brand=BB007">
        <span class="art">
          <span class="off">Up to 19% off</span>
          <span class="gc logo" style="--bg: #232f3e; --ink: #fff;">
            <i class="edge"></i>
            <span class="lg img">
              <img src="assets/img/amazon-wordmark.png" alt="" width="120" height="36" loading="lazy" data-ld="1" class="ldimg on">
            </span>
            <span class="k">Gift card</span>
            <span class="by">bluebargainbox</span>
          </span>
        </span>
        <span class="head">
          <span>
            <span class="nm">Amazon</span>
            <span class="meta" style="display:block">General</span>
          </span>
          <span class="arrow">
            <img src="assets/img/arrow-right.svg" alt="" width="16" height="16">
          </span>
        </span>
        <span class="amts">
          <span>$60</span>
          <span>€50</span>
          <span>€60</span>
          <span>More</span>
        </span>
      </a>
      <a class="bcard" href="gift-card.html?brand=BB011">
        <span class="art">
          <span class="off">Up to 19% off</span>
          <span class="gc logo" style="--bg: #f5f5f7; --ink: #0f0d0b;">
            <i class="edge"></i>
            <span class="lg sq">
              <img src="assets/img/apple-logo.svg" alt="" width="120" height="36" loading="lazy" data-ld="1" class="ldimg on">
            </span>
            <span class="k">Gift card</span>
            <span class="by">bluebargainbox</span>
          </span>
        </span>
        <span class="head">
          <span>
            <span class="nm">Apple</span>
            <span class="meta" style="display:block">Tech</span>
          </span>
          <span class="arrow">
            <img src="assets/img/arrow-right.svg" alt="" width="16" height="16">
          </span>
        </span>
        <span class="amts">
          <span>€50</span>
          <span>€75</span>
          <span>€80</span>
          <span>More</span>
        </span>
      </a>
      <a class="bcard" href="gift-card.html?brand=BB179">
        <span class="art">
          <span class="off">Up to 18% off</span>
          <span class="gc logo" style="--bg: #0a2240; --ink: #fff;">
            <i class="edge"></i>
            <span class="lg word">Ralph Lauren</span>
            <span class="k">Gift card</span>
            <span class="by">bluebargainbox</span>
          </span>
        </span>
        <span class="head">
          <span>
            <span class="nm">Ralph Lauren</span>
            <span class="meta" style="display:block">Fashion</span>
          </span>
          <span class="arrow">
            <img src="assets/img/arrow-right.svg" alt="" width="16" height="16">
          </span>
        </span>
        <span class="amts">
          <span>€50</span>
          <span>€75</span>
          <span>€150</span>
          <span>More</span>
        </span>
      </a>
      <a class="bcard" href="gift-card.html?brand=BB042">
        <span class="art">
          <span class="off">Up to 19% off</span>
          <span class="gc logo" style="--bg: #e8d3cb; --ink: #5a1e2a;">
            <i class="edge"></i>
            <span class="lg word" style="font-style: italic;">Charlotte Tilbury</span>
            <span class="k">Gift card</span>
            <span class="by">bluebargainbox</span>
          </span>
        </span>
        <span class="head">
          <span>
            <span class="nm">Charlotte Tilbury</span>
            <span class="meta" style="display:block">Health and beauty</span>
          </span>
          <span class="arrow">
            <img src="assets/img/arrow-right.svg" alt="" width="16" height="16">
          </span>
        </span>
        <span class="amts">
          <span>£90</span>
          <span>£100</span>
          <span>£250</span>
          <span>More</span>
        </span>
      </a>
      <a class="bcard" href="gift-card.html?brand=BB143">
        <span class="art">
          <span class="off">Up to 18% off</span>
          <span class="gc logo" style="--bg: #0d3b2e; --ink: #fff;">
            <i class="edge"></i>
            <span class="lg word" style="font-weight: 700;">M&amp;S</span>
            <span class="k">Gift card</span>
            <span class="by">bluebargainbox</span>
          </span>
        </span>
        <span class="head">
          <span>
            <span class="nm">M&amp;S</span>
            <span class="meta" style="display:block">Food and drink</span>
          </span>
          <span class="arrow">
            <img src="assets/img/arrow-right.svg" alt="" width="16" height="16">
          </span>
        </span>
        <span class="amts">
          <span>£15</span>
          <span>£25</span>
          <span>£30</span>
          <span>More</span>
        </span>
      </a>
      <a class="bcard" href="gift-card.html?brand=BB233">
        <span class="art">
          <span class="off">Up to 20% off</span>
          <span class="gc logo" style="--bg: #1d1d1d; --ink: #fff;">
            <i class="edge"></i>
            <span class="lg sq">
              <img src="assets/img/ua-logo.svg" alt="" width="120" height="36" loading="lazy" data-ld="1" class="ldimg on">
            </span>
            <span class="k">Gift card</span>
            <span class="by">bluebargainbox</span>
          </span>
        </span>
        <span class="head">
          <span>
            <span class="nm">Under Armour</span>
            <span class="meta" style="display:block">Sports and fitness</span>
          </span>
          <span class="arrow">
            <img src="assets/img/arrow-right.svg" alt="" width="16" height="16">
          </span>
        </span>
        <span class="amts">
          <span>$20</span>
          <span>$30</span>
          <span>$50</span>
          <span>More</span>
        </span>
      </a>
      <a class="bcard" href="gift-card.html?brand=BB157">
        <span class="art">
          <span class="off">Up to 11% off</span>
          <span class="gc logo" style="--bg: #111111; --ink: #fff;">
            <i class="edge"></i>
            <span class="lg sq">
              <img src="assets/img/nike-logo.svg" alt="" width="120" height="36" loading="lazy" data-ld="1" class="ldimg on">
            </span>
            <span class="k">Gift card</span>
            <span class="by">bluebargainbox</span>
          </span>
        </span>
        <span class="head">
          <span>
            <span class="nm">Nike</span>
            <span class="meta" style="display:block">Sports and fitness</span>
          </span>
          <span class="arrow">
            <img src="assets/img/arrow-right.svg" alt="" width="16" height="16">
          </span>
        </span>
        <span class="amts">
          <span>€25</span>
          <span>€50</span>
          <span>€100</span>
        </span>
      </a>
      <a class="bcard" href="gift-card.html?brand=BB164">
        <span class="art">
          <span class="off">Up to 18% off</span>
          <span class="gc logo" style="--bg: #f3d9d6; --ink: #1d1d1d;">
            <i class="edge"></i>
            <span class="lg sq">
              <img src="assets/img/pandora-logo.svg" alt="" width="120" height="36" loading="lazy" data-ld="1" class="ldimg on">
            </span>
            <span class="k">Gift card</span>
            <span class="by">bluebargainbox</span>
          </span>
        </span>
        <span class="head">
          <span>
            <span class="nm">Pandora</span>
            <span class="meta" style="display:block">Gifts and occasions</span>
          </span>
          <span class="arrow">
            <img src="assets/img/arrow-right.svg" alt="" width="16" height="16">
          </span>
        </span>
        <span class="amts">
          <span>$25</span>
          <span>$50</span>
          <span>$75</span>
          <span>More</span>
        </span>
      </a>
      <a class="bcard" href="gift-card.html?brand=BB156">
        <span class="art">
          <span class="off">Up to 16% off</span>
          <span class="gc logo" style="--bg: #0f0d0b; --ink: #fff;">
            <i class="edge"></i>
            <span class="lg word" style="font-weight: 300;">next</span>
            <span class="k">Gift card</span>
            <span class="by">bluebargainbox</span>
          </span>
        </span>
        <span class="head">
          <span>
            <span class="nm">Next</span>
            <span class="meta" style="display:block">Fashion</span>
          </span>
          <span class="arrow">
            <img src="assets/img/arrow-right.svg" alt="" width="16" height="16">
          </span>
        </span>
        <span class="amts">
          <span>£40</span>
          <span>£60</span>
          <span>£80</span>
        </span>
      </a>
      <a class="bcard" href="gift-card.html?brand=BB053">
        <span class="art">
          <span class="off">Up to 18% off</span>
          <span class="gc logo" style="--bg: #6d1f37; --ink: #fff;">
            <i class="edge"></i>
            <span class="lg word" style="font-weight: 700; letter-spacing: 0.08em;">COSTA</span>
            <span class="k">Gift card</span>
            <span class="by">bluebargainbox</span>
          </span>
        </span>
        <span class="head">
          <span>
            <span class="nm">Costa</span>
            <span class="meta" style="display:block">Food and drink</span>
          </span>
          <span class="arrow">
            <img src="assets/img/arrow-right.svg" alt="" width="16" height="16">
          </span>
        </span>
        <span class="amts">
          <span>£10</span>
          <span>£15</span>
          <span>£20</span>
        </span>
      </a>
      <a class="bcard" href="gift-card.html?brand=BB107">
        <span class="art">
          <span class="off">Up to 15% off</span>
          <span class="gc logo" style="--bg: #f3efe6; --ink: #111111;">
            <i class="edge"></i>
            <span class="lg word">Jo Malone London</span>
            <span class="k">Gift card</span>
            <span class="by">bluebargainbox</span>
          </span>
        </span>
        <span class="head">
          <span>
            <span class="nm">Jo Malone</span>
            <span class="meta" style="display:block">Health and beauty</span>
          </span>
          <span class="arrow">
            <img src="assets/img/arrow-right.svg" alt="" width="16" height="16">
          </span>
        </span>
        <span class="amts">
          <span>£40</span>
        </span>
      </a>
      <a class="bcard" href="gift-card.html?brand=BB108">
        <span class="art">
          <span class="off">Up to 9% off</span>
          <span class="gc logo" style="--bg: #f1f1ee; --ink: #111111;">
            <i class="edge"></i>
            <span class="lg word" style="font-weight: 600; letter-spacing: 0.06em;">JOHN LEWIS</span>
            <span class="k">Gift card</span>
            <span class="by">bluebargainbox</span>
          </span>
        </span>
        <span class="head">
          <span>
            <span class="nm">John Lewis</span>
            <span class="meta" style="display:block">Fashion</span>
          </span>
          <span class="arrow">
            <img src="assets/img/arrow-right.svg" alt="" width="16" height="16">
          </span>
        </span>
        <span class="amts">
          <span>£30</span>
          <span>£50</span>
          <span>£60</span>
        </span>
      </a>
    </div>
    <div class="noresults">
      <h2 class="h3">No brands match that</h2>
      <p>Try a shorter name, or clear the search and browse by category instead.</p>
      <button class="btn black" type="button" data-clear="">Clear the search</button>
    </div>
    <nav class="pagination" aria-label="Pages">
      <button class="pg on" data-page="1">1</button>
      <button class="pg" data-page="2">2</button>
      <span class="pg gap">…</span>
      <button class="pg" data-page="20">20</button>
      <button class="pg" data-page="2">Next</button>
    </nav>
  </section>
</main>
<?php include 'includes/footer.php'; ?>
