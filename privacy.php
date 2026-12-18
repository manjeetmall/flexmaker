<?php $title='Privacy Policy'; $desc='How we collect, use and protect your information.'; include 'includes/header.php'; ?>
<div class="wrap legal">
<h1>Privacy Policy</h1><p class="meta">Last updated: <?= $site['updated'] ?></p>
<p><?= $site['name'] ?> ("we", "us") respects your privacy. This policy explains what information we collect when you use our website, how we use it, and the choices you have.</p>
<h2>1. Information we collect</h2>
<ul><li>Information you give us: name, email address, shipping address and the content of messages you send us.</li>
<li>Order information: items ordered, order totals and delivery details.</li>
<li>Technical information: browser type, device type, pages visited and approximate location derived from your IP address, collected through cookies and similar technologies.</li></ul>
<h2>2. How we use information</h2>
<ul><li>To process and deliver orders and respond to your questions.</li>
<li>To send order confirmations, shipping updates and service messages.</li>
<li>To improve our website, products and customer service.</li>
<li>To prevent fraud and comply with legal obligations.</li></ul>
<h2>3. Cookies</h2>
<p>We use cookies to keep the website working and to understand how visitors use it. You can block or delete cookies in your browser settings, though some features may not work as intended.</p>
<h2>4. Sharing of information</h2>
<p>We do not sell your personal information. We share it only with service providers who help us run our business, such as payment processors, shipping carriers and email services, and only as needed to perform their services. We may also disclose information when required by law.</p>
<h2>5. Data retention and security</h2>
<p>We keep personal information only as long as needed for the purposes above or as required by law. We use reasonable technical and organizational safeguards, but no online system is completely secure.</p>
<h2>6. Your rights</h2>
<p>You may ask us to access, correct or delete your personal information, or to stop sending you marketing emails, by contacting us at <a href="mailto:<?= $site['email'] ?>"><?= $site['email'] ?></a>. California residents may have additional rights under the California Consumer Privacy Act (CCPA), including the right to know what information we collect and to request deletion.</p>
<h2>7. Children</h2>
<p>Our website is not directed to children under 13, and we do not knowingly collect their personal information.</p>
<h2>8. Third-party links</h2>
<p>Our website may link to other websites. We are not responsible for their privacy practices.</p>
<h2>9. Changes to this policy</h2>
<p>We may update this policy from time to time. The date at the top shows when it was last revised.</p>
<h2>10. Contact us</h2>
<p><?= $site['name'] ?><br><?= htmlspecialchars($site['address']) ?><br>Email: <?= $site['email'] ?></p>
</div>
<?php include 'includes/footer.php'; ?>
