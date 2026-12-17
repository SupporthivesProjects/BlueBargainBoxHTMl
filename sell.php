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
  <section class="sell-hero">
    <div class="bg" style="background-image:url(assets/img/hero-sell.png)"></div>
    <div class="ov"></div>
    <div class="inner">
      <p class="mono" data-r>Sell a gift card</p>
      <h1 class="h1" data-r>Turn a spare gift card into cash</h1>
      <p class="lead" data-r>Tell us the brand and what&rsquo;s left on it. We reply by email with our offer. The card
        is yours until you say yes.</p>
      <div class="row" data-r>
        <a class="btn white" href="#sell-form">Get my cash offer</a>
        <a class="btn gd" href="#how-selling-works">How it works</a>
      </div>
    </div>
  </section>

  <section class="sell-steps" id="how-selling-works">
    <div class="container p-0 sell-steps">
      <div class="top">
        <h2 class="h2" data-r>Drawer to bank in four steps</h2>
        <p class="lead" data-r>No fees to ask, and you decide whether to take our offer.</p>
      </div>
      <div class="row">
        <div class="stepcard" data-r>
          <p class="mono">01</p><b>Submit your card</b>
          <p>Pick the brand and the currency, then tell us what&rsquo;s left on it.</p>
        </div>
        <div class="stepcard" data-r>
          <p class="mono">02</p><b>Get a cash offer</b>
          <p>We reply by email with our offer for your card, and what we based it on.</p>
        </div>
        <div class="stepcard" data-r>
          <p class="mono">03</p><b>Say yes by email</b>
          <p>Say yes and send the card details. We check the balance.</p>
        </div>
        <div class="stepcard" data-r>
          <p class="mono">04</p><b>Get paid</b>
          <p>Once it checks out, we pay you.</p>
        </div>
      </div>
      <p class="foot" data-r>More questions? They&rsquo;re answered on the <a href="faq.html"
          style="text-decoration:underline;text-underline-offset:3px">FAQ page</a>.</p>
    </div>

  </section>

  <section class="sell-form" id="sell-form">
    <form class="form" id="sl-form" novalidate>
      <div data-r>
        <h2>Tell us about your card</h2>
        <p class="sub" style="margin-top:12px">We&rsquo;ll email you our cash offer. Nothing is sold until you say yes.
        </p>
      </div>
      <div class="frow" data-r>
        <div class="field">
          <div class="box">
            <div class="copy"><label for="sl-name">Your name</label><input id="sl-name" type="text"
                placeholder="John Smith" autocomplete="name"></div>
          </div>
          <p class="msg">Check this and try again.</p>
        </div>
        <div class="field">
          <div class="box">
            <div class="copy"><label for="sl-email">Your email</label><input id="sl-email" type="email"
                placeholder="john@example.com" autocomplete="email"></div>
          </div>
          <p class="msg">Check this and try again.</p>
        </div>
      </div>
      <div class="frow" data-r>
        <div class="field select">
          <div class="box" tabindex="0" role="combobox" aria-haspopup="listbox" style="position: relative;"
            aria-expanded="false">
            <div class="copy"><label for="sl-brand">Brand</label><span data-value="" class="val">Amazon</span></div>
            <img class="chev" src="assets/img/chevron-field.svg" alt="" width="16" height="16">
            <select id="sl-brand" tabindex="-1" style="position: absolute; opacity: 0; pointer-events: none;">
              <option value="11 Degrees">11 Degrees</option>
              <option value="Adidas">Adidas</option>
              <option value="Aesop">Aesop</option>
              <option value="Alex and Ani">Alex and Ani</option>
              <option value="Ally Fashion">Ally Fashion</option>
              <option value="Amara">Amara</option>
              <option value="Amazon">Amazon</option>
              <option value="American Golf">American Golf</option>
              <option value="Annie Haak">Annie Haak</option>
              <option value="Anthropologie">Anthropologie</option>
              <option value="Apple">Apple</option>
              <option value="Argos">Argos</option>
              <option value="Ark Skincare">Ark Skincare</option>
              <option value="ASOS EU">ASOS EU</option>
              <option value="ASOS US">ASOS US</option>
              <option value="Bags of Love">Bags of Love</option>
              <option value="Bahama Breeze">Bahama Breeze</option>
              <option value="Bailey Nelson">Bailey Nelson</option>
              <option value="Bath and Body Works">Bath and Body Works</option>
              <option value="Beauty Bay">Beauty Bay</option>
              <option value="Belk">Belk</option>
              <option value="Bellame">Bellame</option>
              <option value="Bershka">Bershka</option>
              <option value="Best Buy">Best Buy</option>
              <option value="Biofresh Skincare">Biofresh Skincare</option>
              <option value="BJ's Restaurant">BJ's Restaurant</option>
              <option value="Boden GB">Boden GB</option>
              <option value="Boden US">Boden US</option>
              <option value="Boston Market">Boston Market</option>
              <option value="Brandy Melville">Brandy Melville</option>
              <option value="Breda Watch">Breda Watch</option>
              <option value="Brown Thomas">Brown Thomas</option>
              <option value="Buca di Beppo">Buca di Beppo</option>
              <option value="Buffalo Wild Wings">Buffalo Wild Wings</option>
              <option value="Bunnings">Bunnings</option>
              <option value="Burton Menswear">Burton Menswear</option>
              <option value="Butlers Chocolates">Butlers Chocolates</option>
              <option value="California Pizza Kitchen">California Pizza Kitchen</option>
              <option value="Case Company">Case Company</option>
              <option value="Century 21">Century 21</option>
              <option value="Chaco">Chaco</option>
              <option value="Charlotte Tilbury">Charlotte Tilbury</option>
              <option value="Chili's">Chili's</option>
              <option value="Chipotle">Chipotle</option>
              <option value="Chuck E. Cheese">Chuck E. Cheese</option>
              <option value="Claire's Accessories">Claire's Accessories</option>
              <option value="Clarins">Clarins</option>
              <option value="Clinique">Clinique</option>
              <option value="Cloud 10 Beauty">Cloud 10 Beauty</option>
              <option value="Cold Stone Creamery">Cold Stone Creamery</option>
              <option value="Context Skin">Context Skin</option>
              <option value="Cosmetics Online">Cosmetics Online</option>
              <option value="Costa">Costa</option>
              <option value="Cotton On">Cotton On</option>
              <option value="Cracker Barrel">Cracker Barrel</option>
              <option value="Cuffed">Cuffed</option>
              <option value="Culture Kings">Culture Kings</option>
              <option value="CurrentBody">CurrentBody</option>
              <option value="David Jones">David Jones</option>
              <option value="DoorDash">DoorDash</option>
              <option value="Dotti">Dotti</option>
              <option value="Dr. Brandt">Dr. Brandt</option>
              <option value="Drummond Golf">Drummond Golf</option>
              <option value="Duluth Trading">Duluth Trading</option>
              <option value="Dusk">Dusk</option>
              <option value="DXL">DXL</option>
              <option value="e.l.f. Cosmetics">e.l.f. Cosmetics</option>
              <option value="Eataly">Eataly</option>
              <option value="EJ Menswear">EJ Menswear</option>
              <option value="Elemis">Elemis</option>
              <option value="Ernest Jones">Ernest Jones</option>
              <option value="Ever Pretty">Ever Pretty</option>
              <option value="Famous Footwear">Famous Footwear</option>
              <option value="Feelunique">Feelunique</option>
              <option value="Femme Luxe">Femme Luxe</option>
              <option value="Figleaves">Figleaves</option>
              <option value="First Watch">First Watch</option>
              <option value="Five Guys">Five Guys</option>
              <option value="FKN Gym Wear">FKN Gym Wear</option>
              <option value="Floralistic">Floralistic</option>
              <option value="Follain">Follain</option>
              <option value="Football America">Football America</option>
              <option value="Forever 21">Forever 21</option>
              <option value="Fossil">Fossil</option>
              <option value="French Connection">French Connection</option>
              <option value="GameStop">GameStop</option>
              <option value="Garage Clothing">Garage Clothing</option>
              <option value="GiftRocket">GiftRocket</option>
              <option value="Go-To Skincare">Go-To Skincare</option>
              <option value="Gym Plus Coffee">Gym Plus Coffee</option>
              <option value="Gymshark">Gymshark</option>
              <option value="H.Samuel">H.Samuel</option>
              <option value="H&amp;M">H&amp;M</option>
              <option value="Halfords">Halfords</option>
              <option value="Hard Rock Cafe">Hard Rock Cafe</option>
              <option value="Harley Davidson">Harley Davidson</option>
              <option value="Home Goods">Home Goods</option>
              <option value="Huckberry">Huckberry</option>
              <option value="Huh Bags">Huh Bags</option>
              <option value="Hunter Boots">Hunter Boots</option>
              <option value="IKEA EU">IKEA EU</option>
              <option value="IKEA US">IKEA US</option>
              <option value="iTunes">iTunes</option>
              <option value="Jamba Juice">Jamba Juice</option>
              <option value="JD Sports">JD Sports</option>
              <option value="Jersey Mike's">Jersey Mike's</option>
              <option value="Jo Malone">Jo Malone</option>
              <option value="John Lewis">John Lewis</option>
              <option value="JoJo Maman Bébé">JoJo Maman Bébé</option>
              <option value="Jones">Jones</option>
              <option value="Jouer Cosmetics">Jouer Cosmetics</option>
              <option value="Joy The Store">Joy The Store</option>
              <option value="Just Eat">Just Eat</option>
              <option value="Kate Somerville">Kate Somerville</option>
              <option value="Kate Spade">Kate Spade</option>
              <option value="Kathmandu">Kathmandu</option>
              <option value="Katin">Katin</option>
              <option value="Kay Jewelers">Kay Jewelers</option>
              <option value="Keen Footwear">Keen Footwear</option>
              <option value="Kendra Scott">Kendra Scott</option>
              <option value="Kiehl's">Kiehl's</option>
              <option value="Kinvara Skincare">Kinvara Skincare</option>
              <option value="KKW Beauty">KKW Beauty</option>
              <option value="KKW Fragrance">KKW Fragrance</option>
              <option value="KVD Vegan Beauty">KVD Vegan Beauty</option>
              <option value="Kylie Cosmetics">Kylie Cosmetics</option>
              <option value="Kylie Skin">Kylie Skin</option>
              <option value="L'Occitane">L'Occitane</option>
              <option value="La Mer">La Mer</option>
              <option value="Lancome">Lancome</option>
              <option value="Landry's Seafood">Landry's Seafood</option>
              <option value="LEGO">LEGO</option>
              <option value="Levi's">Levi's</option>
              <option value="Life Style Sports">Life Style Sports</option>
              <option value="Lookfantastic">Lookfantastic</option>
              <option value="Lorna Jane">Lorna Jane</option>
              <option value="Love Luxe">Love Luxe</option>
              <option value="Lovisa">Lovisa</option>
              <option value="lululemon">lululemon</option>
              <option value="Lush">Lush</option>
              <option value="Luxe and Hardy">Luxe and Hardy</option>
              <option value="Luxe Underwear">Luxe Underwear</option>
              <option value="M&amp;S">M&amp;S</option>
              <option value="MAC">MAC</option>
              <option value="Mario Badescu">Mario Badescu</option>
              <option value="Marriott">Marriott</option>
              <option value="Mastermind Toys">Mastermind Toys</option>
              <option value="Matalan">Matalan</option>
              <option value="Maui Jim">Maui Jim</option>
              <option value="Melbourne Watch">Melbourne Watch</option>
              <option value="Mima Kids">Mima Kids</option>
              <option value="Moon Magic">Moon Magic</option>
              <option value="Neptune">Neptune</option>
              <option value="New Balance">New Balance</option>
              <option value="New Look">New Look</option>
              <option value="Next">Next</option>
              <option value="Nike">Nike</option>
              <option value="Nordstrom">Nordstrom</option>
              <option value="O'Neills">O'Neills</option>
              <option value="Olive Garden">Olive Garden</option>
              <option value="Oliver Bonas">Oliver Bonas</option>
              <option value="Omega Sports">Omega Sports</option>
              <option value="Origins">Origins</option>
              <option value="Pandora">Pandora</option>
              <option value="Panera Bread">Panera Bread</option>
              <option value="Paul Valentine">Paul Valentine</option>
              <option value="Peet's Coffee">Peet's Coffee</option>
              <option value="Perfume Direct">Perfume Direct</option>
              <option value="Peter Alexander">Peter Alexander</option>
              <option value="Peter Millar">Peter Millar</option>
              <option value="Pillow Talk">Pillow Talk</option>
              <option value="Priceline">Priceline</option>
              <option value="Primary">Primary</option>
              <option value="Protein World">Protein World</option>
              <option value="QED Skincare">QED Skincare</option>
              <option value="Quay Australia">Quay Australia</option>
              <option value="Rae Feather">Rae Feather</option>
              <option value="Rains">Rains</option>
              <option value="Ralph Lauren">Ralph Lauren</option>
              <option value="Ray-Ban">Ray-Ban</option>
              <option value="Red Balloon">Red Balloon</option>
              <option value="Red Lobster">Red Lobster</option>
              <option value="Redbubble">Redbubble</option>
              <option value="Reebok">Reebok</option>
              <option value="River Island">River Island</option>
              <option value="Rogue Australia">Rogue Australia</option>
              <option value="Roots">Roots</option>
              <option value="Roxy Australia">Roxy Australia</option>
              <option value="Rubio's">Rubio's</option>
              <option value="Ryderwear">Ryderwear</option>
              <option value="Sabo Skirt">Sabo Skirt</option>
              <option value="Samsonite">Samsonite</option>
              <option value="Sarah Wells">Sarah Wells</option>
              <option value="Scout Bags">Scout Bags</option>
              <option value="Sea Bags">Sea Bags</option>
              <option value="Sea Shepherd">Sea Shepherd</option>
              <option value="Seed Heritage">Seed Heritage</option>
              <option value="Sephora AU">Sephora AU</option>
              <option value="Sephora US">Sephora US</option>
              <option value="Shein">Shein</option>
              <option value="Snow and Rock">Snow and Rock</option>
              <option value="Snowy's Outdoor">Snowy's Outdoor</option>
              <option value="Soko Glam">Soko Glam</option>
              <option value="Sole Society">Sole Society</option>
              <option value="Spotlight">Spotlight</option>
              <option value="Starbucks UK">Starbucks UK</option>
              <option value="Starbucks US">Starbucks US</option>
              <option value="Steak n Shake">Steak n Shake</option>
              <option value="Sunglass Hut">Sunglass Hut</option>
              <option value="Superdown">Superdown</option>
              <option value="Superga">Superga</option>
              <option value="Sweaty Bands">Sweaty Bands</option>
              <option value="Sydney Tools">Sydney Tools</option>
              <option value="Tarte Cosmetics">Tarte Cosmetics</option>
              <option value="Texas Roadhouse">Texas Roadhouse</option>
              <option value="TGI Fridays">TGI Fridays</option>
              <option value="The Cheesecake Factory">The Cheesecake Factory</option>
              <option value="The Couture Club">The Couture Club</option>
              <option value="The Fragrance Shop">The Fragrance Shop</option>
              <option value="The Hippy Clothing Co">The Hippy Clothing Co</option>
              <option value="The Horse">The Horse</option>
              <option value="The Perfume Shop">The Perfume Shop</option>
              <option value="The Reformation">The Reformation</option>
              <option value="The Skin Nerd">The Skin Nerd</option>
              <option value="The Skincare Company">The Skincare Company</option>
              <option value="TK Maxx">TK Maxx</option>
              <option value="Tommy Hilfiger">Tommy Hilfiger</option>
              <option value="Toms">Toms</option>
              <option value="Topman">Topman</option>
              <option value="Topshop">Topshop</option>
              <option value="Toys R Us">Toys R Us</option>
              <option value="Uber Eats">Uber Eats</option>
              <option value="Under Armour">Under Armour</option>
              <option value="Uno Pizzeria">Uno Pizzeria</option>
              <option value="Urban Outfitters">Urban Outfitters</option>
              <option value="Vans">Vans</option>
              <option value="Vera Bradley">Vera Bradley</option>
              <option value="Victoria's Secret">Victoria's Secret</option>
              <option value="Vivienne Westwood">Vivienne Westwood</option>
              <option value="Voila Watches">Voila Watches</option>
            </select>
            <div class="lb" role="listbox"></div>
          </div>
        </div>
        <div class="field select">
          <div class="box">
            <div class="copy"><label for="sl-cur">Card currency</label><span data-value class="val"></span></div>
            <img class="chev" src="assets/img/chevron-field.svg" alt="" width="16" height="16">
            <select id="sl-cur">
              <option value="GBP" selected>GBP &pound;</option>
              <option value="USD">USD $</option>
              <option value="EUR">EUR &euro;</option>
              <option value="AUD">AUD $</option>
            </select>
          </div>
        </div>
      </div>
      <div class="frow" data-r>
        <div class="field">
          <div class="box">
            <div class="copy"><label for="sl-balance">Card balance</label><input id="sl-balance" type="text"
                inputmode="decimal" placeholder="&pound;50.00"></div>
          </div>
          <p class="msg">Check this and try again.</p>
        </div>
        <div class="field">
          <div class="box">
            <div class="copy"><label for="sl-ask">Asking price</label><input id="sl-ask" type="text" inputmode="decimal"
                placeholder="&pound;40.00"></div>
          </div>
          <p class="msg">Check this and try again.</p>
        </div>
      </div>
      <div class="field ta" data-r>
        <div class="box">
          <div class="copy" style="align-self:stretch"><label for="sl-notes">Anything we should know</label><textarea
              id="sl-notes" rows="3"
              placeholder="A birthday present I never used. No expiry date on the card."></textarea></div>
        </div>
      </div>
      <div class="recap" id="sl-recap" data-r role="checkbox" aria-checked="false" tabindex="0">
        <span class="bx"><svg viewBox="0 0 13 13" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M2 7l3 3L11 3" />
          </svg></span>
        <p>I&rsquo;m not a robot</p>
        <span class="badge"><img src="assets/img/icon-recaptcha.svg" alt="" width="28"
            height="28"><span>reCAPTCHA</span></span>
      </div>
      <div class="agree" data-r>
        <label class="check check_dhir"><input type="checkbox" id="sl-terms"><span class="bx"><svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
  <path d="M2.5 6.25L4.75 8.5L9.5 3.75" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" stroke="white"/>
