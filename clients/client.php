
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kraya - Clients</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <!-- NAVBAR -->
    <header>
        <nav class="navbar flex flex-col md:flex-row flex-wrap">
            <h1 class="logo">KRAYA</h1>

            <div class="nav-links flex flex-col md:flex-row flex-wrap">
                <a href="../index.php">Accueil</a>
                <a href="client.php">Clients</a>
                <a href="../vehicules/index.php">Véhicules</a>
                <a href="../reservations/index.php">Réservations</a>
                <a href="../paiements/index.php">Paiements</a>
                <a href="../entretiens/index.php">Entretiens</a>
            </div>
        </nav>
    </header>

    <!-- CONTENU -->
    <main class="page-container">

        <div class="page-header flex flex-col md:flex-row">
            <h2>Liste des clients</h2>

            <a href="ajouter.php" class="add-button">
                + Ajouter client
            </a>
        </div>

        <!-- TABLEAU -->
        <div class="table-container">

            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Ville</th>
                        <th>Date permis</th>
                        <th>Source</th>
                        <th>Remarque</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>C01</td>
                        <td>El Amrani</td>
                        <td>Karim</td>
                        <td>karim.elamrani@exemple.ma</td>
                        <td>0612345601</td>
                        <td>Nador</td>
                        <td>2015-06-12</td>
                        <td>Facebook</td>
                        <td>-</td>
                        <td>
                            <a href="modifier.php" class="edit-button">Modifier</a>
                            <a href="supprimer.php" class="delete-button">Supprimer</a>
                        </td>
                    </tr>

                    <tr>
                        <td>C02</td>
                        <td>Benali</td>
                        <td>Sara</td>
                        <td>sara.benali@exemple.ma</td>
                        <td>0623456702</td>
                        <td>Nador</td>
                        <td>2019-03-04</td>
                        <td>bouche-a-oreille</td>
                        <td>-</td>
                        <td>
                            <a href="modifier.php" class="edit-button">Modifier</a>
                            <a href="supprimer.php" class="delete-button">Supprimer</a>
                        </td>
                    </tr>
                </tbody>
            </table>

        </div>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <p>© 2026 <span>KRAYA</span> - Tous droits réservés.</p>
    </footer>

</body>
</html>
