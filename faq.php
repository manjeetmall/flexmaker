<?php $title = 'FAQ';
$desc = 'Answers about sizing, shipping, returns and payments.';
include 'includes/header.php';
$faqs = [
    ['How do I choose my size?', 'Each product lists its available sizes. If you are between sizes or unsure, email us your usual size and we will recommend a fit.'],
    ['Where do you ship?', 'We currently ship within the United States.'],
    ['How long does shipping take?', 'Orders ship within 1–3 business days. Standard delivery takes 3–7 business days and express takes 1–3 business days after shipping.'],
    ['What currency are prices in?', 'All prices are in US dollars (USD).'],
    ['Can I return an item?', 'Yes. Unworn items with tags and hygiene liner intact can be returned within 30 days of delivery. See our Refund Policy.'],
    ['How do I care for my swimwear?', 'Rinse in cool fresh water after use, hand wash gently, and dry flat in the shade. Avoid bleach and tumble drying.'],
    ['How do I track my order?', 'We email you a tracking link as soon as your order ships.'],
    ['How can I contact you?', 'Email ' . $site['email'] . ' and we will reply within one business day.'],
]; ?>
<div class="pagehead">
    <div class="wrap">
        <h1>Frequently asked questions</h1>
        <p>Quick answers to common questions.</p>
    </div>
</div>
<section>
    <div class="wrap faq" style="max-width:820px">
        <?php foreach ($faqs as $f): ?>
            <details>
                <summary><?= htmlspecialchars($f[0]) ?></summary>
                <p><?= htmlspecialchars($f[1]) ?></p>
            </details><?php endforeach; ?>
    </div>
</section>
<?php include 'includes/footer.php'; ?>