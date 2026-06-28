<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['id_user'])) { header('Location: /login.php'); exit; }
$username = $_SESSION['username'] ?? '';
$role     = $_SESSION['role']     ?? '';

$now       = new DateTime();
$selJour   = (int)($_GET['jour']         ?? 0);
$selMois   = (int)($_GET['mois']         ?? 0);
$selAnnee  = (int)($_GET['annee']        ?? 0);
$selHeure  = isset($_GET['heure']) ? (int)$_GET['heure'] : -1;
$selMinute = $_GET['minute']             ?? '';
$selDuree  = (int)($_GET['duree_heures'] ?? 1);
$dateDebut = $_GET['date_debut']         ?? null;

$moisNoms = ['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'];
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
    <?php if ($dateDebut): ?>
      <div class="page-hero-meta">
        <i class="fa-solid fa-circle-check"></i>
        <?= count($places) ?> place<?= count($places) > 1 ? 's' : '' ?> disponible<?= count($places) > 1 ? 's' : '' ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<section class="filter-section">
  <form method="get" action="/reservation.php" class="filter-form" id="filter-form">
    <input type="hidden" name="action"     value="places">
    <input type="hidden" name="id_parking" value="<?= $parking['id_parking'] ?>">
    <input type="hidden" name="date_debut" id="date_debut">

    <div class="filter-group">
      <label><i class="fa-solid fa-calendar-day"></i> Jour</label>
      <select name="jour" class="select-date">
        <option value="">Jour</option>
        <?php for ($j = 1; $j <= 31; $j++): ?>
          <option value="<?= $j ?>" <?= $selJour === $j ? 'selected' : '' ?>>
            <?= str_pad($j, 2, '0', STR_PAD_LEFT) ?>
          </option>
        <?php endfor; ?>
      </select>
    </div>

    <div class="filter-group">
      <label><i class="fa-solid fa-calendar"></i> Mois</label>
      <select name="mois" class="select-date">
        <option value="">Mois</option>
        <?php foreach ($moisNoms as $i => $nom): $m = $i + 1; ?>
          <option value="<?= $m ?>" <?= $selMois === $m ? 'selected' : '' ?>><?= $nom ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="filter-group">
      <label><i class="fa-solid fa-calendar-check"></i> Année</label>
      <select name="annee" class="select-date">
        <option value="">Année</option>
        <?php for ($a = (int)$now->format('Y'); $a <= (int)$now->format('Y') + 2; $a++): ?>
          <option value="<?= $a ?>" <?= $selAnnee === $a ? 'selected' : '' ?>><?= $a ?></option>
        <?php endfor; ?>
      </select>
    </div>

    <div class="filter-group">
      <label><i class="fa-solid fa-clock"></i> Heure</label>
      <select name="heure" class="select-date">
        <option value="">Heure</option>
        <?php for ($h = 0; $h <= 23; $h++): ?>
          <option value="<?= $h ?>" <?= $selHeure === $h ? 'selected' : '' ?>>
            <?= str_pad($h, 2, '0', STR_PAD_LEFT) ?>h
          </option>
        <?php endfor; ?>
      </select>
    </div>

    <div class="filter-group">
      <label><i class="fa-solid fa-hourglass-half"></i> Minute</label>
      <select name="minute" class="select-date">
        <option value="">Min</option>
        <option value="00" <?= $selMinute === '00' ? 'selected' : '' ?>>00</option>
        <option value="30" <?= $selMinute === '30' ? 'selected' : '' ?>>30</option>
      </select>
    </div>

    <div class="filter-group">
      <label><i class="fa-solid fa-hourglass"></i> Durée (h)</label>
      <input type="number" name="duree_heures" class="select-date"
             min="1" max="24" value="<?= $selDuree ?>">
    </div>

    <div class="filter-actions">
      <button type="button" onclick="soumettreFiltre()" class="btn btn-primary">
        <i class="fa-solid fa-magnifying-glass"></i> Voir les disponibilités
      </button>
      <?php if ($dateDebut): ?>
        <a href="/reservation.php?action=places&id_parking=<?= $parking['id_parking'] ?>" class="btn btn-ghost">
          <i class="fa-solid fa-xmark"></i> Réinitialiser
        </a>
      <?php endif; ?>
    </div>
  </form>

  <?php if ($dateDebut): ?>
    <p class="filter-result">
      <i class="fa-solid fa-circle-info"></i>
      <strong><?= count($places) ?></strong> place<?= count($places) > 1 ? 's' : '' ?> disponible<?= count($places) > 1 ? 's' : '' ?>
      le <strong><?= date('d/m/Y à H\hi', strtotime($dateDebut)) ?></strong>
      pour <strong><?= $selDuree ?>h</strong>
    </p>
  <?php endif; ?>
