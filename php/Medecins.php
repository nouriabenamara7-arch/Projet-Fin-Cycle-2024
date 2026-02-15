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

// Traitement de la requête de recherche
if(isset($_POST['search'])) {
    $specialite_med = $_POST['specialite_med'];
    $wilaya_med = $_POST['wilaya_med'];

    // Requête SQL pour rechercher dans la table des médecins par spécialité et région
    $sql = "SELECT * FROM medecins WHERE statut = 'Approuvé'AND specialite_med LIKE :specialite_med AND wilaya_med LIKE :wilaya_med";
    $stmt = $bdd->prepare($sql);
    $stmt->bindValue(':specialite_med', "%$specialite_med%", PDO::PARAM_STR);
    $stmt->bindValue(':wilaya_med', "%$wilaya_med%", PDO::PARAM_STR);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
// Requête pour récupérer toutes les spécialités uniques
try {
    $stmt = $bdd->prepare("SELECT DISTINCT specialite_med FROM medecins ORDER BY specialite_med ASC");
    $stmt->execute();
    $specialites = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch(PDOException $e) {
    die("Erreur lors de la récupération des spécialités : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProxyMed - Ma Page Médecin</title>
    <link rel="stylesheet" href="/ProxyMed/style/Utilisateurs.css">
</head>
<body> 
    <?php include_once 'Header.php'?>
    <div class="container">
        <h1>Trouvez votre médecin en un seul clic</h1>
        <!-- Formulaire de recherche -->
        <form class="recherche" method="post">
            <div class="formulaire">
                <div class="spe">
                    <label for="specialite_med">Spécialité du médecin :</label>
                    <select name="specialite_med">
                        <option value="" disabled selected>Spécialité</option>
                        <?php foreach ($specialites as $specialite) : ?>
                        <option value="<?php echo htmlspecialchars($specialite['specialite_med']); ?>">
                        <?php echo htmlspecialchars($specialite['specialite_med']); ?> </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="wilaya">
                    <label for="wilaya_med">Votre wilaya : </label>
                    <select id="wilaya_med" name="wilaya_med" required>
                        <option value="" disabled selected>Wilaya</option>
                        <option value="Tizi-Ouzou">Tizi-Ouzou</option>
                        <option value="Alger">Alger</option>
                    </select>
                </div>
            </div>
            <input type="submit" name="search" value="Rechercher">
        </form>

        <?php if(isset($_POST['search']) && isset($results) && !empty($results)) : ?>
            <h3>Résultats de la recherche :</h3>
            <?php foreach($results as $result) : ?>
                <div class="resultat">
                    <div class="info">
                        <div class="img">
                            <img src="/ProxyMed/img/med.png" alt="Medecin">
                        </div>
                        <div class="inf">
                            <div class="id">
                               <p id="nom"><?php echo $result['nom_med']; ?></p>
                               <p id="prenom"><?php echo $result['prenom_med']; ?></p>
                            </div>
                            <a id="tel" href="tel:<?php echo "0" .$result['tel_med']; ?>">0<?php echo $result['tel_med']; ?></a>
                            <p id="specialite"><strong>Spécialité:</strong> <?php echo $result['specialite_med']; ?></p>
                            <p id="wilaya"><strong>Wilaya:</strong> <?php echo $result['wilaya_med']; ?></p>
                            <p id="commune"><strong>Commune:</strong> <?php echo $result['commune_med']; ?></p>
                        </div>
                    </div>
                    <div class="map-container">
                        <p id="localisation"><strong>Localisation:</strong></p>
                        <iframe 
                            src="https://maps.google.com/maps?q=<?php echo $result['coordonnees_med_lat'].','.$result['coordonnees_med_long']; ?>&output=embed&gestureHandling=auto" 
                            frameborder="0" 
                            width="600px" 
                            height="150px" 
                            allowfullscreen>
                        </iframe>
                    </div>          
                </div>
            <?php endforeach; ?>
        <?php elseif(isset($_POST['search'])) : ?>
            <h5>Aucun médecin n'a été trouvé</h5>
            <p>Vous connaissez un médecin qui n'est toujours pas sur DZDOC ? <br>
                Nous pouvons le contacter de votre part !
            </p>
        <?php endif; ?>
    </div>
    <?php include_once 'Footer.php'?>
</body>
</html>
