<?php
$bd = mysqli_connect("localhost", "root", "", "fifa2026_stats");
if (!$bd) {
    die("Connection failed: " . mysqli_connect_error());
}

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $bd->prepare("INSERT INTO utilisateurs (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $password);
$status = $stmt->execute(); 

?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Connexion</title>
	<link rel="stylesheet" href="css/login.css">
</head>
<body>
	<header class="site-header">
		<div class="site-brand">
			<div class="site-brand-mark" aria-hidden="true">FIFA</div>
			<div>
				<p class="site-brand-kicker">Football Access</p>
				<p class="site-brand-title">Menu de connexion</p>
			</div>
		</div>
		<nav class="site-nav" aria-label="Navigation principale">
			<a class="site-nav-link is-active" href="#login">Connexion</a>
		</nav>
	</header>
	<main class="login-page">
		<section class="login-card" id="login" aria-labelledby="login-title">
			<div class="login-badge">Accès sécurisé</div>
			<h1 id="login-title">Connexion</h1>
			<p class="login-description">Entrez vos identifiants pour accéder au menu.</p>

			<form action="menu.php" method="POST" class="login-form" autocomplete="off">
				<label for="username">Username</label>
				<input type="text" id="username" name="username" required value="">

				<label for="password">Password</label>
				<input type="password" id="password" name="password" required>

				<button type="submit">Connexion</button>
			</form>
		</section>
	</main>
</body>
</html>
