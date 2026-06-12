<?php
session_start();
$isLoggedIn = isset($_SESSION['id_user']);
$username   = $_SESSION['username'] ?? '';
$role = $_SESSION['role'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Plark - Reservation Parking</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.cdnfonts.com" />
  <link href="https://fonts.cdnfonts.com/css/satoshi" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <link rel="stylesheet" href="index.css">
  <link rel="icon" type="image/png" href="img/logo.png">
</head>
<body>

<nav id="navbar">
  <a href="#" class="nav-logo">
    <div class="logo-icon">
        <img src="img/logo.png" alt="Logo Plark" />
    </div>
    Plark
    <div class="nav-separator" aria-hidden="true"></div>
  </a>

  <ul class="nav-links" id="navLinks">
    <li><a href="#features">Fonctionnalités</a></li>
    <li><a href="#how-it-works">Comment faire</a></li>
    <li><a href="#pricing">Tarifs</a></li>
    <li class="nav-separator" aria-hidden="true"></li>
    <li><a href="reservation.php">Réserver</a></li>
    <li><a href="#">Contact</a></li>
  </ul>

  <div class="nav-actions" id="navActions">
    <?php if ($isLoggedIn): ?>
      <?php if ($role === 'admin'): ?>
        <a href="admin.php" class="btn btn-ghost">
          <i class="fa-solid fa-screwdriver-wrench"></i>
          Admin
        </a>
      <?php endif; ?>
      <a href="profile.php" class="btn btn-ghost">
        <i class="fa-solid fa-user"></i>
        <?= htmlspecialchars($username) ?>
      </a>
      <a href="logout.php" class="btn btn-primary">Se déconnecter</a>
    <?php else: ?>
      <a href="login.php" class="btn btn-ghost">Connexion</a>
      <a href="register.php" class="btn btn-primary">S'inscrire</a>
    <?php endif; ?>
  </div>

  <button class="hamburger" id="hamburger" aria-label="Menu">
    <span></span><span></span><span></span>
  </button>
</nav>

<section class="hero" id="home">
  <div class="hero-content">

    <h1>Reservez votre place,<br /><span>en un seul click</span></h1>

    <p>Trouvez facilement une place de parking disponible, réservez-la instantanément et payez en toute sécurité depuis votre téléphone ou votre ordinateur.</p>

    <div class="hero-cta">
      <a href="register.php" class="btn btn-accent">Réserver une place</a>
      <div class="hero-stat">
      </div>
    </div>
  </div>
</section>

<section id="features">
  <div class="features-header">
    <span class="section-label">Fonctionnalités</span>
    <h2 class="section-title">Tout ce dont vous avez besoin</h2>
    <p class="section-sub">Une plateforme complète pour gérer votre stationnement sans effort.</p>
  </div>

  <div class="features-grid">
    <div class="feature-card">
      <div class="feature-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
      <h3>Disponibilité en temps réel</h3>
      <p>Visualisez les places libres et occupées instantanément, sans attendre ni tourner.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon"><i class="fa-solid fa-calendar-days"></i></div>
      <h3>Réservation à l'avance</h3>
      <p>Réservez votre place pour une durée définie, modifiez ou annulez facilement.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon"><i class="fa-solid fa-credit-card"></i></div>
      <h3>Paiement sécurisé</h3>
      <p>Payez par carte bancaire ou PayPal. Tarifs calculés automatiquement selon la durée.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon"><i class="fa-solid fa-bell"></i></div>
      <h3>Notifications & rappels</h3>
      <p>Recevez des alertes avant votre réservation et des notifications de disponibilité.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon"><i class="fa-solid fa-newspaper"></i></div>
      <h3>Historique complet</h3>
      <p>Consultez toutes vos réservations passées et vos factures depuis votre profil.</p>
    </div>
    <div class="feature-card">
      <div class="feature-icon"><i class="fa-solid fa-wheelchair-move"></i></div>
      <h3>Places adaptées</h3>
      <p>Des places normales, handicapées et réservées pour répondre à tous les besoins.</p>
    </div>
  </div>
</section>

<section id="how-it-works">
  <span class="section-label">Comment faire</span>
  <h2 class="section-title">Réservez en 4 étapes simples</h2>

  <div class="steps-wrapper">
    <div class="steps">
      <div class="step">
        <div class="step-num">1</div>
        <div class="step-content">
          <h4>Créez votre compte</h4>
          <p>Inscrivez-vous avec votre nom, email et numéro de téléphone. Gratuit et rapide.</p>
        </div>
      </div>
      <div class="step">
        <div class="step-num">2</div>
        <div class="step-content">
          <h4>Choisissez une place</h4>
          <p>Consultez la carte des places disponibles en temps réel et sélectionnez celle qui vous convient.</p>
        </div>
      </div>
      <div class="step">
        <div class="step-num">3</div>
        <div class="step-content">
          <h4>Définissez vos horaires</h4>
          <p>Choisissez la date, l'heure de début et la durée. Le tarif est calculé automatiquement.</p>
        </div>
      </div>
      <div class="step">
        <div class="step-num">4</div>
        <div class="step-content">
          <h4>Payez et c'est confirmé</h4>
          <p>Réglez en ligne et recevez votre confirmation par email. Votre place est assurée.</p>
        </div>
      </div>
    </div>

    <div class="steps-visual">
      <div class="receipt-header">Confirmation de réservation</div>
      <div class="receipt-row">
        <span class="receipt-label">Place</span>
        <span class="receipt-value">B-14 (Normale)</span>
      </div>
      <div class="receipt-row">
        <span class="receipt-label">Date</span>
        <span class="receipt-value">Demain, 09h00</span>
      </div>
      <div class="receipt-row">
        <span class="receipt-label">Durée</span>
        <span class="receipt-value">3 heures</span>
      </div>
      <div class="receipt-row">
        <span class="receipt-label">Tarif</span>
        <span class="receipt-value">2,50 € / heure</span>
      </div>
      <div class="receipt-total">
        <span>Total</span>
        <span>7,50 €</span>
      </div>
    </div>
  </div>
</section>

<section id="pricing">
  <div class="pricing-header">
    <span class="section-label">Tarifs</span>
    <h2 class="section-title">Des tarifs transparents</h2>
    <p class="section-sub">Le tarif est calculé automatiquement selon l'horaire et la durée de votre réservation.</p>
  </div>

  <div class="tarifs-grid">
    <div class="tarif-card">
      <div class="tarif-period">Journée</div>
      <div class="tarif-price">2,50€</div>
      <div class="tarif-unit">par heure (7h – 19h)</div>
      <ul class="tarif-features">
        <li>Lundi au vendredi</li>
        <li>Places normales & PMR</li>
        <li>Confirmation immédiate</li>
      </ul>
    </div>

    <div class="tarif-card featured">
      <div class="tarif-period">Nuit</div>
      <div class="tarif-price">1,50€</div>
      <div class="tarif-unit">par heure (19h – 7h)</div>
      <ul class="tarif-features">
        <li>Tous les jours</li>
        <li>Tarif réduit garanti</li>
        <li>Confirmation immédiate</li>
      </ul>
    </div>

    <div class="tarif-card">
      <div class="tarif-period">Week-end</div>
      <div class="tarif-price">2,00€</div>
      <div class="tarif-unit">par heure (Sam & Dim)</div>
      <ul class="tarif-features">
        <li>Samedi et dimanche</li>
        <li>Toutes les places</li>
        <li>Confirmation immédiate</li>
      </ul>
    </div>

    <div class="tarif-card">
      <div class="tarif-period">Journée complète</div>
      <div class="tarif-price">18€</div>
      <div class="tarif-unit">forfait 24h</div>
      <ul class="tarif-features">
        <li>Valable 24h consécutives</li>
        <li>Meilleure valeur</li>
        <li>Confirmation immédiate</li>
      </ul>
    </div>
  </div>
</section>

<section class="cta-section">
  <h2 class="section-title">Prêt à simplifier votre stationnement ?</h2>
  <p>Rejoignez des milliers d'utilisateurs qui réservent leur place en toute sérénité.</p>
  <a href="register.php" class="btn btn-accent">Créer un compte gratuitement</a>
</section>

<footer>
  <div class="footer-logo">Plark</div>
  <span class="footer-copy">© 2026 Achille Coves.</span>
</footer>
    <script src="index.js"></script>
</body>
</html>