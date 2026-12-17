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
  <section class="hero shop-hero">
    <div class="bg ldimg on" style="background-image:url(assets/img/hero-shop.png)"></div>
    <div class="ov"></div>
    <div class="inner">
      <div>
        <h1 class="h1 in" data-r="" style="transition-delay: 0s;">Find the brand they love</h1>
        <p class="lead in" data-r="" style="transition-delay: 0.08s;">Every card under its value. Pick the one they
          love, pick the amount, pay less.</p>
      </div>
      <form class="search in" data-r="" role="search" style="transition-delay: 0s;">
        <input type="search" id="brand-search" placeholder="Search brands" aria-label="Search brands">
        <button class="btn blue" type="submit">Search</button>
      </form>
    </div>
  </section>
 <section class="results empty" id="brands">
  <p class="mono count" aria-live="polite">SHOWING 0</p>
  <div class="grid"></div>
  <div class="noresults show">
    <h2 class="h3">No brands match that</h2>
    <p>Try a shorter name, or clear the search and browse by category instead.</p>
    <button class="btn black" type="button" data-clear="">Clear the search</button>
  </div>
  <nav class="pagination" aria-label="Pages"></nav>
</section>

  <section class="foot new_low_bg">
    <div class="band">
      <div class="media" aria-hidden="true"><video data-film="" muted="" loop="" playsinline="" preload="metadata"
          poster="assets/img/cta-shop.jpg" class="ldimg on">
          <source src="assets/film/cta-shop.mp4" type="video/mp4">
        </video></div>
      <div class="cta">
        <h2 class="h2 in" data-r="" style="transition-delay: 0s;">Got a card you won’t spend?</h2>
        <p class="lead in" data-r="" style="transition-delay: 0.08s;">Tell us the brand and what’s left on it. We reply
          by email with an offer, and the card stays yours until you say yes.</p>
        <div class="row in" data-r="" style="transition-delay: 0.16s;"><a class="btn white" href="sell.html">Sell a gift
            card</a></div>
      </div>
    </div>
  </section>
</main>
<?php include 'includes/footer.php'; ?>

<!-- DROPDOWN JS -->

<script>

(function () {
  "use strict";

  function initSortDropdown() {
    document.querySelectorAll(".sortwrap").forEach(wrap => {
      if (wrap.dataset.sortInit) return;

      const btn = wrap.querySelector(".sortdd");
      const menu = wrap.querySelector(".sortmenu");
      const label = wrap.querySelector(".sortlabel");

      if (!btn || !menu || !label) return;

      wrap.dataset.sortInit = "1";

      function close() {
        menu.classList.remove("open");
        btn.setAttribute("aria-expanded", "false");
      }

      // Open / close dropdown
      btn.addEventListener("click", function (e) {
        e.preventDefault();
        e.stopPropagation();

        const isOpen = menu.classList.contains("open");

        document.querySelectorAll(".sortwrap").forEach(otherWrap => {
          otherWrap.querySelector(".sortmenu")?.classList.remove("open");
          otherWrap.querySelector(".sortdd")?.setAttribute(
            "aria-expanded",
            "false"
          );
        });

        if (!isOpen) {
          menu.classList.add("open");
          btn.setAttribute("aria-expanded", "true");
        }
      });

      // Select sorting option
      menu.addEventListener("click", function (e) {
        const option = e.target.closest("[data-sort]");
        if (!option) return;

        menu.querySelectorAll("[data-sort]").forEach(item => {
          item.classList.toggle("on", item === option);
        });

        label.textContent = option.textContent.trim();

        const selectedSort = option.dataset.sort;

        close();

        // Notify category filter JS
        wrap.dispatchEvent(new CustomEvent("sort:change", {
          bubbles: true,
          detail: {
            sort: selectedSort
          }
        }));
      });

      // Close on outside click
      document.addEventListener("click", function (e) {
        if (!wrap.contains(e.target)) {
          close();
        }
      });

      // Close on Escape
      document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
          close();
        }
      });
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initSortDropdown);
  } else {
    initSortDropdown();
  }
})();

</script>

