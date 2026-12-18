<?php $title = 'About Us';
$desc = 'Learn who we are, what we make and how we run our business.';
include 'includes/header.php'; ?>
<div class="pagehead">
  <div class="wrap">
    <h1>About <?= $site['name'] ?></h1>
    <p>An independent swimwear and beach accessories brand serving customers across the United States.</p>
  </div>
</div>
<section>
  <div class="wrap grid g2">
    <div>
      <h2>Our story</h2>
      <p style="color:var(--mute);margin-bottom:12px"><?= $site['name'] ?> began with a simple idea: swimwear should fit
        well, last more than one season and be easy to buy. We design a small collection each year instead of hundreds
        of styles, which lets us focus on quality and sizing.</p>
      <p style="color:var(--mute);margin-bottom:12px">Our team reviews every piece for coverage, comfort in motion and
        how the fabric holds up after repeated wear in sun, salt water and chlorine.</p>
      <p style="color:var(--mute)">We are a small team, and we answer every customer message ourselves.</p>
    </div>
    <div>
      <h2>What we stand for</h2>
      <div class="card" style="margin-bottom:14px">
        <h3>Honest descriptions</h3>
        <p>Our product pages list sizes, materials and care so you know what you are getting.</p>
      </div>
      <div class="card" style="margin-bottom:14px">
        <h3>Fair pricing</h3>
        <p>We price each item in US dollars and show costs clearly before you pay.</p>
      </div>
      <div class="card">
        <h3>Easy returns</h3>
        <p>If something does not work out, our 30-day return policy makes it simple to fix.</p>
      </div>
    </div>
  </div>
</section>
<section class="alt">
  <div class="wrap">
    <h2>Business details</h2>
    <p style="color:var(--mute)">Email: <a href="mailto:<?= $site['email'] ?>"><?= $site['email'] ?></a><br>Address:
      <?= htmlspecialchars($site['address']) ?></p>
  </div>
</section>
<?php include 'includes/footer.php'; ?>