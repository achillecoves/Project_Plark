<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$username  = $_SESSION['username'] ?? '';
$role      = $_SESSION['role']     ?? '';
$activeTab = (!empty($success) || !empty($error)) ? 'profil' : ($_GET['tab'] ?? 'reservations');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Plark – Mon profil</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.cdnfonts.com" />
  <link href="https://fonts.cdnfonts.com/css/satoshi" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <link rel="icon" type="image/png" href="/img/logo.png">
  <link rel="stylesheet" href="/views/profile.css">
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
  <span class="section-label">Mon compte</span>
  <h1><?= htmlspecialchars($username) ?></h1>
  <p>Gérez vos informations et consultez vos réservations.</p>
  <div class="tabs">
    <a href="/profile.php?tab=reservations" class="tab-btn <?= $activeTab === 'reservations' ? 'active' : '' ?>">
      <i class="fa-solid fa-calendar-check"></i>
      Mes réservations
      <?php if (!empty($reservations)): ?>
        <span class="tab-count"><?= count($reservations) ?></span>
      <?php endif; ?>
    </a>
    <a href="/profile.php?tab=profil" class="tab-btn <?= $activeTab === 'profil' ? 'active' : '' ?>">
      <i class="fa-solid fa-pen-to-square"></i>
      Modifier mon profil
    </a>
  </div>
</div>

<div class="page-content">

  <div class="tab-panel <?= $activeTab === 'reservations' ? 'active' : '' ?>">
    <div class="reservations-header">
      <h2><?= count($reservations) ?> réservation<?= count($reservations) > 1 ? 's' : '' ?></h2>
      <a href="/reservation.php?action=parkings" class="btn btn-primary btn-sm">
        <i class="fa-solid fa-plus"></i> Nouvelle réservation
      </a>
    </div>
    <?php if (empty($reservations)): ?>
      <div class="empty-state">
        <i class="fa-solid fa-calendar-xmark"></i>
        <p>Vous n'avez aucune réservation pour le moment.</p>
        <a href="/reservation.php?action=parkings" class="btn btn-primary">
          <i class="fa-solid fa-plus"></i> Faire une réservation
        </a>
      </div>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="table-reservations">
          <thead>
            <tr>
              <th>Parking</th><th>Place</th><th>Date début</th>
              <th>Durée</th><th>Prix total</th><th>Statut</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($reservations as $r): ?>
              <tr>
                <td><?= htmlspecialchars($r['nom_parking']) ?></td>
                <td><?= htmlspecialchars($r['numero_place']) ?></td>
                <td><?= date('d/m/Y H:i', strtotime($r['date_debut'])) ?></td>
                <td><?= $r['duree_heures'] ?>h</td>
                <td><?= number_format($r['prix_total'], 2) ?> €</td>
                <td>
                  <span class="statut statut-<?= htmlspecialchars($r['statut']) ?>">
                    <?= htmlspecialchars(ucfirst($r['statut'])) ?>
                  </span>
                </td>
                <td>
                  <?php if ($r['statut'] === 'confirmee'): ?>
                    <form method="post" action="/reservation.php?action=annuler" style="margin:0;">
                      <input type="hidden" name="id_reservation" value="<?= $r['id_reservation'] ?>">
                      <button type="submit" class="btn btn-danger btn-sm"
                              onclick="return confirm('Annuler cette réservation ?')">
                        <i class="fa-solid fa-xmark"></i> Annuler
                      </button>
                    </form>
                  <?php else: ?>
                    <span style="color:var(--text-muted);">—</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <div class="tab-panel <?= $activeTab === 'profil' ? 'active' : '' ?>">
    <?php if ($success): ?>
      <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
    <?php elseif ($error): ?>
      <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="profile-grid">
      <div class="profile-card">
        <div class="profile-card-header">
          <h3><i class="fa-solid fa-user"></i> Identité</h3>
        </div>
        <div class="profile-card-body">
          <form method="post" action="/profile.php?tab=profil">
            <input type="hidden" name="form_action" value="username">
            <div class="field-row">
              <span class="field-label">Nom d'utilisateur</span>
              <input type="text" name="username" class="field-input"
                     value="<?= htmlspecialchars($user['username']) ?>" required minlength="3">
            </div>
            <button type="submit" class="btn btn-primary btn-full">
              <i class="fa-solid fa-check"></i> Sauvegarder
            </button>
          </form>
          <form method="post" action="/profile.php?tab=profil" style="margin-top:20px;">
            <input type="hidden" name="form_action" value="email">
            <div class="field-row" style="padding-top:0;">
              <span class="field-label">Adresse e-mail</span>
              <input type="email" name="email" class="field-input"
                     value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary btn-full">
              <i class="fa-solid fa-check"></i> Sauvegarder
            </button>
          </form>
        </div>
      </div>

      <div class="profile-card">
        <div class="profile-card-header">
          <h3><i class="fa-solid fa-lock"></i> Mot de passe</h3>
        </div>
        <div class="profile-card-body">
          <form method="post" action="/profile.php?tab=profil">
            <input type="hidden" name="form_action" value="password">
            <div class="field-row">
              <span class="field-label">Mot de passe actuel</span>
              <input type="password" name="current_password" class="field-input" required>
            </div>
            <div class="field-row">
              <span class="field-label">Nouveau mot de passe</span>
              <input type="password" name="new_password" class="field-input" required minlength="8">
            </div>
            <div class="field-row">
              <span class="field-label">Confirmer</span>
              <input type="password" name="confirm_password" class="field-input" required>
            </div>
            <button type="submit" class="btn btn-primary btn-full">
              <i class="fa-solid fa-key"></i> Changer le mot de passe
            </button>
          </form>
        </div>
      </div>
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
