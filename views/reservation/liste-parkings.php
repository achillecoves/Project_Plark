<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['id_user'])) { header('Location: /login.php'); exit; }
$username = $_SESSION['username'] ?? '';
$role     = $_SESSION['role']     ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Plark – Choisir un parking</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.cdnfonts.com" />
  <link href="https://fonts.cdnfonts.com/css/satoshi" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <link rel="icon" type="image/png" href="/img/logo.png">
  <link rel="stylesheet" href="/views/reservation/liste-parkings.css">
</head>
<body>

<nav id="navbar">
  <a href="/index.php" class="nav-logo">
    <div class="logo-icon"><img src="/img/logo.png" alt="Logo Plark" /></div>
    Plark
    <div class="nav-separator" aria-hidden="true"></div>
  </a>
  <ul class="nav-links" id="navLinks">
    <li><a href="/index.php#features">Fonctionnalités</a></li>
    <li><a href="/index.php#how-it-works">Comment faire</a></li>
    <li><a href="/index.php#pricing">Tarifs</a></li>
    <li class="nav-separator" aria-hidden="true"></li>
    <li><a href="/reservation.php">Réserver</a></li>
  </ul>
  <div class="nav-actions" id="navActions">
    <?php if ($role === 'admin'): ?>
      <a href="/admin.php" class="btn btn-ghost">
        <i class="fa-solid fa-screwdriver-wrench"></i> Admin
      </a>
    <?php endif; ?>
    <a href="/profile.php" class="btn btn-ghost">
      <i class="fa-solid fa-user"></i> <?= htmlspecialchars($username) ?>
    </a>
    <a href="/logout.php" class="btn btn-primary">Se déconnecter</a>
  </div>
  <button class="hamburger" id="hamburger" aria-label="Menu">
    <span></span><span></span><span></span>
  </button>
</nav>

<div class="page-hero">
  <div class="page-hero-inner">
    <div>
      <span class="section-label">Réservation</span>
      <h1>Choisissez votre parking</h1>
      <p>Sélectionnez un parking puis choisissez votre place disponible.</p>
    </div>
    <div class="page-hero-meta">
      <i class="fa-solid fa-circle-check"></i>
      <?= count($parkings) ?> parking<?= count($parkings) > 1 ? 's' : '' ?> disponible<?= count($parkings) > 1 ? 's' : '' ?>
    </div>
  </div>
</div>

<section class="parkings-section">
  <div class="parkings-grid">
    <?php if (empty($parkings)): ?>
      <div class="empty-state">
        <i class="fa-solid fa-square-parking"></i>
        <p>Aucun parking disponible pour le moment.</p>
      </div>
    <?php else: ?>
      <?php foreach ($parkings as $p): ?>
        <div class="parking-card">
          <div class="parking-card-icon">
            <i class="fa-solid fa-square-parking"></i>
          </div>
          <h3><?= htmlspecialchars($p['nom']) ?></h3>
          <div class="parking-card-address">
            <i class="fa-solid fa-location-dot"></i>
            <?= htmlspecialchars($p['adresse']) ?>
          </div>
          <div class="parking-card-footer">
            <span class="parking-badge">
              <span class="dot"></span>
              Places disponibles
            </span>
            <a href="/reservation.php?action=places&id_parking=<?= $p['id_parking'] ?>" class="btn btn-primary">
              Voir les places
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>

<footer>
  <div class="footer-logo">Plark</div>
  <span class="footer-copy">© 2026 Achille Coves.</span>
</footer>

<script>
const navbar    = document.getElementById('navbar');
const hamburger = document.getElementById('hamburger');
const navLinks  = document.getElementById('navLinks');
const navActions= document.getElementById('navActions');

window.addEventListener('scroll', () => {
  navbar.classList.toggle('scrolled', window.scrollY > 20);
});

hamburger.addEventListener('click', () => {
  navLinks.classList.toggle('open');
  navActions.classList.toggle('open');
});
</script>

</body>
</html>