</section>

<section class="places-section">
  <div class="places-grid">

    <?php if (!$dateDebut): ?>
      <div class="empty-state">
        <i class="fa-solid fa-calendar-day"></i>
        <p>Sélectionnez une date et une durée pour voir les places disponibles.</p>
      </div>

    <?php elseif (empty($places)): ?>
      <div class="empty-state">
        <i class="fa-solid fa-circle-parking"></i>
        <p>Aucune place disponible sur ce créneau.</p>
      </div>

    <?php else: ?>
      <?php
        $icons = [
          'standard'   => 'fa-square-parking',
          'handicap'   => 'fa-wheelchair',
          'handicape'  => 'fa-wheelchair',
          'electrique' => 'fa-bolt',
          'moto'       => 'fa-motorcycle',
        ];
      ?>
      <?php foreach ($places as $pl): ?>
        <?php $icon = $icons[$pl['type_place']] ?? 'fa-square-parking'; ?>
        <div class="place-card type-<?= htmlspecialchars($pl['type_place']) ?>">
          <div class="place-card-header">
            <div class="place-card-icon">
              <i class="fa-solid <?= $icon ?>"></i>
            </div>
            <div>
              <h3>Place <?= htmlspecialchars($pl['numero_place']) ?></h3>
              <div class="place-card-type">
                <i class="fa-solid fa-tag"></i>
                <?= htmlspecialchars(ucfirst($pl['type_place'])) ?>
              </div>
            </div>
          </div>

          <div class="price-block">
            <div class="price-line">
              <div class="price-pill day">
                <i class="fa-solid fa-sun"></i>
                <span>Journée</span>
                <span class="price-hours">7h – 19h</span>
              </div>
              <span class="price-value"><?= number_format($pl['prix_heure'], 2) ?> €<small>/h</small></span>
            </div>
            <div class="price-line">
              <div class="price-pill night">
                <i class="fa-solid fa-moon"></i>
                <span>Nuit</span>
                <span class="price-hours">19h – 7h</span>
              </div>
              <span class="price-value"><?= number_format($pl['prix_heure'] - 1, 2) ?> €<small>/h</small></span>
            </div>
          </div>

          <div class="place-card-footer">
            <span class="place-badge">
              <span class="dot"></span>
              Disponible
            </span>
            <a href="/reservation.php?action=reserver&id_place=<?= $pl['id_place'] ?>&date_debut=<?= urlencode($dateDebut) ?>&duree_heures=<?= $selDuree ?>" class="btn btn-primary">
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

function soumettreFiltre() {
  const jour   = document.querySelector('select[name="jour"]').value;
  const mois   = document.querySelector('select[name="mois"]').value;
  const annee  = document.querySelector('select[name="annee"]').value;
  const heure  = document.querySelector('select[name="heure"]').value;
  const minute = document.querySelector('select[name="minute"]').value;

  if (!jour || !mois || !annee || heure === '' || !minute) {
    alert('Veuillez remplir tous les champs de date et d\'heure.');
    return;
  }

  const mm      = String(mois).padStart(2, '0');
  const jj      = String(jour).padStart(2, '0');
  const hh      = String(heure).padStart(2, '0');
  const dateStr = `${annee}-${mm}-${jj}T${hh}:${minute}`;

  document.getElementById('date_debut').value = dateStr;
  document.getElementById('filter-form').submit();
}
</script>

</body>
</html>
