<?php

require_once __DIR__ . "/config/database.php";

$db  = new Database();
$pdo = $db->getConnection();

$error   = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

  $email    = trim($_POST["email"]);
  $password = $_POST["password"];
  $remember = isset($_POST["remember"]);

  if (empty($email) || empty($password)) {
    $error = "Tous les champs sont obligatoires.";
  }

  elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Adresse email invalide.";
  }

  else {
    $stmt = $pdo->prepare("SELECT id_user, username, password, role FROM user WHERE email = :email");
    $stmt->execute([":email" => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify($password, $user["password"])) {
      $error = "Email ou mot de passe incorrect.";
    }

    else {
      session_start();
      $_SESSION["id_user"]  = $user["id_user"];
      $_SESSION["username"] = $user["username"];
      $_SESSION["role"]     = $user["role"];

      if ($remember) {
        $token = bin2hex(random_bytes(32));
        setcookie("remember_token", $token, time() + 60 * 60 * 24 * 30, "/", "", true, true);
      }

      header("Location: index.php");
      exit;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Plark - Connexion</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.cdnfonts.com" />
  <link href="https://fonts.cdnfonts.com/css/satoshi" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <link rel="stylesheet" href="index.css">
  <link rel="stylesheet" href="login.css">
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

<!-- ══ LOGIN PAGE ══ -->
<main class="auth-page">

  <div class="auth-right">
    <div class="auth-card">

      <div class="auth-card-header">
        <h1>Connexion</h1>
        <p>Pas encore de compte ? <a href="register.php">S'inscrire</a></p>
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
        </div>
      <?php endif; ?>

      <form method="POST" class="auth-form" id="loginForm" novalidate>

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
          <div class="form-group-row">
            <label for="password">Mot de passe</label>
            <a href="forgot-password.php" class="forgot-link">Mot de passe oublié ?</a>
          </div>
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
        </div>

        <div class="form-group">
          <label class="remember-wrap">
            <input type="checkbox" name="remember" id="remember" />
            <span class="remember-label">Se souvenir de moi</span>
          </label>
        </div>

        <button type="submit" class="btn btn-accent btn-full">
          Se connecter
          <i class="fa-solid fa-arrow-right"></i>
        </button>

      </form>

      <p class="auth-terms">
        En vous connectant, vous acceptez nos <a href="#">Conditions d'utilisation</a> et notre <a href="#">Politique de confidentialité</a>.
      </p>

    </div>
  </div>
</main>

<!-- ══ FOOTER ══ -->
<footer>
  <div class="footer-logo">Plark</div>
  <span class="footer-copy">© 2026 Achille Coves.</span>
</footer>

<script src="index.js"></script>
<script src="login.js"></script>
</body>
</html>
