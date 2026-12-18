<?php $title = 'Products';
$desc = 'Shop six swimwear and beach essentials with clear sizes and USD prices.';
include 'includes/header.php'; ?>
<div class="pagehead">
  <div class="wrap">
    <h1>Products</h1>
    <p>Six essentials, each with clear sizing and a simple price in US dollars.</p>
  </div>
</div>
<section>
  <div class="wrap grid g3">
    <?php foreach ($products as $p): ?>
      <article class="card product">
        <img src="<?= $p['img'] ?>" alt="<?= htmlspecialchars($p['name']) ?>" loading="lazy">
        <div class="pbody">
          <h3><?= htmlspecialchars($p['name']) ?></h3>
          <p><?= htmlspecialchars($p['desc']) ?></p>
          <p class="meta">Sizes: <?= $p['sizes'] ?></p>
          <div class="price"><?= money($p['price']) ?> <span class="meta">USD</span></div>
          <a class="btn dark" style="margin-top:8px;text-align:center"
            ?product=<?= urlencode($p['name']) ?>">Order or ask a question</a>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php include 'includes/footer.php'; ?>