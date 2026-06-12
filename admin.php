<?php
session_start();

if ($_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/controllers/AdminController.php';

$ctrl = new AdminController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    match($action) {
        'ajouter_parking'          => $ctrl->ajouterParking(),
        'modifier_parking'         => $ctrl->modifierParking(),
        'supprimer_parking'        => $ctrl->supprimerParking(),
        'ajouter_place'            => $ctrl->ajouterPlace(),
        'modifier_place'           => $ctrl->modifierPlace(),
        'supprimer_place'          => $ctrl->supprimerPlace(),
        'modifier_statut_resa'     => $ctrl->modifierStatutReservation(),
        'supprimer_reservation'    => $ctrl->supprimerReservation(),
        'modifier_user'            => $ctrl->modifierUser(),
        'supprimer_user'           => $ctrl->supprimerUser(),
        default                    => null
    };
    $tab = $_POST['tab'] ?? 'parkings';
    header("Location: admin.php?tab=$tab&success=1");
    exit;
}

$tab          = $_GET['tab'] ?? 'parkings';
$parkings     = $ctrl->listeParkings();
$places       = $ctrl->listePlaces();
$reservations = $ctrl->listeReservations();
$users        = $ctrl->listeUsers();
$success      = isset($_GET['success']);

$totalParkings     = count($parkings);
$totalPlaces       = count($places);
$totalReservations = count($reservations);
$totalUsers        = count($users);
$chiffreAffaires   = array_sum(array_column($reservations, 'prix_total'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Plark — Administration</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.cdnfonts.com/css/satoshi" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <link rel="stylesheet" href="admin.css">
</head>
<body>

<aside class="sidebar">
  <div class="sidebar-logo">
    <a href="index.php">
      <div class="logo-icon">
        <img src="img/logo.png" alt="Logo Plark" />
      </div>
    </a>
    <div>
      Plark
      <span class="sidebar-logo-sub">Administration</span>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-label">Gestion</div>
    <button class="nav-item <?= $tab === 'parkings' ? 'active' : '' ?>" onclick="switchTab('parkings')">
      <i class="fa-solid fa-square-parking"></i> Parkings
    </button>
    <button class="nav-item <?= $tab === 'places' ? 'active' : '' ?>" onclick="switchTab('places')">
      <i class="fa-solid fa-car"></i> Places
    </button>
    <button class="nav-item <?= $tab === 'reservations' ? 'active' : '' ?>" onclick="switchTab('reservations')">
      <i class="fa-solid fa-calendar-check"></i> Réservations
    </button>
    <button class="nav-item <?= $tab === 'users' ? 'active' : '' ?>" onclick="switchTab('users')">
      <i class="fa-solid fa-users"></i> Utilisateurs
    </button>
  </nav>

  <div class="sidebar-footer">
    <a href="index.php"><i class="fa-solid fa-arrow-left"></i> Retour au site</a>
  </div>
</aside>

<main class="main">

  <?php if ($success): ?>
    <div class="toast"><i class="fa-solid fa-check"></i> Action effectuée avec succès</div>
  <?php endif; ?>

  <div class="page-header">
    <h1 class="page-title">Tableau de bord <span>admin</span></h1>
    <p class="page-sub">Gérez vos parkings, places, réservations et utilisateurs</p>
  </div>

  <!-- Stats -->
  <div class="stats-grid">
    <div class="stat-card">
      <div class="stat-icon"><i class="fa-solid fa-square-parking"></i></div>
      <div class="stat-value"><?= $totalParkings ?></div>
      <div class="stat-label">Parkings</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon"><i class="fa-solid fa-car"></i></div>
      <div class="stat-value"><?= $totalPlaces ?></div>
      <div class="stat-label">Places</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon"><i class="fa-solid fa-calendar-check"></i></div>
      <div class="stat-value"><?= $totalReservations ?></div>
      <div class="stat-label">Réservations</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon orange"><i class="fa-solid fa-euro-sign"></i></div>
      <div class="stat-value"><?= number_format($chiffreAffaires, 2, ',', ' ') ?>€</div>
      <div class="stat-label">Chiffre d'affaires</div>
    </div>
    <div class="stat-card">
      <div class="stat-icon red"><i class="fa-solid fa-users"></i></div>
      <div class="stat-value"><?= $totalUsers ?></div>
      <div class="stat-label">Utilisateurs</div>
    </div>
  </div>

  <!-- ══════════════ PARKINGS ══════════════ -->
  <div id="section-parkings" class="section <?= $tab === 'parkings' ? 'active' : '' ?>">
    <div class="section-toolbar">
      <span class="section-title">Parkings <span style="color:var(--text-muted);font-weight:400">(<?= $totalParkings ?>)</span></span>
      <button class="btn btn-primary" onclick="openModal('modal-add-parking')">
        <i class="fa-solid fa-plus"></i> Ajouter
      </button>
    </div>

    <div class="table-wrap">
      <?php if (empty($parkings)): ?>
        <div class="empty-state"><i class="fa-solid fa-square-parking"></i>Aucun parking</div>
      <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>#ID</th>
            <th>Nom</th>
            <th>Adresse</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($parkings as $p): ?>
          <tr>
            <td class="mono"><?= $p['id_parking'] ?></td>
            <td><strong><?= htmlspecialchars($p['nom']) ?></strong></td>
            <td style="color:var(--text-muted)"><?= htmlspecialchars($p['adresse']) ?></td>
            <td>
              <div class="actions">
                <button class="btn btn-ghost btn-sm" onclick='openEditParking(<?= json_encode($p) ?>)'>
                  <i class="fa-solid fa-pen"></i> Modifier
                </button>
                <form method="POST" onsubmit="return confirm('Supprimer ce parking ?')">
                  <input type="hidden" name="action" value="supprimer_parking">
                  <input type="hidden" name="tab" value="parkings">
                  <input type="hidden" name="id_parking" value="<?= $p['id_parking'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </div>

  <!-- ══════════════ PLACES ══════════════ -->
  <div id="section-places" class="section <?= $tab === 'places' ? 'active' : '' ?>">
    <div class="section-toolbar">
      <span class="section-title">Places <span style="color:var(--text-muted);font-weight:400">(<?= $totalPlaces ?>)</span></span>
      <div style="display:flex;gap:10px">
        <div class="search-box">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" id="search-places" placeholder="Rechercher..." oninput="filterTable('places')">
        </div>
        <button class="btn btn-primary" onclick="openModal('modal-add-place')">
          <i class="fa-solid fa-plus"></i> Ajouter
        </button>
      </div>
    </div>

    <div class="table-wrap">
      <table id="table-places">
        <thead>
          <tr>
            <th>#ID</th>
            <th>Parking</th>
            <th>Numéro</th>
            <th>Type</th>
            <th>Prix/h</th>
            <th>Statut</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($places as $pl): ?>
          <tr>
            <td class="mono"><?= $pl['id_place'] ?></td>
            <td><?= htmlspecialchars($pl['nom_parking']) ?></td>
            <td class="mono"><strong><?= htmlspecialchars($pl['numero_place']) ?></strong></td>
            <td><span class="badge badge-<?= $pl['type_place'] ?>"><?= $pl['type_place'] ?></span></td>
            <td class="mono"><?= number_format($pl['prix_heure'], 2) ?>€</td>
            <td>
              <?php if ($pl['disponible']): ?>
                <span class="badge badge-dispo">Disponible</span>
              <?php else: ?>
                <span class="badge badge-indispo">Occupée</span>
              <?php endif; ?>
            </td>
            <td>
              <div class="actions">
                <button class="btn btn-ghost btn-sm" onclick='openEditPlace(<?= json_encode($pl) ?>, <?= json_encode($parkings) ?>)'>
                  <i class="fa-solid fa-pen"></i> Modifier
                </button>
                <form method="POST" onsubmit="return confirm('Supprimer cette place ?')">
                  <input type="hidden" name="action" value="supprimer_place">
                  <input type="hidden" name="tab" value="places">
                  <input type="hidden" name="id_place" value="<?= $pl['id_place'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- ══════════════ RÉSERVATIONS ══════════════ -->
  <div id="section-reservations" class="section <?= $tab === 'reservations' ? 'active' : '' ?>">
    <div class="section-toolbar">
      <span class="section-title">Réservations <span style="color:var(--text-muted);font-weight:400">(<?= $totalReservations ?>)</span></span>
      <div class="search-box">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="search-resa" placeholder="Rechercher..." oninput="filterTable('resa')">
      </div>
    </div>

    <div class="table-wrap">
      <?php if (empty($reservations)): ?>
        <div class="empty-state"><i class="fa-solid fa-calendar-check"></i>Aucune réservation</div>
      <?php else: ?>
      <table id="table-resa">
        <thead>
          <tr>
            <th>#ID</th>
            <th>Utilisateur</th>
            <th>Parking / Place</th>
            <th>Début</th>
            <th>Durée</th>
            <th>Total</th>
            <th>Statut</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($reservations as $r): ?>
          <tr>
            <td class="mono"><?= $r['id_reservation'] ?></td>
            <td>
              <strong><?= htmlspecialchars($r['username']) ?></strong>
              <div style="font-size:12px;color:var(--text-muted)"><?= htmlspecialchars($r['email']) ?></div>
            </td>
            <td>
              <?= htmlspecialchars($r['nom_parking']) ?>
              <div class="mono" style="font-size:12px;color:var(--text-muted)"><?= htmlspecialchars($r['numero_place']) ?></div>
            </td>
            <td class="mono" style="font-size:12px"><?= date('d/m/Y H:i', strtotime($r['date_debut'])) ?></td>
            <td><?= $r['duree_heures'] ?>h</td>
            <td class="mono"><strong><?= number_format($r['prix_total'], 2) ?>€</strong></td>
            <td><span class="badge badge-<?= $r['statut'] ?>"><?= str_replace('_', ' ', $r['statut']) ?></span></td>
            <td>
              <div class="actions">
                <button class="btn btn-ghost btn-sm" onclick='openEditResa(<?= json_encode($r) ?>)'>
                  <i class="fa-solid fa-pen"></i>
                </button>
                <form method="POST" onsubmit="return confirm('Supprimer cette réservation ?')">
                  <input type="hidden" name="action" value="supprimer_reservation">
                  <input type="hidden" name="tab" value="reservations">
                  <input type="hidden" name="id_reservation" value="<?= $r['id_reservation'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </div>

  <!-- ══════════════ UTILISATEURS ══════════════ -->
  <div id="section-users" class="section <?= $tab === 'users' ? 'active' : '' ?>">
    <div class="section-toolbar">
      <span class="section-title">Utilisateurs <span style="color:var(--text-muted);font-weight:400">(<?= $totalUsers ?>)</span></span>
      <div class="search-box">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" id="search-users" placeholder="Rechercher..." oninput="filterTable('users')">
      </div>
    </div>

    <div class="table-wrap">
      <?php if (empty($users)): ?>
        <div class="empty-state"><i class="fa-solid fa-users"></i>Aucun utilisateur</div>
      <?php else: ?>
      <table id="table-users">
        <thead>
          <tr>
            <th>#ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Rôle</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
          <tr>
            <td class="mono"><?= $u['id_user'] ?></td>
            <td><strong><?= htmlspecialchars($u['username']) ?></strong></td>
            <td style="color:var(--text-muted)"><?= htmlspecialchars($u['email']) ?></td>
            <td>
              <?php if ($u['role'] === 'admin'): ?>
                <span class="badge badge-electrique">Admin</span>
              <?php else: ?>
                <span class="badge badge-standard">User</span>
              <?php endif; ?>
            </td>
            <td>
              <div class="actions">
                <button class="btn btn-ghost btn-sm" onclick='openEditUser(<?= json_encode($u) ?>)'>
                  <i class="fa-solid fa-pen"></i> Modifier
                </button>
                <?php if ($u['id_user'] !== (int)$_SESSION['id_user']): ?>
                <form method="POST" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                  <input type="hidden" name="action" value="supprimer_user">
                  <input type="hidden" name="tab" value="users">
                  <input type="hidden" name="id_user" value="<?= $u['id_user'] ?>">
                  <button type="submit" class="btn btn-danger btn-sm">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </div>
  </div>

</main>

<!-- ══════════════ MODALS ══════════════ -->

<!-- Ajouter Parking -->
<div class="modal-overlay" id="modal-add-parking">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Ajouter un parking</span>
      <button class="modal-close" onclick="closeModal('modal-add-parking')">×</button>
    </div>
    <div class="modal-body">
      <form method="POST">
        <input type="hidden" name="action" value="ajouter_parking">
        <input type="hidden" name="tab" value="parkings">
        <div class="form-group">
          <label>Nom</label>
          <input type="text" name="nom" required placeholder="Ex: Parking Centre">
        </div>
        <div class="form-group">
          <label>Adresse</label>
          <input type="text" name="adresse" required placeholder="Ex: 12 Rue de la Paix, Paris">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost" onclick="closeModal('modal-add-parking')">Annuler</button>
          <button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Ajouter</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modifier Parking -->
<div class="modal-overlay" id="modal-edit-parking">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Modifier le parking</span>
      <button class="modal-close" onclick="closeModal('modal-edit-parking')">×</button>
    </div>
    <div class="modal-body">
      <form method="POST">
        <input type="hidden" name="action" value="modifier_parking">
        <input type="hidden" name="tab" value="parkings">
        <input type="hidden" name="id_parking" id="edit-parking-id">
        <div class="form-group">
          <label>Nom</label>
          <input type="text" name="nom" id="edit-parking-nom" required>
        </div>
        <div class="form-group">
          <label>Adresse</label>
          <input type="text" name="adresse" id="edit-parking-adresse" required>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost" onclick="closeModal('modal-edit-parking')">Annuler</button>
          <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Ajouter Place -->
<div class="modal-overlay" id="modal-add-place">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Ajouter une place</span>
      <button class="modal-close" onclick="closeModal('modal-add-place')">×</button>
    </div>
    <div class="modal-body">
      <form method="POST">
        <input type="hidden" name="action" value="ajouter_place">
        <input type="hidden" name="tab" value="places">
        <div class="form-group">
          <label>Parking</label>
          <select name="id_parking" required>
            <?php foreach ($parkings as $p): ?>
              <option value="<?= $p['id_parking'] ?>"><?= htmlspecialchars($p['nom']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Numéro</label>
            <input type="text" name="numero_place" required placeholder="Ex: A-01">
          </div>
          <div class="form-group">
            <label>Prix / heure (€)</label>
            <input type="number" name="prix_heure" step="0.01" min="0" required placeholder="2.50">
          </div>
        </div>
        <div class="form-group">
          <label>Type</label>
          <select name="type_place">
            <option value="standard">Standard</option>
            <option value="handicape">Handicapé</option>
            <option value="electrique">Électrique</option>
            <option value="moto">Moto</option>
          </select>
        </div>
        <div class="form-group">
          <div class="checkbox-row">
            <input type="checkbox" name="disponible" id="add-disponible" checked>
            <label for="add-disponible">Disponible</label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost" onclick="closeModal('modal-add-place')">Annuler</button>
          <button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Ajouter</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modifier Place -->
<div class="modal-overlay" id="modal-edit-place">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Modifier la place</span>
      <button class="modal-close" onclick="closeModal('modal-edit-place')">×</button>
    </div>
    <div class="modal-body">
      <form method="POST">
        <input type="hidden" name="action" value="modifier_place">
        <input type="hidden" name="tab" value="places">
        <input type="hidden" name="id_place" id="edit-place-id">
        <div class="form-group">
          <label>Parking</label>
          <select name="id_parking" id="edit-place-parking" required></select>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Numéro</label>
            <input type="text" name="numero_place" id="edit-place-numero" required>
          </div>
          <div class="form-group">
            <label>Prix / heure (€)</label>
            <input type="number" name="prix_heure" id="edit-place-prix" step="0.01" min="0" required>
          </div>
        </div>
        <div class="form-group">
          <label>Type</label>
          <select name="type_place" id="edit-place-type">
            <option value="standard">Standard</option>
            <option value="handicape">Handicapé</option>
            <option value="electrique">Électrique</option>
            <option value="moto">Moto</option>
          </select>
        </div>
        <div class="form-group">
          <div class="checkbox-row">
            <input type="checkbox" name="disponible" id="edit-place-dispo">
            <label for="edit-place-dispo">Disponible</label>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost" onclick="closeModal('modal-edit-place')">Annuler</button>
          <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modifier Réservation -->
<div class="modal-overlay" id="modal-edit-resa">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Modifier la réservation</span>
      <button class="modal-close" onclick="closeModal('modal-edit-resa')">×</button>
    </div>
    <div class="modal-body">
      <form method="POST">
        <input type="hidden" name="action" value="modifier_statut_resa">
        <input type="hidden" name="tab" value="reservations">
        <input type="hidden" name="id_reservation" id="edit-resa-id">
        <div class="form-group">
          <label>Statut</label>
          <select name="statut" id="edit-resa-statut">
            <option value="en_attente">En attente</option>
            <option value="confirmee">Confirmée</option>
            <option value="annulee">Annulée</option>
            <option value="terminee">Terminée</option>
          </select>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost" onclick="closeModal('modal-edit-resa')">Annuler</button>
          <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modifier Utilisateur -->
<div class="modal-overlay" id="modal-edit-user">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Modifier l'utilisateur</span>
      <button class="modal-close" onclick="closeModal('modal-edit-user')">×</button>
    </div>
    <div class="modal-body">
      <form method="POST">
        <input type="hidden" name="action" value="modifier_user">
        <input type="hidden" name="tab" value="users">
        <input type="hidden" name="id_user" id="edit-user-id">
        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" id="edit-user-username" required>
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="text" name="email" id="edit-user-email" required>
        </div>
        <div class="form-group">
          <label>Rôle</label>
          <select name="role" id="edit-user-role">
            <option value="user">User</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-ghost" onclick="closeModal('modal-edit-user')">Annuler</button>
          <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  function switchTab(name) {
    document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
    document.querySelectorAll('.nav-item').forEach(n => n.classList.remove('active'));
    document.getElementById('section-' + name).classList.add('active');
    event.currentTarget.classList.add('active');
    history.replaceState(null, '', '?tab=' + name);
  }

  function openModal(id) { document.getElementById(id).classList.add('open'); }
  function closeModal(id) { document.getElementById(id).classList.remove('open'); }

  document.querySelectorAll('.modal-overlay').forEach(m => {
    m.addEventListener('click', e => { if (e.target === m) m.classList.remove('open'); });
  });

  function openEditParking(p) {
    document.getElementById('edit-parking-id').value      = p.id_parking;
    document.getElementById('edit-parking-nom').value     = p.nom;
    document.getElementById('edit-parking-adresse').value = p.adresse;
    openModal('modal-edit-parking');
  }

  function openEditPlace(pl, parkings) {
    document.getElementById('edit-place-id').value      = pl.id_place;
    document.getElementById('edit-place-numero').value  = pl.numero_place;
    document.getElementById('edit-place-prix').value    = pl.prix_heure;
    document.getElementById('edit-place-type').value    = pl.type_place;
    document.getElementById('edit-place-dispo').checked = pl.disponible == 1;

    const sel = document.getElementById('edit-place-parking');
    sel.innerHTML = parkings.map(pk =>
      `<option value="${pk.id_parking}" ${pk.id_parking == pl.id_parking ? 'selected' : ''}>${pk.nom}</option>`
    ).join('');

    openModal('modal-edit-place');
  }

  function openEditResa(r) {
    document.getElementById('edit-resa-id').value     = r.id_reservation;
    document.getElementById('edit-resa-statut').value = r.statut;
    openModal('modal-edit-resa');
  }

  function openEditUser(u) {
    document.getElementById('edit-user-id').value       = u.id_user;
    document.getElementById('edit-user-username').value = u.username;
    document.getElementById('edit-user-email').value    = u.email;
    document.getElementById('edit-user-role').value     = u.role;
    openModal('modal-edit-user');
  }

  function filterTable(which) {
    const query = document.getElementById('search-' + which).value.toLowerCase();
    const rows  = document.querySelectorAll('#table-' + which + ' tbody tr');
    rows.forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(query) ? '' : 'none';
    });
  }
</script>
</body>
</html>
