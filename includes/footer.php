</main>
<footer class="site-footer">
  <div class="wrap fgrid">
    <div>
      <div class="logo light"><?= $site['name'] ?></div>
      <p>Swimwear and beach essentials made for real days at the water.</p>
    </div>
    <div>
      <h4>Company</h4>
      <a href="about.php">About</a><a href="products.php">Products</a><a href="pricing.php">Pricing</a><a
        href="faq.php">FAQ</a>
    </div>
    <div>
      <h4>Legal</h4>
      <a href="privacy.php">Privacy Policy</a><a href="refund.php">Refund Policy</a><a href="terms.php">Terms and
        Conditions</a>
    </div>
    <div>
      <h4>Contact</h4>
      <a href="mailto:<?= $site['email'] ?>"><?= $site['email'] ?></a>
      <p class="addr"><?= htmlspecialchars($site['address']) ?></p>
    </div>
  </div>
  <div class="wrap copy">&copy; <?= date('Y') ?> <?= $site['name'] ?>. All rights reserved. Prices are shown in US
    dollars (USD).</div>
</footer>
<script src="js/main.js"></script>
</body>

</html>