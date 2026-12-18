<?php require_once __DIR__ . '/config.php';
$page = basename($_SERVER['SCRIPT_NAME'], '.php');
$nav = ['index' => 'Home', 'about' => 'About', 'products' => 'Products', 'pricing' => 'Pricing', 'faq' => 'FAQ',];
?><!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title ?? $site['name']) ?> | <?= $site['name'] ?></title>
  <meta name="description"
    content="<?= htmlspecialchars($desc ?? 'Swimwear and beach essentials designed for comfort, fit and everyday wear.') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="shortcut icon" href="images/img8.jpg" type="image/x-icon">
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;700&family=Inter:wght@400;500;600&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>

<body>
  <header class="site-header">
    <div class="wrap bar">
      <a class="logo" href="index.php"><?= $site['name'] ?></a>
      <button class="menu-btn" id="menuBtn" aria-label="Menu" aria-expanded="false">Menu</button>
      <nav id="mainNav" aria-label="Main">
        <?php foreach ($nav as $f => $l): ?>
          <a href="<?= $f ?>.php" class="<?= $page === $f ? 'active' : '' ?>"><?= $l ?></a>
        <?php endforeach; ?>
      </nav>
    </div>
  </header>
  <main>