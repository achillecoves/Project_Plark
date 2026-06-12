<?php

require_once __DIR__ . "/config/database.php";

$db = new Database();
$pdo = $db->getConnection();

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $username = trim($_POST["username"]);
  $email    = trim($_POST["email"]);
  $password = $_POST["password"];

  $scoreEntropie = 0;

  if (strlen($password) >= 8) $scoreEntropie++;
  if (preg_match('/[A-Z]/', $password)) $scoreEntropie++;
  if (preg_match('/[a-z]/', $password)) $scoreEntropie++;
  if (preg_match('/[0-9]/', $password)) $scoreEntropie++;
  if (preg_match('/[^A-Za-z0-9]/', $password)) $scoreEntropie++;


  if (empty($username) || empty($email) || empty($password)) {
    $error = "Tous les champs sont obligatoires.";
  }

  elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Adresse email invalide.";
  } 
  
  elseif ($scoreEntropie <= 2) {
    $error = "Votre mot de passe n'est pas assez sécurisé";
  }
  
  else {
    $checkPassword = $pdo->prepare("SELECT id_user FROM user WHERE email = :email");
    $checkPassword->execute([":email" => $email]);

    $checkUsername = $pdo->prepare("SELECT id_user FROM user WHERE username = :username");
    $checkUsername->execute([":username" => $username]);

    if ($checkPassword->fetch()) {
      $error = "Cette adresse email est déjà utilisée.";
    }
    
    else if($checkUsername->fetch()) {
      $error = "Ce nom est déjà utilisée.";
    }
    
    else {
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $pdo->prepare("
        INSERT INTO user (username, email, password, role)
        VALUES (:username, :email, :password, :role)
      ");
      $stmt->execute([
        ":username" => $username,
        ":email"    => $email,
        ":password" => $hashedPassword,
        ":role"     => 'user'
      ]);
      $success = "Compte créé avec succès !";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Plark - Créer un compte</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.cdnfonts.com" />
  <link href="https://fonts.cdnfonts.com/css/satoshi" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <link rel="stylesheet" href="index.css">
  <link rel="stylesheet" href="register.css">
  <link rel="icon" type="image/png" href="img/logo.png">
</head>
<body>

<nav id="navbar">
  <a href="index.php" class="nav-logo">
    <div class="logo-icon">
      <img src="img/logo.png" alt="Logo Plark" />
    </div>
    Plark
    <div class="nav-separator" aria-hidden="true"></div>
  </a>

  <ul class="nav-links" id="navLinks">
    <li><a href="index.php#features">Fonctionnalités</a></li>
    <li><a href="index.php#how-it-works">Comment faire</a></li>
    <li><a href="index.php#pricing">Tarifs</a></li>
    <li class="nav-separator" aria-hidden="true"></li>
    <li><a href="#">Reserver</a></li>
    <li><a href="#">Contact</a></li>
  </ul>

  <div class="nav-actions" id="navActions">
    <a href="login.php" class="btn btn-ghost">Connexion</a>
    <a href="register.php" class="btn btn-primary">S'inscrire</a>
  </div>

  <button class="hamburger" id="hamburger" aria-label="Menu">
    <span></span><span></span><span></span>
  </button>
</nav>

<main class="auth-page">

  <div class="auth-right">
    <div class="auth-card">

      <div class="auth-card-header">
        <h1>Créer un compte</h1>
        <p>Déjà inscrit ? <a href="login.php">Se connecter</a></p>
      </div>

      <?php if ($error): ?>
        <div class="auth-alert auth-alert--error">
          <i class="fa-solid fa-circle-exclamation"></i>
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="auth-alert auth-alert--success">
          <i class="fa-solid fa-circle-check"></i>
          <?= htmlspecialchars($success) ?>
          <a href="login.php" class="alert-link">Se connecter →</a>
        </div>
      <?php endif; ?>

      <form method="POST" class="auth-form" id="registerForm" novalidate>

        <div class="form-group">
          <label for="username">Nom d'utilisateur</label>
          <div class="input-wrap">
            <i class="fa-solid fa-user input-icon"></i>
            <input
              type="text"
              id="username"
              name="username"
              placeholder="Votre nom d'utilisateur"
              value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
              required
            />
          </div>
        </div>

        <div class="form-group">
          <label for="email">Adresse email</label>
          <div class="input-wrap">
            <i class="fa-solid fa-envelope input-icon"></i>
            <input
              type="email"
              id="email"
              name="email"
              placeholder="Votre adresse e-mail"
              value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
              required
            />
          </div>
        </div>

        <div class="form-group">
          <label for="password">Mot de passe</label>
          <div class="input-wrap">
            <i class="fa-solid fa-lock input-icon"></i>
            <input
              type="password"
              id="password"
              name="password"
              placeholder="Votre mot de passe"
              required
            />
            <button type="button" class="toggle-pwd" id="togglePwd" aria-label="Afficher le mot de passe">
              <i class="fa-solid fa-eye" id="togglePwdIcon"></i>
            </button>
          </div>
          <div class="bar-entropie">
            <div class="bar" id="bar"></div>
          </div>
          <p id="bar-entropie-text">
          </p>
        </div>

        <button type="submit" class="btn btn-accent btn-full">
          Créer mon compte
          <i class="fa-solid fa-arrow-right"></i>
        </button>

      </form>

      <p class="auth-terms">
        En créant un compte, vous acceptez nos <a href="#">Conditions d'utilisation</a> et notre <a href="#">Politique de confidentialité</a>.
      </p>

    </div>
  </div>
</main>

<footer>
  <div class="footer-logo">Plark</div>
  <span class="footer-copy">© 2026 Achille Coves.</span>
</footer>

<script src="index.js"></script>
<script src="register.js"></script>
</body>
</html>
