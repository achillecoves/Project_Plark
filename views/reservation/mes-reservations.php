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
  <title>Plark – Mes réservations</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.cdnfonts.com" />
  <link href="https://fonts.cdnfonts.com/css/satoshi" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <link rel="icon" type="image/png" href="/img/logo.png">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --color-white:       #FFFFFF;
      --color-surface:     #F7F6F3;
      --color-green-light: #98C9A3;
      --color-green:       #5BAE6E;
      --color-text:        #2F3437;
      --color-border:      #E6E6E6;
      --primary:           var(--color-text);
      --accent:            var(--color-green);
      --surface:           var(--color-surface);
      --white:             var(--color-white);
      --text-muted:        #6b7b80;
      --border:            var(--color-border);
      --font-display:      'Satoshi', sans-serif;
      --font-body:         'Inter', sans-serif;
      --nav-height:        72px;
    }

    html { scroll-behavior: smooth; }

    body { font-family: var(--font-body); background: var(--surface); color: var(--primary); }

    /* ── Navbar ── */
    nav {
      position: fixed;
      top: 0; left: 0; right: 0;
      height: var(--nav-height);
      background: var(--white);
      border-bottom: 1px solid var(--border);
      display: flex; align-items: center;
      justify-content: space-between;
      padding: 0 5%; z-index: 100;
      transition: box-shadow 0.3s;
    }

    nav.scrolled { box-shadow: 0 2px 20px rgba(0,0,0,0.08); }

    .nav-logo {
      font-family: var(--font-display);
      font-weight: 800; font-size: 1.5rem;
      color: var(--primary); text-decoration: none;
      display: flex; align-items: center; gap: 10px;
    }

    .logo-icon {
      width: 36px; height: 36px; background: transparent;
      border-radius: 8px; display: flex; align-items: center; justify-content: center;
    }

    .logo-icon img { width: 150%; height: 150%; object-fit: contain; border-radius: 6px; }

    .nav-links { display: flex; align-items: center; gap: 36px; list-style: none; }

    .nav-links a {
      text-decoration: none; color: var(--text-muted);
      font-size: 0.9rem; font-weight: 500; transition: color 0.2s;
    }

    .nav-links a:hover { color: var(--primary); }

    .nav-actions { display: flex; align-items: center; gap: 12px; }

    .btn {
      font-family: var(--font-body);
      font-size: 0.875rem; font-weight: 500;
      padding: 10px 22px; border-radius: 8px;
      cursor: pointer; text-decoration: none; border: none;
      transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px;
    }

    .btn-ghost { background: transparent; color: var(--primary); border: 1.5px solid var(--border); }
    .btn-ghost:hover { border-color: var(--primary); }
    .btn-primary { background: var(--primary); color: var(--white); }
    .btn-primary:hover { background: var(--color-green); transform: translateY(-1px); }
    .btn-danger { background: #ef4444; color: var(--white); border: none; }
    .btn-danger:hover { background: #dc2626; transform: translateY(-1px); }

    /* ── Hero ── */
    .page-hero {
      background: var(--white);
      border-bottom: 1px solid var(--border);
      padding: calc(var(--nav-height) + 48px) 8% 48px;
    }

    .page-hero-inner {
      display: flex; align-items: center;
      justify-content: space-between; flex-wrap: wrap; gap: 16px;
    }

    .section-label {
      display: inline-block;
      font-size: 0.75rem; font-weight: 600;
      letter-spacing: 0.12em; text-transform: uppercase;
      color: var(--color-green); margin-bottom: 0.75rem;
    }

    .page-hero h1 {
      font-family: var(--font-display);
      font-size: clamp(1.8rem, 3vw, 2.4rem);
      font-weight: 800; color: var(--primary); margin-top: 4px;
    }

    .page-hero p { color: var(--text-muted); font-size: 0.95rem; margin-top: 6px; }

    /* ── Contenu ── */
    .reservations-section { padding: 48px 8% 100px; }

    .section-header {
      display: flex; align-items: center;
      justify-content: space-between; margin-bottom: 28px;
    }

    .section-header h2 {
      font-family: var(--font-display);
      font-size: 1.25rem; font-weight: 700; color: var(--primary);
    }

    /* ── Tableau ── */
    .table-wrapper {
      background: var(--white);
      border: 1px solid var(--border);
      border-radius: 16px; overflow: hidden;
    }

    .table-reservations {
      width: 100%; border-collapse: collapse; font-size: 0.9rem;
    }

    .table-reservations thead { background: var(--primary); }

    .table-reservations thead th {
      padding: 14px 20px; text-align: left;
      font-family: var(--font-display); font-weight: 600;
      font-size: 0.8rem; text-transform: uppercase;
      letter-spacing: 0.06em; color: rgba(255,255,255,0.6);
    }

    .table-reservations tbody tr {
      border-bottom: 1px solid var(--border);
      transition: background 0.15s;
    }

    .table-reservations tbody tr:last-child { border-bottom: none; }
    .table-reservations tbody tr:hover { background: var(--surface); }

    .table-reservations tbody td {
      padding: 16px 20px; color: var(--primary); vertical-align: middle;
    }

    /* Badges statut */
    .statut {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 4px 12px; border-radius: 100px;
      font-size: 0.78rem; font-weight: 600;
    }

    .statut::before {
      content: ''; width: 6px; height: 6px;
      border-radius: 50%; background: currentColor;
    }

    .statut-confirmee {
      background: rgba(91,174,110,0.1);
      color: var(--color-green);
      border: 1px solid rgba(91,174,110,0.25);
    }

    .statut-annulee {
      background: rgba(239,68,68,0.08);
      color: #ef4444;
      border: 1px solid rgba(239,68,68,0.2);
    }

    .statut-terminee {
      background: rgba(107,123,128,0.08);
      color: var(--text-muted);
      border: 1px solid rgba(107,123,128,0.2);
    }

    /* ── Empty state ── */
    .empty-state {
      text-align: center; padding: 80px 20px;
      color: var(--text-muted);
      background: var(--white);
      border: 1px solid var(--border);
      border-radius: 16px;
    }

    .empty-state i { font-size: 3rem; color: var(--border); margin-bottom: 16px; display: block; }
    .empty-state p { font-size: 1rem; margin-bottom: 24px; }

    /* ── Footer ── */
    footer {
      background: var(--primary);
      border-top: 1px solid rgba(255,255,255,0.08);
      padding: 48px 8%;
      display: flex; align-items: center;
      justify-content: space-between; flex-wrap: wrap; gap: 20px;
    }

    .footer-logo { font-family: var(--font-display); font-weight: 800; font-size: 1.2rem; color: var(--white); }
    .footer-copy { color: rgba(255,255,255,0.3); font-size: 0.8rem; }

    @media (max-width: 768px) {
      .table-wrapper { overflow-x: auto; }
      .table-reservations { min-width: 640px; }
    }
  </style>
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
      <span class="section-label">Mon compte</span>
      <h1>Mes réservations</h1>
      <p>Consultez et gérez l'ensemble de vos réservations.</p>
    </div>
  </div>
</div>

<section class="reservations-section">
  <div class="section-header">
    <h2><?= count($reservations) ?> réservation<?= count($reservations) > 1 ? 's' : '' ?></h2>
    <a href="/reservation.php?action=parkings" class="btn btn-primary">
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
            <th>Parking</th>
            <th>Place</th>
            <th>Date début</th>
            <th>Durée</th>
            <th>Prix total</th>
            <th>Statut</th>
            <th>Action</th>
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
                    <button type="submit" class="btn btn-danger"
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