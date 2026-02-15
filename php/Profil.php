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

// Récupération des informations de profil
if (isset($_SESSION["logged_in"]) && $_SESSION["logged_in"] === true) {
    $logged_in = true;
    $lname = ucfirst(strtolower($_SESSION["last_name"]));
    $fname = ucfirst(strtolower($_SESSION["first_name"]));
    $email_utilisateur = $_SESSION["email"];

    // Requête pour récupérer les informations de l'utilisateur (patient ou médecin)
    $query = "";
    $tel_label = "";

    if ($lname !== '' && $fname !== '') { 
        $query = "SELECT nom_med, prenom_med, email_med, tel_med, date_inscription_med FROM medecins WHERE email_med = :email UNION SELECT nom_patient, prenom_patient, email_patient, tel_patient, date_creation FROM patients WHERE email_patient = :email";
    }

    // Exécutez la requête préparée
    $stmt = $bdd->prepare($query);
    $stmt->bindParam(':email', $email_utilisateur);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
} else {
    $logged_in = false;
}
// Vérification et traitement du formulaire de modification de mot de passe
if (isset($_POST['update_password'])) {
    // Assurez-vous que les champs ne sont pas vides
    if (!empty($_POST['old_pass']) && !empty($_POST['new_pass']) && !empty($_POST['confirm_pass'])) {
        $old_pass = $_POST['old_pass'];
        $new_pass = $_POST['new_pass'];
        $confirm_pass = $_POST['confirm_pass'];

        // Déterminer le type d'utilisateur (patient ou médecin)
        $type_utilisateur = (isset($_SESSION["last_name"]) && isset($_SESSION["first_name"])) ? "patient" : "medecin";

        // Requête pour récupérer le mot de passe actuel de l'utilisateur
        $query = "SELECT mdp_" . $type_utilisateur . " FROM " . $type_utilisateur . "s WHERE email_" . $type_utilisateur . " = :email";
        $stmt = $bdd->prepare($query);
        $stmt->bindParam(':email', $_SESSION["email"]);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Vérification que le mot de passe actuel est correct
        if ($row && password_verify($old_pass, $row['mdp_' . $type_utilisateur])) {
            // Vérification que le nouveau mot de passe correspond à la confirmation
            if ($new_pass === $confirm_pass) {
                // Hasher le nouveau mot de passe
                $hashed_password = password_hash($new_pass, PASSWORD_DEFAULT);
                // Mettre à jour le mot de passe dans la base de données
                $query = "UPDATE " . $type_utilisateur . "s SET mdp_" . $type_utilisateur . " = :hashed_password WHERE email_" . $type_utilisateur . " = :email";
                $stmt = $bdd->prepare($query);
                $stmt->bindParam(':hashed_password', $hashed_password);
                $stmt->bindParam(':email', $_SESSION["email"]);
                $stmt->execute();
                // Message de succès
                $message = "Mot de passe mis à jour avec succès !";
            } else {
                // Message d'erreur si la confirmation du mot de passe ne correspond pas
                $message = "Veuillez confirmer le nouveau mot de passe correctement.";
            }
        } else {
            // Message d'erreur si le mot de passe actuel est incorrect
            $message = "Le mot de passe actuel est incorrect.";
        }
    } else {
        // Message d'erreur si tous les champs ne sont pas remplis
        $message = "Veuillez remplir tous les champs.";
    }
}


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>
    <link rel="stylesheet" href="/ProxyMed/style/profil.css">
    <script>
        function togglePasswordForm() {
            var form = document.getElementById("password_form");
            form.style.display = form.style.display === "none" ? "block" : "none";
        }
    </script>
</head>
<body> 
    <?php include_once 'Header.php'?>

    <div class="container">
        <h2>Votre Profil</h2>
        <?php
        // Afficher le message de succès ou d'erreur
        if (isset($message)) {
            echo "<p>$message</p>";
        }
        // Afficher les informations de profil
        if ($logged_in) {
            if ($row) {
                // Affiche les informations du profil
                echo "<p> <b>Nom : </b> " . ucfirst($row['nom_med'] ?? $row['nom_patient']) . "</p>";
                echo "<p> <b>Prénom : </b> " . ucfirst($row['prenom_med'] ?? $row['prenom_patient']) . "</p>";
                echo "<p><b> Email:</b> " . ($row['email_med'] ?? $row['email_patient']) . "</p>";
                echo "<p><b>Télèphone : </b>: 0" . ($row['tel_med'] ?? $row['tel_patient']) . "</p>";
                echo "<p><b>Date de création du profil : </b>" . ($row['date_inscription_med'] ?? $row['date_creation']) . "</p>";

                // Affichage du bouton pour modifier le mot de passe
                echo '<button onclick="togglePasswordForm()">Voulez-vous modifier le mot de passe ?</button>';

                // Affichage du formulaire de modification de mot de passe
                echo '<form id="password_form" method="post" style="display: none;">';
                echo '<div>';
                echo '<label for="old_pass">Ancien mot de passe:</label>';
                echo '<input type="password" id="old_pass" name="old_pass" required>';
                echo '</div>';
                echo '<div>';
                echo '<label for="new_pass">Nouveau mot de passe:</label>';
                echo '<input type="password" id="new_pass" name="new_pass" required>';
                echo '</div>';
                echo '<div>';
                echo '<label for="confirm_pass">Confirmez le nouveau mot de passe:</label>';
                echo '<input type="password" id="confirm_pass" name="confirm_pass" required>';
                echo '</div>';
                echo '<button type="submit" name="update_password">Mettre à jour le mot de passe</button>';
                echo '</form>';
            } else {
                // Aucun profil trouvé
                echo "<p>Aucun profil trouvé.</p>";
            }
        } else {
            // L'utilisateur n'est pas connecté
            echo "<p>Vous devez être connecté pour afficher votre profil.</p>";
        }
        ?>
    </div>

    <?php include_once 'Footer.php'?>
</body>
</html>
