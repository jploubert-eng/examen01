<?php


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des joueurs</title>
    <link rel="stylesheet" href="css/liste_joueurs.css">
</head>
<body>
    <header class="site-header">
        <div class="site-brand">
            <div class="site-brand-mark" aria-hidden="true">FIFA</div>
            <div>
                <p class="site-brand-kicker">Football Access</p>
                <p class="site-brand-title">Liste des joueurs</p>
            </div>
        </div>
        <nav class="site-nav" aria-label="Navigation principale">
            <a class="site-nav-link" href="menu.php">Retour au menu</a>
        </nav>
    </header>

    <main class="page">
        <section class="card" aria-labelledby="title">
            <div class="badge">Base de données</div>
            <h1 id="title">Tous les joueurs</h1>
            <p class="description">Voici la liste des joueurs enregistrés dans la base MySQL.</p>

        
                <div class="table-wrap">
                    <table class="players-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Âge</th>
                                <th>Équipe</th>
                                <th>Total buts</th>
                            </tr>
                        </thead>
                        <tbody>
                                <tr>
                                    <td><?php echo htmlspecialchars($joueur['id'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($joueur['nom'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($joueur['prenom'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($joueur['age'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($joueur['equipe'] ?? ''); ?></td>
                                    <td><?php echo htmlspecialchars($joueur['buts_total'] ?? ''); ?></td>
                                </tr>
                        </tbody>
                    </table>
                </div>
        </section>
    </main>
</body>
</html>