<!-- MORE FILTER JS -->
<script>

  
(function () {
  "use strict";

  function initCategoryFilters() {
    const section = document.querySelector("#categories");
    if (!section || section.dataset.filterInit) return;

    const cats = section.querySelector(".cats");
    const moreBtn = cats?.querySelector("[data-more]");
    const select = section.querySelector("#cat-select");
    const sortWrap = section.querySelector(".sortwrap");

    if (!cats) return;

    const cards = [...document.querySelectorAll(".bcard")];
    const cardParent = cards[0]?.parentElement;

    if (!cardParent) return;

    section.dataset.filterInit = "1";

    // Preserve original popularity order
    const popularOrder = new Map(
      cards.map((card, index) => [card, index])
    );

    let activeCategory = "";
    let activeSort = "popular";

    // --------------------------------
    // MORE / LESS CATEGORY FILTERS
    // --------------------------------

    const visibleCategories = new Set(
      [...cats.querySelectorAll("[data-cat]")]
        .map(btn => btn.dataset.cat)
    );

    if (moreBtn && select) {
      [...select.options].forEach(option => {
        const value = option.value;

        if (!value || visibleCategories.has(value)) return;

        const chip = document.createElement("button");
        chip.type = "button";
        chip.className = "chip extra";
        chip.dataset.cat = value;
        chip.textContent = option.textContent.trim();

        cats.insertBefore(chip, moreBtn);
      });

      // Initial collapsed state
      cats.classList.remove("expanded");
      moreBtn.textContent = "More";
      moreBtn.setAttribute("aria-expanded", "false");

      moreBtn.addEventListener("click", function (e) {
        e.preventDefault();

        const expanded = cats.classList.toggle("expanded");

        moreBtn.textContent = expanded ? "Less" : "More";
        moreBtn.setAttribute("aria-expanded", String(expanded));
      });
    }

    // --------------------------------
    // FILTER + SORT CARDS
    // --------------------------------

    function filterAndSort() {
      const allCards = [...cardParent.querySelectorAll(".bcard")];

      allCards.forEach(card => {
        const category =
          card.querySelector(".meta")?.textContent.trim() || "";

        const matches =
          !activeCategory ||
          category.toLowerCase() === activeCategory.toLowerCase();

        card.hidden = !matches;
      });

      const sorted = allCards.slice();

      if (activeSort === "az") {
        sorted.sort((a, b) =>
          (a.querySelector(".nm")?.textContent.trim() || "")
            .localeCompare(
              b.querySelector(".nm")?.textContent.trim() || ""
            )
        );
      } else if (activeSort === "za") {
        sorted.sort((a, b) =>
          (b.querySelector(".nm")?.textContent.trim() || "")
            .localeCompare(
              a.querySelector(".nm")?.textContent.trim() || ""
            )
        );
      } else {
        sorted.sort((a, b) =>
          (popularOrder.get(a) ?? 0) -
          (popularOrder.get(b) ?? 0)
        );
      }

      sorted.forEach(card => cardParent.appendChild(card));
    }

    // --------------------------------
    // CATEGORY CHIP CLICK
    // --------------------------------

    cats.addEventListener("click", function (e) {
      const chip = e.target.closest("[data-cat]");
      if (!chip) return;

      activeCategory = chip.dataset.cat;

      cats.querySelectorAll("[data-cat]").forEach(item => {
        item.classList.toggle("on", item === chip);
      });

      if (select) {
        select.value = activeCategory;

        const value = section.querySelector(
          ".catselect [data-value]"
        );

        if (value) {
          value.textContent =
            select.options[select.selectedIndex]?.textContent || "All";
        }

        // Keep custom dropdown selection in sync
        const listbox = section.querySelector(".catselect .lb");

        if (listbox) {
          listbox.querySelectorAll("[role='option']").forEach(item => {
            const index = Number(item.dataset.i);
            item.setAttribute(
              "aria-selected",
              String(select.options[index]?.value === activeCategory)
            );
            item.classList.toggle(
              "hl",
              select.options[index]?.value === activeCategory
            );
          });
        }
      }

      filterAndSort();
    });

    // --------------------------------
    // CATEGORY SELECT CHANGE
    // --------------------------------

    if (select) {
      select.addEventListener("change", function () {
        activeCategory = select.value;

        cats.querySelectorAll("[data-cat]").forEach(item => {
          item.classList.toggle(
            "on",
            item.dataset.cat === activeCategory
          );
        });

        filterAndSort();
      });
    }

    // --------------------------------
    // SORT DROPDOWN EVENT
    // --------------------------------

    if (sortWrap) {
      sortWrap.addEventListener("sort:change", function (e) {
        activeSort = e.detail.sort;
        filterAndSort();
      });
    }

    filterAndSort();
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initCategoryFilters);
  } else {
    initCategoryFilters();
  }
})();


</script>

<!-- SEARCH FILTER -->

<script>

(function () {
  "use strict";

  function initBrandSearch() {
    const form = document.querySelector(".search.in");
    const input = document.querySelector("#brand-search");

    if (!form || !input || form.dataset.searchInit) return;

    form.dataset.searchInit = "1";

    function searchBrands() {
      const query = input.value.trim().toLowerCase();

      const cards = document.querySelectorAll(".bcard");

      cards.forEach(card => {
        const brandName =
          card.querySelector(".nm")?.textContent.trim().toLowerCase() || "";

        const category =
          card.querySelector(".meta")?.textContent.trim().toLowerCase() || "";

        const matchesSearch =
          !query ||
          brandName.includes(query) ||
          category.includes(query);

        // Preserve the category filter's hidden state
        const matchesCategory =
          !card.hidden || card.dataset.searchWasVisible === "true";

        card.dataset.searchMatch = String(matchesSearch);

        card.hidden = !matchesSearch || card.dataset.categoryHidden === "true";
      });
    }

    // Search while typing
    input.addEventListener("input", searchBrands);

    // Search button
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      searchBrands();
    });
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initBrandSearch);
  } else {
    initBrandSearch();
  }
})();

</script>