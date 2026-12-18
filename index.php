<?php $title = 'Swimwear & Beach Essentials';
$desc = 'Comfortable, well-fitted swimwear and beach essentials, priced in USD with easy returns.';
include 'includes/header.php'; ?>
<section class="hero hero-banner">
  <div class="wrap">
    <h1>Made for the water. Ready for the day.</h1>
    <p>Swimwear and beach pieces cut for comfort, tested for fit, and priced honestly. Choose a style, pack your bag, and go.</p>
    <a class="btn" href="products.php">Shop the collection</a><a class="btn ghost" href="about.php">Our story</a>
  </div>
</section>

<section>
  <div class="wrap">
    <div class="head">
      <h2>Featured pieces</h2>
      <p>Six core styles that cover the beach, the pool and the trip in between.</p>
    </div>
    <div class="grid g3">
      <?php foreach ($products as $p): ?>
        <article class="card product">
          <img src="<?= $p['img'] ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
          <div class="pbody">
            <h3><?= htmlspecialchars($p['name']) ?></h3>
            <p class="meta"><?= $p['sizes'] ?></p>
            <div class="price"><?= money($p['price']) ?></div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
    <p style="margin-top:28px"><a class="btn dark" href="products.php">View all products</a></p>
  </div>
</section>

<section class="alt">
  <div class="wrap">
    <div class="head">
      <h2>Why customers choose <?= $site['name'] ?></h2>
    </div>
    <div class="grid g4">
      <div class="card">
        <h3>Fit first</h3>
        <p>Every style comes with a size guide and measurements so you can pick the right size the first time.</p>
      </div>
      <div class="card">
        <h3>Quick-dry fabric</h3>
        <p>Lightweight stretch fabric that handles chlorine, salt and sun without losing its shape.</p>
      </div>
      <div class="card">
        <h3>Clear pricing</h3>
        <p>All prices are in US dollars. Shipping and taxes are shown before you pay.</p>
      </div>
      <div class="card">
        <h3>Friendly support</h3>
        <p>Questions about sizing or orders? Email us and a real person replies within one business day.</p>
      </div>
    </div>
  </div>
</section>

<section>
  <div class="wrap grid g2" style="align-items:center">
    <div>
      <h2>Designed with the shoreline in mind</h2>
      <p style="color:var(--mute);margin-bottom:14px">We started <?= $site['name'] ?> because good swimwear should not
        be complicated to buy. Our designs are built around how people actually swim, walk and relax at the water, not
        around trends that fade by next summer.</p>
      <p style="color:var(--mute);margin-bottom:22px">Each piece is reviewed for coverage, stretch recovery and colour
        fastness before it joins the collection.</p>
      <a class="btn dark" href="about.php">Learn more about us</a>
    </div>
    <div class="grid g2">
      <div class="card stat"><b>6</b>Core styles</div>
      <div class="card stat"><b>XS–XXL</b>Size range</div>
      <div class="card stat"><b>30 days</b>Return window</div>
      <div class="card stat"><b>USD</b>Transparent pricing</div>
    </div>
  </div>
</section>

<section class="alt">
  <div class="wrap">
    <div class="head">
      <h2>How ordering works</h2>
    </div>
    <div class="grid g3">
      <div class="card">
        <h3>1. Choose your style</h3>
        <p>Browse the collection, check the size details and pick your favourites.</p>
      </div>
      <div class="card">
        <h3>2. Confirm your order</h3>
        <p>Email us at <?= $site['email'] ?> with your selection and shipping details, and we will confirm availability
          and total cost.</p>
      </div>
      <div class="card">
        <h3>3. Receive and enjoy</h3>
        <p>Orders ship within 1–3 business days, and you can return unworn items within 30 days.</p>
      </div>
    </div>
  </div>
</section>

<section>
  <div class="wrap grid g3">
    <div class="card">
      <p>"The size guide was accurate and the one-piece fit exactly as described. Easy to order."</p>
      <p class="meta" style="margin-top:10px">Sample review – replace with real customer feedback</p>
    </div>
    <div class="card">
      <p>"Dries fast and the colour is still great after a full week of pool days."</p>
      <p class="meta" style="margin-top:10px">Sample review – replace with real customer feedback</p>
    </div>
    <div class="card">
      <p>"Support answered my sizing question in the same day. Very helpful."</p>
      <p class="meta" style="margin-top:10px">Sample review – replace with real customer feedback</p>
    </div>
  </div>
</section>
<?php include 'includes/footer.php'; ?>