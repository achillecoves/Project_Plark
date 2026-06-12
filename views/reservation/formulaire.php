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

<div class="reservation-layout">

  <!-- Panneau gauche -->
  <div class="reservation-hero">
    <a href="/reservation.php?action=places&id_parking=<?= $place['id_parking'] ?? '' ?>" class="back-link">
      <i class="fa-solid fa-arrow-left"></i> Retour aux places
    </a>
    <div>
      <span class="section-label">Réservation</span>
      <h1>Place <?= htmlspecialchars($place['numero_place']) ?></h1>
      <p class="hero-desc">Renseignez vos horaires pour finaliser votre réservation.</p>
    </div>
    <div class="place-info">
      <div class="place-info-item">
        <span class="info-label"><i class="fa-solid fa-tag"></i> Type</span>
        <span class="info-value"><?= htmlspecialchars(ucfirst($place['type_place'])) ?></span>
      </div>
      <div class="place-info-item">
        <span class="info-label"><i class="fa-solid fa-clock"></i> Tarif</span>
        <span class="info-value"><?= number_format($place['prix_heure'], 2) ?> €/h</span>
      </div>
    </div>
    <div class="hero-badge">
      <i class="fa-solid fa-circle-check"></i>
      Disponible maintenant
    </div>
  </div>

  <!-- Panneau droit -->
  <div class="reservation-form-panel">
    <div class="form-card">
      <div class="form-card-title">
        <i class="fa-solid fa-calendar-check" style="color:var(--color-green); margin-right:8px;"></i>
        Choisissez vos horaires
      </div>
      <form method="post" action="/reservation.php?action=confirmer">
        <input type="hidden" name="id_place" value="<?= $place['id_place'] ?>">
        <div style="display:flex; flex-direction:column; gap:16px;">
          <div class="form-group">
            <label for="date_debut">
              <i class="fa-solid fa-calendar-day"></i>
              Date et heure de début
            </label>
            <input type="datetime-local" id="date_debut" name="date_debut" required
                   min="<?= date('Y-m-d\TH:i') ?>">
          </div>
          <div class="form-group">
            <label for="duree_heures">
              <i class="fa-solid fa-hourglass-half"></i>
              Durée (en heures)
            </label>
            <input type="number" id="duree_heures" name="duree_heures"
                   min="1" max="24" value="1" required>
          </div>
          <div class="prix-total-block">
            <span class="prix-total-label">
              <i class="fa-solid fa-receipt"></i>
              Prix total estimé
            </span>
            <div class="prix-total-value">
              <span id="prix-total"><?= number_format($place['prix_heure'], 2) ?></span><sup> €</sup>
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
  window.addEventListener('scroll', () => {
    document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 10);
  });
  const prixHeure  = <?= $place['prix_heure'] ?>;
  const dureeInput = document.getElementById('duree_heures');
  const prixTotal  = document.getElementById('prix-total');
  dureeInput.addEventListener('input', () => {
    prixTotal.textContent = (prixHeure * Math.max(1, dureeInput.value)).toFixed(2);
  });
</script>

</body>
</html>