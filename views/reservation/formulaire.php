<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['id_user'])) { header('Location: /login.php'); exit; }
$username  = $_SESSION['username'] ?? '';
$role      = $_SESSION['role']     ?? '';
$dateDebut = $_GET['date_debut']   ?? '';
$duree     = (int)($_GET['duree_heures'] ?? 1);

function calculerPrix(string $dateDebut, int $duree, float $prixHeure): float {
    $prix  = 0.0;
    $debut = new DateTime($dateDebut);
    for ($i = 0; $i < $duree; $i++) {
        $heure  = (int)$debut->format('H');
        $prix  += ($heure >= 7 && $heure < 19) ? $prixHeure : $prixHeure - 1;
        $debut->modify('+1 hour');
    }
    return $prix;
}

$prixTotal = $dateDebut ? calculerPrix($dateDebut, $duree, (float)$place['prix_heure']) : 0.0;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Plark – Réserver une place</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.cdnfonts.com" />
  <link href="https://fonts.cdnfonts.com/css/satoshi" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <link rel="icon" type="image/png" href="/img/logo.png">
  <link rel="stylesheet" href="/views/reservation/formulaire.css" />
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

<div class="reservation-layout">

  <div class="reservation-hero">
    <a href="/reservation.php?action=places&id_parking=<?= $place['id_parking'] ?? '' ?><?= $dateDebut ? '&date_debut=' . urlencode($dateDebut) . '&duree_heures=' . $duree : '' ?>" class="back-link">
      <i class="fa-solid fa-arrow-left"></i> Retour aux places
    </a>
    <div>
      <span class="section-label">Réservation</span>
      <h1>Place <?= htmlspecialchars($place['numero_place']) ?></h1>
      <p class="hero-desc">Vérifiez les détails de votre réservation avant de confirmer.</p>
    </div>
    <div class="place-info">
      <div class="place-info-item">
        <span class="info-label"><i class="fa-solid fa-tag"></i> Type</span>
        <span class="info-value"><?= htmlspecialchars(ucfirst($place['type_place'])) ?></span>
      </div>
      <div class="place-info-item">
        <span class="info-label"><i class="fa-solid fa-sun"></i> Tarif jour</span>
        <span class="info-value"><?= number_format($place['prix_heure'], 2) ?> €/h</span>
      </div>
      <div class="place-info-item">
        <span class="info-label"><i class="fa-solid fa-moon"></i> Tarif nuit</span>
        <span class="info-value"><?= number_format($place['prix_heure'] - 1, 2) ?> €/h</span>
      </div>
    </div>
    <div class="hero-badge">
      <i class="fa-solid fa-circle-check"></i>
      Disponible sur ce créneau
    </div>
  </div>

  <div class="reservation-form-panel">
    <div class="form-card">
      <div class="form-card-title">
        <i class="fa-solid fa-calendar-check" style="color:var(--color-green); margin-right:8px;"></i>
        Récapitulatif de la réservation
      </div>

      <form method="post" action="/reservation.php?action=confirmer">
        <input type="hidden" name="id_place"     value="<?= $place['id_place'] ?>">
        <input type="hidden" name="date_debut"   value="<?= htmlspecialchars($dateDebut) ?>">
        <input type="hidden" name="duree_heures" value="<?= $duree ?>">

        <div style="display:flex; flex-direction:column; gap:16px;">
          <div class="recap-block">
            <div class="recap-item">
              <span class="recap-label"><i class="fa-solid fa-calendar-day"></i> Date de début</span>
              <span class="recap-value"><?= $dateDebut ? date('d/m/Y à H\hi', strtotime($dateDebut)) : '—' ?></span>
            </div>
            <div class="recap-item">
              <span class="recap-label"><i class="fa-solid fa-hourglass-half"></i> Durée</span>
              <span class="recap-value"><?= $duree ?>h</span>
            </div>
            <div class="recap-item">
              <span class="recap-label"><i class="fa-solid fa-flag-checkered"></i> Fin prévue</span>
              <span class="recap-value">
                <?php if ($dateDebut): ?>
                  <?= date('d/m/Y à H\hi', strtotime($dateDebut) + $duree * 3600) ?>
                <?php else: ?>—<?php endif; ?>
              </span>
            </div>
          </div>

          <div class="prix-total-block">
            <span class="prix-total-label">
              <i class="fa-solid fa-receipt"></i> Prix total
            </span>
            <div class="prix-total-value">
              <span><?= number_format($prixTotal, 2) ?></span><sup> €</sup>
            </div>
          </div>

          <button type="submit" class="btn-submit">
            <i class="fa-solid fa-lock"></i>
            Confirmer la réservation
          </button>
        </div>
      </form>
    </div>
  </div>

</div>

<footer>
  <div class="footer-logo">Plark</div>
  <span class="footer-copy">© 2026 Achille Coves.</span>
</footer>

<script>
const navbar     = document.getElementById('navbar');
const hamburger  = document.getElementById('hamburger');
const navLinks   = document.getElementById('navLinks');
const navActions = document.getElementById('navActions');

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
