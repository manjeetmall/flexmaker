<?php
// === EDIT THESE VALUES (single place) ===
$site = [
  'name' => 'Flexmakers',
  'email' => 'support@flexmakers.com',
  'address' => '350 Fifth Avenue, New York, NY 10118, USA', // <-- apna asli address yahan dalein
  'updated' => 'December 18, 2026',
];
$products = [
  ['id' => 1, 'name' => 'Tidewater Ruched One-Piece', 'price' => 64.00, 'img' => 'images/img2.jpg', 'desc' => 'Soft ruched front with a scoop back and fully lined body. Dries quickly and keeps its shape.', 'sizes' => 'XS–XL'],
  ['id' => 2, 'name' => 'Coralline Bikini Set', 'price' => 48.00, 'img' => 'images/img3.jpg', 'desc' => 'Adjustable tie top with a mid-rise bottom. Mix and match sizes for the fit you want.', 'sizes' => 'XS–XL'],
  ['id' => 3, 'name' => 'Harbor High-Waist Bottom', 'price' => 32.00, 'img' => 'images/img4.jpg', 'desc' => 'High-waist cut with moderate coverage and a smooth, flat waistband.', 'sizes' => 'XS–XXL'],
  ['id' => 4, 'name' => 'Seagrass Wrap Cover-Up', 'price' => 42.00, 'img' => 'images/img5.jpg', 'desc' => 'Lightweight wrap with a tie waist. Easy to pack and easy to wear over any suit.', 'sizes' => 'One size'],
  ['id' => 5, 'name' => 'Dune Rash Guard Top', 'price' => 38.00, 'img' => 'images/img6.jpg', 'desc' => 'Long-sleeve, UPF 50+ fabric that stays comfortable from the beach to the pool.', 'sizes' => 'S–XXL'],
  ['id' => 6, 'name' => 'Shoreline Beach Tote', 'price' => 29.00, 'img' => 'images/img7.jpg', 'desc' => 'Roomy water-resistant tote with an inner zip pocket and a wet-items compartment.', 'sizes' => 'One size'],
];
function money($n)
{
  return '$' . number_format($n, 2);
}
