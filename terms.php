<?php $title='Terms and Conditions'; $desc='The terms that apply when you use our website and buy from us.'; include 'includes/header.php'; ?>
<div class="wrap legal">
<h1>Terms and Conditions</h1><p class="meta">Last updated: <?= $site['updated'] ?></p>
<p>Welcome to <?= $site['name'] ?>. By using this website or placing an order, you agree to these terms. Please read them carefully.</p>
<h2>1. About us</h2>
<p><?= $site['name'] ?> operates this website. Our address is <?= htmlspecialchars($site['address']) ?> and our email is <?= $site['email'] ?>.</p>
<h2>2. Eligibility</h2>
<p>You must be at least 18 years old, or have permission from a parent or guardian, to place an order.</p>
<h2>3. Products and descriptions</h2>
<p>We try to describe and display products accurately. Colours may vary slightly depending on your screen. We may change or discontinue products at any time.</p>
<h2>4. Pricing and payment</h2>
<p>All prices are in US dollars (USD) and may change without notice. Prices exclude shipping and any applicable sales tax, which are shown before you confirm an order. If a pricing error occurs, we may cancel the order and refund any payment made.</p>
<h2>5. Orders</h2>
<p>An order is accepted when we confirm it by email. We may refuse or cancel an order due to stock issues, pricing errors, suspected fraud or incomplete information.</p>
<h2>6. Shipping</h2>
<p>We ship within the United States. Delivery times are estimates, not guarantees. Risk of loss passes to you on delivery to the carrier's address.</p>
<h2>7. Returns and refunds</h2>
<p>Returns are governed by our <a href="refund.php">Refund Policy</a>.</p>
<h2>8. Intellectual property</h2>
<p>All text, designs, logos and images on this website are owned by or licensed to <?= $site['name'] ?> and may not be copied or reused without written permission.</p>
<h2>9. Acceptable use</h2>
<p>You agree not to misuse the website, attempt unauthorized access, upload harmful code or use the site for unlawful purposes.</p>
<h2>10. Disclaimer of warranties</h2>
<p>The website and products are provided "as is" to the extent permitted by law. We do not guarantee that the website will always be available or error-free.</p>
<h2>11. Limitation of liability</h2>
<p>To the fullest extent permitted by law, <?= $site['name'] ?> is not liable for indirect or consequential damages arising from your use of the website or products. Our total liability for any claim is limited to the amount you paid for the relevant order.</p>
<h2>12. Privacy</h2>
<p>Our use of your personal information is described in our <a href="privacy.php">Privacy Policy</a>.</p>
<h2>13. Governing law</h2>
<p>These terms are governed by the laws of the United States and the state in which our business is registered, without regard to conflict-of-law rules.</p>
<h2>14. Changes to these terms</h2>
<p>We may update these terms at any time. Continued use of the website after changes means you accept the updated terms.</p>
<h2>15. Contact</h2>
<p>For questions about these terms, email <a href="mailto:<?= $site['email'] ?>"><?= $site['email'] ?></a>.</p>
</div>
<?php include 'includes/footer.php'; ?>
