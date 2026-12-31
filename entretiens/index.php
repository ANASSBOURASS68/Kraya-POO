
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KRAYA - Entretiens</title>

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
            <h2>Liste des entretiens</h2>

            <a href="ajouter.php" class="add-button">
                + Ajouter entretien
            </a>
        </div>

        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Véhicule</th>
                        <th>Date entretien</th>
                        <th>Description</th>
                        <th>Coût (DH)</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Dacia Duster</td>
                        <td>01/01/2027</td>
                        <td>Vidange</td>
                        <td>500 DH</td>
                        <td>
                            <a href="modifier.php" class="edit-button">Modifier</a>
                            <a href="supprimer.php" class="delete-button">Supprimer</a>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Toyota Corolla</td>
                        <td>05/01/2027</td>
                        <td>Changement des pneus</td>
                        <td>1200 DH</td>
                        <td>
                            <a href="modifier.php" class="edit-button">Modifier</a>
                            <a href="supprimer.php" class="delete-button">Supprimer</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </main>

    <footer class="footer">
        <p>© 2026 <span>KRAYA</span> - Tous droits réservés.</p>
    </footer>

</body>
</html>
