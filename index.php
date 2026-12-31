
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kraya - Accueil</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <nav class="navbar flex flex-col md:flex-row flex-wrap">
            <h1 class="logo">KRAYA</h1>

            <div class="nav-links flex flex-col md:flex-row flex-wrap">
                <a href="index.php">Accueil</a>
                <a href="clients/client.php">Clients</a>
                <a href="vehicules/index.php">Véhicules</a>
                <a href="reservations/index.php">Réservations</a>
                <a href="paiements/index.php">Paiements</a>
                <a href="entretiens/index.php">Entretiens</a>
            </div>
        </nav>
    </header>

   <main class="home flex flex-col">
    <h2>Bienvenue sur KRAYA</h2>

    <p>Gestion simple de location de voitures</p>

    <a href="clients/client.php" class="main-button">
        Gérer les clients
    </a>
</main>

<footer class="footer">
    <p>
        © 2026 <span>KRAYA</span> - Gestion de location de voitures.
        Tous droits réservés.
    </p>
</footer>

</body>
</html>
