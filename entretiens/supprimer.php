
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KRAYA - Supprimer un entretien</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <header>
        <nav class="navbar flex flex-col md:flex-row flex-wrap">
            <h1 class="logo">KRAYA</h1>

            <div class="nav-links flex flex-col md:flex-row flex-wrap">
                <a href="../index.php">Accueil</a>
                <a href="../clients/client.php">Clients</a>
                <a href="../vehicules/index.php">Véhicules</a>
                <a href="../reservations/index.php">Réservations</a>
                <a href="../paiements/index.php">Paiements</a>
                <a href="index.php">Entretiens</a>
            </div>
        </nav>
    </header>

    <main class="page-container">

        <div class="page-header flex flex-col md:flex-row">
            <h2>Supprimer un entretien</h2>
            <a href="index.php" class="add-button">Retour</a>
        </div>

        <div class="delete-container">

            <h3>Confirmation de suppression</h3>

            <p>Voulez-vous vraiment supprimer cet entretien ?</p>

            <p class="client-name">Dacia Duster - Vidange</p>

            <form action="" method="POST" class="delete-actions">

                <button type="submit" name="supprimer" class="delete-confirm">
                    Oui, supprimer
                </button>

                <a href="index.php" class="cancel-button">
                    Annuler
                </a>

            </form>

        </div>

    </main>

    <footer class="footer">
        <p>© 2026 <span>KRAYA</span> - Tous droits réservés.</p>
    </footer>

</body>
</html>
