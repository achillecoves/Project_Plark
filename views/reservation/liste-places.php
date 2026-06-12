<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['id_user'])) { header('Location: /login.php'); exit; }
$username = $_SESSION['username'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Plark – Places disponibles</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.cdnfonts.com" />
  <link href="https://fonts.cdnfonts.com/css/satoshi" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <link rel="icon" type="image/png" href="/img/logo.png">
  <link rel="stylesheet" href="/views/reservation/liste-places.css">
</head>
<body>

<nav id="navbar">
  <a href="/index.php" class="nav-logo">
    <div class="logo-icon"><img src="/img/logo.png" alt="Logo Plark" /></div>
    Plark
  </a>
  <ul class="nav-links">
    <li><a href="/index.php#features">Fonctionnalités</a></li>
    <li><a href="/index.php#how-it-works">Comment faire</a></li>
    <li><a href="/index.php#pricing">Tarifs</a></li>
    <li><a href="/reservation.php">Réserver</a></li>
  </ul>
  <div class="nav-actions">
    <span class="btn btn-ghost"><i class="fa-solid fa-user"></i> <?= htmlspecialchars($username) ?></span>
    <a href="/reservation.php?action=mes-reservations" class="btn btn-ghost">Mes réservations</a>
    <a href="/logout.php" class="btn btn-primary">Se déconnecter</a>
  </div>
</nav>

<div class="page-hero">
  <div class="page-hero-inner">
    <div>
      <a href="/reservation.php?action=parkings" class="back-link">
        <i class="fa-solid fa-arrow-left"></i> Retour aux parkings
      </a>
      <span class="section-label">Réservation</span>
      <h1><?= htmlspecialchars($parking['nom']) ?></h1>
      <p>
        <i class="fa-solid fa-location-dot" style="color:var(--color-green); margin-right:6px;"></i>
        <?= htmlspecialchars($parking['adresse']) ?>
      </p>
    </div>
    <div class="page-hero-meta">
      <i class="fa-solid fa-circle-check"></i>
      <?= count($places) ?> place<?= count($places) > 1 ? 's' : '' ?> disponible<?= count($places) > 1 ? 's' : '' ?>
    </div>
  </div>
</div>

<section class="places-section">
  <div class="places-grid">
    <?php if (empty($places)): ?>
      <div class="empty-state">
        <i class="fa-solid fa-circle-parking"></i>
        <p>Aucune place disponible dans ce parking.</p>
      </div>
    <?php else: ?>
      <?php foreach ($places as $pl): ?>
        <?php
          $icons = [
            'standard'   => 'fa-square-parking',
            'handicap'   => 'fa-wheelchair',
            'electrique' => 'fa-bolt',
            'moto'       => 'fa-motorcycle',
          ];
          $icon = $icons[$pl['type_place']] ?? 'fa-square-parking';
        ?>
        <div class="place-card type-<?= htmlspecialchars($pl['type_place']) ?>">
          <div class="place-card-icon">
            <i class="fa-solid <?= $icon ?>"></i>
          </div>
          <h3>Place <?= htmlspecialchars($pl['numero_place']) ?></h3>
          <div class="place-card-type">
            <i class="fa-solid fa-tag"></i>
            <?= htmlspecialchars(ucfirst($pl['type_place'])) ?>
          </div>
          <div class="place-card-price">
            <?= number_format($pl['prix_heure'], 2) ?> €<span> / heure</span>
          </div>
          <div class="place-card-footer">
            <span class="place-badge">
              <span class="dot"></span>
              Disponible
            </span>
            <a href="/reservation.php?action=reserver&id_place=<?= $pl['id_place'] ?>" class="btn btn-primary">
              Réserver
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
  window.addEventListener('scroll', () => {
    document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 10);
  });
</script>

</body>
</html>