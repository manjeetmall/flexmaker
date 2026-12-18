<?php $title = 'Pricing';
$desc = 'Clear USD pricing, shipping rates and return terms.';
include 'includes/header.php'; ?>
<div class="pagehead">
  <div class="wrap">
    <h1>Pricing</h1>
    <p>All prices are in US dollars (USD). Applicable sales tax and shipping are confirmed before you pay.</p>
  </div>
</div>
<section>
  <div class="wrap">
    <h2>Product prices</h2>
    <div class="tablewrap">
      <table>
        <tr>
          <th>Product</th>
          <th>Sizes</th>
          <th>Price (USD)</th>
        </tr>
        <?php foreach ($products as $p): ?>
          <tr>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td><?= $p['sizes'] ?></td>
            <td><?= money($p['price']) ?></td>
          </tr><?php endforeach; ?>
      </table>
    </div>
  </div>
</section>
<section class="alt">
  <div class="wrap grid g3">
    <div class="card">
      <h3>Standard shipping</h3>
      <p class="price">$5.95</p>
      <p>Delivered within the US in 3–7 business days.</p>
    </div>
    <div class="card">
      <h3>Express shipping</h3>
      <p class="price">$14.95</p>
      <p>Delivered within the US in 1–3 business days.</p>
    </div>
    <div class="card">
      <h3>Free shipping</h3>
      <p class="price">$75+</p>
      <p>Standard shipping is free on orders of $75 or more.</p>
    </div>
  </div>
</section>
<section>
  <div class="wrap">
    <h2>Good to know</h2>
    <p style="color:var(--mute);max-width:70ch">Prices do not include sales tax where it applies. Returns are accepted
      within 30 days on unworn items with tags attached. See our <a href="refund.php">Refund Policy</a> for details.</p>
  </div>
</section>
<?php include 'includes/footer.php'; ?>