<?php $title='Refund Policy'; $desc='Our 30-day return and refund policy.'; include 'includes/header.php'; ?>
<div class="wrap legal">
<h1>Refund Policy</h1><p class="meta">Last updated: <?= $site['updated'] ?></p>
<p>We want you to be happy with your order. If you are not, this policy explains how returns and refunds work.</p>
<h2>1. Return window</h2>
<p>You may return eligible items within 30 days of the delivery date.</p>
<h2>2. Eligibility</h2>
<ul><li>Items must be unworn, unwashed and in original condition with tags attached.</li>
<li>For hygiene reasons, swimwear must have the hygiene liner intact and must not have been worn in water.</li>
<li>Proof of purchase (order number or confirmation email) is required.</li></ul>
<h2>3. Non-returnable items</h2>
<ul><li>Items that have been worn, washed, altered or damaged after delivery.</li><li>Gift cards, if offered.</li></ul>
<h2>4. How to start a return</h2>
<p>Email <a href="mailto:<?= $site['email'] ?>"><?= $site['email'] ?></a> with your order number and the item(s) you wish to return. We will reply with return instructions within one business day. Please do not send items back before receiving instructions.</p>
<h2>5. Refunds</h2>
<p>After we receive and inspect your return, we will email you the result. Approved refunds are issued to your original payment method within 5–10 business days. Original shipping fees are non-refundable unless the return is due to our error.</p>
<h2>6. Return shipping</h2>
<p>Customers are responsible for return shipping costs unless the item arrived damaged, defective or incorrect.</p>
<h2>7. Damaged, defective or incorrect items</h2>
<p>If your order arrives damaged or wrong, contact us within 7 days of delivery with your order number and a photo. We will send a replacement or a full refund, including shipping.</p>
<h2>8. Exchanges</h2>
<p>To exchange for a different size, email us and we will arrange it, subject to availability.</p>
<h2>9. Order cancellations</h2>
<p>You can cancel an order before it ships by emailing us. Once shipped, the standard return process applies.</p>
<h2>10. Contact us</h2>
<p>Questions about this policy? Email <?= $site['email'] ?> or write to us at <?= htmlspecialchars($site['address']) ?>.</p>
</div>
<?php include 'includes/footer.php'; ?>