</svg></span><span>I agree to the <a href="terms.html"
              style="text-decoration:underline;text-underline-offset:3px">Terms</a> and the <a href="privacy.html"
              style="text-decoration:underline;text-underline-offset:3px">Privacy policy</a></span></label>
        <button class="btn black" type="submit">Get my cash offer</button>
      </div>
    </form>

    <aside class="panel">
      <div class="stage in" data-r="" style="transition-delay: 0s;">
        <img src="./assets/img/amazon_gc.png" alt="" class="gift_card">
      </div>
      <p class="mono">Your card</p>
      <div class="line"><span>Brand</span><b id="sum-brand" style="font-weight:400">Amazon</b></div>
      <div class="line"><span>Currency</span><b id="sum-cur" style="font-weight:400">EUR</b></div>
      <div class="line"><span>Card balance</span><b id="sum-balance" style="font-weight:400">—</b></div>
      <div class="rule"></div>
      <div class="line ask"><span>Asking price</span><b id="sum-ask">—</b></div>
      <p class="note">We read every request and reply with an offer by email.</p>
    </aside>
  </section>

  <section class="foot new_low_bg">
    <div class="band">
    <div class="media" aria-hidden="true"><video data-film="" muted="" loop="" playsinline="" preload="metadata" poster="assets/img/cta-sell.jpg" class="ldimg on "><source src="assets/film/cta-sell.mp4" type="video/mp4"></video></div>
    <div class="cta">
      <h2 class="h2 in" data-r="" style="transition-delay: 0s;">Send the brands they love</h2>
      <p class="lead in" data-r="" style="transition-delay: 0.08s;">Pick the one they shop at and send it with a line from you. It lands by email in minutes, with the receipt kept in your account.</p>
      <div class="row in" data-r="" style="transition-delay: 0.16s;"><a class="btn white" href="shop.html">Shop gift cards</a></div>
    </div>
  </div>
  </section>


</main>

<div class="pop-ov" id="sl-done">
  <div class="pop">
    <div class="stage">
      <div class="gc logo" id="sl-pop-card"></div>
    </div>
    <p class="lbl">Request received</p>
    <h3>Thanks! We&rsquo;ll review your gift card</h3>
    <p id="sl-pop-body">We&rsquo;ve received your request to sell your Amazon &pound;50.00 gift card. Our team will
      review the details and email you with an offer, or let you know if we&rsquo;re unable to buy it.</p>
    <div class="acts">
      <a class="btn black" href="index.html">Back to home</a>
      <button class="btn gl" type="button" data-again>Sell another card</button>
    </div>
  </div>
</div>
<?php include 'includes/footer.php'; ?>