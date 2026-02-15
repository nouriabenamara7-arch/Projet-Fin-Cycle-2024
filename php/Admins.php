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

// Récupérer toutes les demandes d'inscription en attente
$stmt = $bdd->query("SELECT * FROM medecins WHERE statut = 'En attente'");
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProxyMed - Admins</title>
    <link rel="stylesheet" href="/ProxyMed/style/Admins.css">
    
</head>
<body>
    <?php include_once 'Header.php'?>
    <h1>Demandes d'inscription des médecins</h1>
    <?php if (empty($requests)): ?>
        <p>Aucune demande en attente.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Adresse e-mail</th>
                    <th>Numéro de téléphone</th>
                    <th>Ville de résidence</th>
                    <th>Année d'obtention du diplôme</th>
                    <th>Spécialité</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $request): ?>
                    <tr>
                        <td><?php echo $request['id_med']; ?></td>
                        <td><?php echo $request['nom_med']; ?></td>
                        <td><?php echo $request['prenom_med']; ?></td>
                        <td><?php echo $request['email_med']; ?></td>
                        <td><?php echo $request['tel_med']; ?></td>
                        <td><?php echo $request['commune_med']; ?></td>
                        <td><?php echo $request['annee_diplome_med']; ?></td>
                        <td><?php echo $request['specialite_med']; ?></td>
                        <td>
                            <form method="post" action="Process_request.php" class="action">
                                <input type="hidden" name="med_id" value="<?php echo $request['id_med']; ?>">
                                <select name="action">
                                    <option value="" disabled selected>choix</option>
                                    <option value="accept">Approuvé</option>
                                    <option value="reject">Refuser</option>
                                </select>
                                <button type="submit">Soumettre</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
    <h1>Liste des médecins</h1>
<table>
    <thead>
        <tr>
            <th>Id</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Date de naissance</th>
            <th>Adresse e-mail</th>
            <th>Numéro de téléphone</th>
            <th>Sexe</th>
            <th>Pays</th>
            <th>Wilaya</th>
            <th>Commune</th>
            <th>Numéro de CNI</th>
            <th>Année d'obtention du diplôme</th>
            <th>Spécialité</th>
            <th>Coordonnées (Longitude)</th>
            <th>Coordonnées (Latitude)</th>
            <th>Date d'inscription</th>
            <th>Statut</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Sélectionnez toutes les colonnes sauf le mot de passe
        $stmt_all_medecins = $bdd->query("SELECT * FROM medecins");
        $all_medecins = $stmt_all_medecins->fetchAll(PDO::FETCH_ASSOC);
        foreach ($all_medecins as $medecin): ?>
            <tr>
                <td><?php echo $medecin['id_med']; ?></td>
                <td><?php echo $medecin['nom_med']; ?></td>
                <td><?php echo $medecin['prenom_med']; ?></td>
                <td><?php echo $medecin['date_naiss_med']; ?></td>
                <td><?php echo $medecin['email_med']; ?></td>
                <td><?php echo $medecin['tel_med']; ?></td>
                <td><?php echo $medecin['sexe_medecin']; ?></td>
                <td><?php echo $medecin['pays_med']; ?></td>
                <td><?php echo $medecin['wilaya_med']; ?></td>
                <td><?php echo $medecin['commune_med']; ?></td>
                <td><?php echo $medecin['num_CNI_med']; ?></td>
                <td><?php echo $medecin['annee_diplome_med']; ?></td>
                <td><?php echo $medecin['specialite_med']; ?></td>
                <td><?php echo $medecin['coordonnees_med_long']; ?></td>
                <td><?php echo $medecin['coordonnees_med_lat']; ?></td>
                <td><?php echo $medecin['date_inscription_med']; ?></td>
                <td><?php echo $medecin['statut']; ?></td>
                <td>
                <form method="post" action="Process_delete.php">
    <input type="hidden" name="med_id" value="<?php echo $medecin['id_med']; ?>">
    <input type="hidden" name="action" value="supp"> <!-- Assurez-vous que cette ligne est présente -->
    <button type="submit">Supprimer</button>
</form>

</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php include_once 'Footer.php'?>
</body>
</html>
