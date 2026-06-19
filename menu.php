<?php
?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Menu</title>
	<link rel="stylesheet" href="css/menu.css">
</head>
<body>
	<header class="site-header">
		<div class="site-brand">
			<div class="site-brand-mark" aria-hidden="true">FIFA</div>
			<div>
				<p class="site-brand-kicker">Football Access</p>
				<p class="site-brand-title">Menu principal</p>
			</div>
		</div>
		<a class="logout-link" href="login.php">Quitter / Retour connexion</a>
	</header>

	<main class="menu-page">
		<section class="menu-card" aria-labelledby="menu-title">
			<div class="menu-badge">Gestion des joueurs</div>
			<h1 id="menu-title">Menu</h1>
			<p class="menu-description">Choisissez l’action à effectuer dans votre projet.</p>

			<div class="menu-grid">
				<a class="menu-item" href="#visualiser">
					<span class="tag">01</span>
					<strong>Visualiser tous les joueurs</strong>
					<span>Accéder à la liste complète des joueurs enregistrés.</span>
				</a>

				<a class="menu-item" href="#ajouter">
					<span class="tag">02</span>
					<strong>Ajouter un nouveau joueur</strong>
					<span>Ouvrir le formulaire d’ajout d’un joueur.</span>
				</a>

				<a class="menu-item" href="#rechercher">
					<span class="tag">03</span>
					<strong>Rechercher des joueurs</strong>
					<span>Lancer une recherche sur les joueurs disponibles.</span>
				</a>

				<a class="menu-item" href="#modifier">
					<span class="tag">04</span>
					<strong>Modifier le nombre de buts</strong>
					<span>Mettre à jour le total de buts d’un joueur.</span>
				</a>

				<a class="menu-item logout" href="login.php">
					<span class="tag">05</span>
					<strong>Quitter / Revenir</strong>
					<span>Retourner à la page de connexion.</span>
				</a>
			</div>
		</section>
	</main>
</body>
</html>