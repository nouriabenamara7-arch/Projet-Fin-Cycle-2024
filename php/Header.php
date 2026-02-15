<?php
// Démarrage de la session
session_start();

// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = ""; // Assurez-vous d'avoir défini votre mot de passe si nécessaire
$dbname = "ProxyMedBdd";

try {
    $bdd = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
}

if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
    $logged_in = true;
    $lname = ucfirst(strtolower($_SESSION["last_name"]));
    $fname = ucfirst(strtolower($_SESSION["first_name"]));
    $email_utilisateur = $_SESSION["email"];
} else {
    $logged_in = false;
    $lname = '';
    $fname = '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Header Réactif</title>
    <link rel="stylesheet" href="/ProxyMed/style/HeaderFooter.css">
</head>
<body>

<header class="header">
    <nav class="bouton">
        <div class="nav__logo"><a href="/ProxyMed/Index.php">ProxyMed</a></div>
        <div class="menu-icon">&#9776;</div>
        <ul class="nav__links">
            <li class="link"><a href="/ProxyMed/Index.php">Home</a></li>
            <li class="link"><a href="/ProxyMed/php/Contact.php">Contact</a></li>
            <div class="space">
                <?php
// Vérifier si l'utilisateur est connecté
if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
    // Si l'utilisateur est connecté, afficher son nom comme bouton vers Profil.php
    echo '<div class="dropdown-menu">
            <button class="btn"><a href="Profil.php">' . $lname . ' ' . $fname . '</a></button>
          </div>';
} else {
    // Si l'utilisateur n'est pas connecté, afficher le bouton S'inscrire
    echo '<div class="dropdown-menu">
            <button id="inscriptionBtn" class="btn">S\'inscrire</button>
            <div id="inscriptionMenu" class="dropdown-content">
                <a href="/ProxyMed/php/InscriptionMedecins.php">En tant que Médecin</a>
                <a href="/ProxyMed/php/InscriptionPatients.php">En tant que Patient</a>
            </div>
          </div>';
}
// Vérifier si l'utilisateur est connecté
if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
    // Si l'utilisateur est connecté, afficher le bouton de déconnexion
    echo '<div class="dropdown-menu">
            <button class="btn"><a href="/ProxyMed/php/Deconnexion.php">Se déconnecter</a></button>
          </div>';
} else {
    // Si l'utilisateur n'est pas connecté, afficher le bouton de connexion
    echo '<div class="dropdown-menu">
            <button id="connexionBtn" class="btn">Se Connecter</button>
            <div id="connexionMenu" class="dropdown-content">
               <a href="/ProxyMed/php/Connexion_Medecins.php">En tant que Médecin</a>
               <a href="/ProxyMed/php/Connexion_Patients.php">En tant que Patient</a>
            </div>
        </div>';
}
?>
</div>
        </ul>
    </nav>  
</header>



<script>
    // JavaScript pour activer le menu burger
    document.querySelector('.menu-icon').addEventListener('click', function() {
    document.querySelector('.nav__links').classList.toggle('active');
    });

    // JavaScript pour afficher les options du menu S'inscrire et se connecter 
    document.getElementById('inscriptionBtn').addEventListener('click', function() {
        document.getElementById('inscriptionMenu').classList.toggle('active');
    });

    document.getElementById('connexionBtn').addEventListener('click', function() {
        document.getElementById('connexionMenu').classList.toggle('active');
    });
</script>


</body>
</html>
