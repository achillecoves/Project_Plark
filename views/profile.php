<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$username = $_SESSION['username'] ?? '';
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
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --color-white:   #FFFFFF;
      --color-surface: #F7F6F3;
      --color-green:   #5BAE6E;
      --color-text:    #2F3437;
      --color-border:  #E6E6E6;
      --primary:       var(--color-text);
      --surface:       var(--color-surface);
      --white:         var(--color-white);
      --text-muted:    #6b7b80;
      --border:        var(--color-border);
      --font-display:  'Satoshi', sans-serif;
      --font-body:     'Inter', sans-serif;
      --nav-height:    72px;
    }

    html { scroll-behavior: smooth; }
    body { font-family: var(--font-body); background: var(--surface); color: var(--primary); }

    /* ── Navbar ── */
    nav.topnav {
      position: fixed; top: 0; left: 0; right: 0; z-index: 100;
      height: var(--nav-height); background: var(--white);
      border-bottom: 1px solid var(--border);
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 5%; transition: box-shadow 0.3s;
    }
    nav.topnav.scrolled { box-shadow: 0 2px 20px rgba(0,0,0,0.08); }
    .nav-logo {
      font-family: var(--font-display); font-weight: 800; font-size: 1.5rem;
      color: var(--primary); text-decoration: none;
      display: flex; align-items: center; gap: 10px;
    }
    .logo-icon { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; }
    .logo-icon img { width: 150%; height: 150%; object-fit: contain; border-radius: 6px; }
    .nav-links { display: flex; align-items: center; gap: 36px; list-style: none; }
    .nav-links a { text-decoration: none; color: var(--text-muted); font-size: 0.9rem; font-weight: 500; transition: color 0.2s; }
    .nav-links a:hover { color: var(--primary); }
    .nav-actions { display: flex; align-items: center; gap: 12px; }

    .btn {
      font-family: var(--font-body); font-size: 0.875rem; font-weight: 500;
      padding: 10px 22px; border-radius: 8px; cursor: pointer;
      text-decoration: none; border: none; transition: all 0.2s;
      display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-ghost { background: transparent; color: var(--primary); border: 1.5px solid var(--border); }
    .btn-ghost:hover { border-color: var(--primary); }
    .btn-primary { background: var(--primary); color: var(--white); }
    .btn-primary:hover { background: var(--color-green); transform: translateY(-1px); }
    .btn-danger { background: #ef4444; color: var(--white); border: none; }
    .btn-danger:hover { background: #dc2626; transform: translateY(-1px); }
    .btn-sm { padding: 7px 16px; font-size: 0.82rem; }
    .btn-full { width: 100%; justify-content: center; margin-top: 16px; }

    /* ── Hero : pousse le contenu sous la navbar fixe ── */
    .page-hero {
      background: var(--white);
      border-bottom: 1px solid var(--border);
      padding-top: calc(var(--nav-height) + 48px); /* espace sous la navbar */
      padding-left: 8%; padding-right: 8%;
      padding-bottom: 0;
    }
    .section-label {
      display: inline-block; font-size: 0.75rem; font-weight: 600;
      letter-spacing: 0.12em; text-transform: uppercase;
      color: var(--color-green); margin-bottom: 0.75rem;
    }
    .page-hero h1 {
      font-family: var(--font-display); font-size: clamp(1.8rem, 3vw, 2.4rem);
      font-weight: 800; margin-top: 4px;
    }
    .page-hero p { color: var(--text-muted); font-size: 0.95rem; margin-top: 6px; margin-bottom: 28px; }

    /* ── Tabs ── */
    .tabs {
      display: flex; border-top: 1px solid var(--border);
    }
    .tab-btn {
      font-family: var(--font-body); font-size: 0.875rem; font-weight: 500;
      color: var(--text-muted); background: none; border: none; border-bottom: 2px solid transparent;
      cursor: pointer; padding: 14px 28px; margin-bottom: -1px;
      display: flex; align-items: center; gap: 8px;
      text-decoration: none; transition: color 0.2s, border-color 0.2s;
    }
    .tab-btn:hover { color: var(--primary); }
    .tab-btn.active { color: var(--primary); border-bottom-color: var(--primary); font-weight: 600; }

    /* ── Contenu ── */
    .page-content { padding: 40px 8% 100px; }

    /* ── Alerts ── */
    .alert {
      padding: 14px 20px; border-radius: 10px; font-size: 0.88rem; font-weight: 500;
      display: flex; align-items: center; gap: 10px; margin-bottom: 28px;
    }
    .alert-success { background: rgba(91,174,110,0.1); color: var(--color-green); border: 1px solid rgba(91,174,110,0.25); }
    .alert-error   { background: rgba(239,68,68,0.08); color: #ef4444; border: 1px solid rgba(239,68,68,0.2); }

    /* ── Profil grid ── */
    .profile-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
    .profile-card { background: var(--white); border: 1px solid var(--border); border-radius: 16px; overflow: hidden; }
    .profile-card-header { padding: 20px 24px 18px; border-bottom: 1px solid var(--border); }
    .profile-card-header h3 {
      font-family: var(--font-display); font-size: 0.95rem; font-weight: 700;
      display: flex; align-items: center; gap: 8px;
    }
    .profile-card-header h3 i { color: var(--color-green); font-size: 0.9rem; }
    .profile-card-body { padding: 24px; }

    .field-row { display: flex; flex-direction: column; gap: 6px; padding: 14px 0; border-bottom: 1px solid var(--border); }
    .field-row:first-child { padding-top: 0; }
    .field-row:last-child { border-bottom: none; padding-bottom: 0; }
    .field-label { font-size: 0.72rem; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: var(--text-muted); }
    .field-input {
      width: 100%; font-family: var(--font-body); font-size: 0.875rem; color: var(--primary);
      background: var(--surface); border: 1.5px solid var(--border);
      border-radius: 8px; padding: 9px 12px; outline: none; transition: border-color 0.2s;
    }
    .field-input:focus { border-color: var(--color-green); }

    /* ── Réservations ── */
    .reservations-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
    .reservations-header h2 { font-family: var(--font-display); font-size: 1.15rem; font-weight: 700; }

    .table-wrapper { background: var(--white); border: 1px solid var(--border); border-radius: 16px; overflow: hidden; }
    .table-reservations { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
    .table-reservations thead { background: var(--primary); }
    .table-reservations thead th {
      padding: 13px 18px; text-align: left;
      font-family: var(--font-display); font-weight: 600; font-size: 0.75rem;
      text-transform: uppercase; letter-spacing: 0.06em; color: rgba(255,255,255,0.55);
    }
    .table-reservations tbody tr { border-bottom: 1px solid var(--border); transition: background 0.15s; }
    .table-reservations tbody tr:last-child { border-bottom: none; }
    .table-reservations tbody tr:hover { background: var(--surface); }
    .table-reservations tbody td { padding: 14px 18px; vertical-align: middle; }

    .statut { display: inline-flex; align-items: center; gap: 6px; padding: 4px 11px; border-radius: 100px; font-size: 0.76rem; font-weight: 600; }
    .statut::before { content: ''; width: 6px; height: 6px; border-radius: 50%; background: currentColor; }
    .statut-confirmee { background: rgba(91,174,110,0.1); color: var(--color-green); border: 1px solid rgba(91,174,110,0.25); }
    .statut-annulee   { background: rgba(239,68,68,0.08); color: #ef4444; border: 1px solid rgba(239,68,68,0.2); }
    .statut-terminee  { background: rgba(107,123,128,0.08); color: var(--text-muted); border: 1px solid rgba(107,123,128,0.2); }

    .empty-state { text-align: center; padding: 60px 20px; color: var(--text-muted); background: var(--white); border: 1px solid var(--border); border-radius: 16px; }
    .empty-state i { font-size: 2.5rem; color: var(--border); margin-bottom: 14px; display: block; }
    .empty-state p { margin-bottom: 20px; }

    .tab-panel { display: none; }
    .tab-panel.active { display: block; }

    /* ── Footer ── */
    footer {
      background: var(--primary); border-top: 1px solid rgba(255,255,255,0.08);
      padding: 48px 8%; display: flex; align-items: center;
      justify-content: space-between; flex-wrap: wrap; gap: 20px;
    }
    .footer-logo { font-family: var(--font-display); font-weight: 800; font-size: 1.2rem; color: var(--white); }
    .footer-copy { color: rgba(255,255,255,0.3); font-size: 0.8rem; }

    @media (max-width: 768px) {
      .profile-grid { grid-template-columns: 1fr; }
      .table-wrapper { overflow-x: auto; }
      .table-reservations { min-width: 580px; }
    }
  </style>
</head>
<body>

<nav class="topnav" id="navbar">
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
    <a href="/profile.php" class="btn btn-ghost"><i class="fa-solid fa-user"></i> <?= htmlspecialchars($username) ?></a>
    <a href="/logout.php" class="btn btn-primary">Se déconnecter</a>
  </div>
</nav>

<!-- Hero : titre puis tabs -->
<div class="page-hero">
  <span class="section-label">Mon compte</span>
  <h1><?= htmlspecialchars($username) ?></h1>
  <p>Gérez vos informations et consultez vos réservations.</p>
  <div class="tabs">
    <a href="/profile.php?tab=reservations" class="tab-btn <?= $activeTab === 'reservations' ? 'active' : '' ?>">
      <i class="fa-solid fa-calendar-check"></i>
      Mes réservations
      <?php if (!empty($reservations)): ?>
        <span style="background:var(--color-green);color:#fff;font-size:0.7rem;font-weight:700;padding:1px 8px;border-radius:100px;">
          <?= count($reservations) ?>
        </span>
      <?php endif; ?>
    </a>
    <a href="/profile.php?tab=profil" class="tab-btn <?= $activeTab === 'profil' ? 'active' : '' ?>">
      <i class="fa-solid fa-pen-to-square"></i>
      Modifier mon profil
    </a>
  </div>
</div>

<div class="page-content">

  <!-- Onglet Réservations -->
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

  <!-- Onglet Profil -->
  <div class="tab-panel <?= $activeTab === 'profil' ? 'active' : '' ?>">
    <?php if ($success): ?>
      <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?></div>
    <?php elseif ($error): ?>
      <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="profile-grid">
      <!-- Identité -->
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

      <!-- Mot de passe -->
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
  window.addEventListener('scroll', () => {
    document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 10);
  });
</script>
</body>
</html>&