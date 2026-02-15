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
            <title>ProxyMed - Contact</title>
            <link rel="stylesheet" href="/ProxyMed/style/Contact.css">
        </head>
        <body> 
            <?php include_once 'Header.php'?>

            <!--partie bienvenue et explication-->
            <section class="bienvenue">
              <div class="item">
                <div class="image"></div>
                <div class="texte">
                    <p>       Bienvenue sur notre site innovant <br>
                       qui simplifie la recherche de professionnels de la santé.Que vous cherchiez un médecin particulier ou un établissement médical, notre plateforme vous offre la possibilité de trouver rapidement des services de santé adaptés à votre localisation ou en spécifiant votre région. Facilitez votre parcours de soins avec notre outil convivial et découvrez une manière plus efficace de localiser  les ressources médicales  dont  vous avez   besoin
                    </p>
                </div>
            </div>
            </section>  

            <?php include_once 'Footer.php'?>
        </body>
</html>