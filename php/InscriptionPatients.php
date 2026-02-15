<?php
session_start();

$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "ProxyMedBdd";

// Connexion à la base de données
try {
    $bdd = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
    exit;
}

// Initialisation des variables d'erreur
$nomErr = $prenomErr = $emailErr = $telErr = $mdpErr = $confirm_mdpErr  = $date_naiss_patientErr = $error = $error2 = $error3 = $error4 = "";

if(isset($_POST['submit_patient'])){
    // Récupération des données du formulaire
    $nom_patient = $_POST['nom'];
    $prenom_patient = $_POST['prenom'];
    $email_patient = $_POST['email'];
    $tel_patient = $_POST['tel'];
    $mdp_patient = $_POST['mdp'];
    $confirm_mdp_patient = $_POST['confirm_mdp'];
    $sexe_patient = $_POST['sexe'];
    $date_naiss_patient = $_POST['date_naiss'];

    // Validation des champs
    if (empty($nom_patient)) {
        $nomErr = "Nom obligatoire.";
    } elseif (!preg_match('/^[a-zA-Z]*$/', $nom_patient)) {
        $nomErr = "Votre nom doit seulement contenir des lettres.";
    }

    if (empty($prenom_patient)) {
        $prenomErr = "Prénom obligatoire.";
    } elseif (!preg_match('/^[a-zA-Z]*$/', $prenom_patient)) {
        $prenomErr = "Votre prénom doit seulement contenir des lettres.";
    }

    if (empty($date_naiss_patient)) {
        $date_naiss_patientErr = "Date de naissance obligatoire.";
    }

    if (empty($tel_patient)) {
        $telErr = "Numéro de téléphone obligatoire.";
    } elseif (!preg_match('/^[0-9]{10}$/', $tel_patient)) {
        $telErr = "Veuillez saisir un numéro de téléphone valide.";
    }

    if (empty($mdp_patient)) {
        $mdpErr = "Mot de passe obligatoire.";
    } elseif (strlen($mdp_patient) < 8) {
        $error4 = "Le mot de passe doit contenir au moins 8 caractères.";
    }

    if (empty($confirm_mdp_patient)) {
        $confirm_mdpErr = "Veuillez confirmer le mot de passe.";
    } elseif ($mdp_patient !== $confirm_mdp_patient) {
        $confirm_mdpErr = "Les mots de passe ne correspondent pas.";
    }

    if (empty($email_patient)) {
        $emailErr = "Adresse e-mail obligatoire.";
    } elseif (!filter_var($email_patient, FILTER_VALIDATE_EMAIL)) {
        $error3 = "Le format de l'adresse e-mail saisie n'est pas valide.";
    } else {
        // Vérification si l'adresse e-mail existe déjà dans les tables "patients" et "medecins"
        $requete_patient = "SELECT * FROM patients WHERE email_patient = :email";
        $stmt_patient = $bdd->prepare($requete_patient);
        $stmt_patient->execute(array(':email' => $email_patient));
        $row_patient = $stmt_patient->fetch(PDO::FETCH_ASSOC);

        $requete_medecin = "SELECT * FROM medecins WHERE email_med = :email";
        $stmt_medecin = $bdd->prepare($requete_medecin);
        $stmt_medecin->execute(array(':email' => $email_patient));
        $row_medecin = $stmt_medecin->fetch(PDO::FETCH_ASSOC);

        if ($row_patient || $row_medecin) {
            $emailErr = "Un compte existe déjà avec cette adresse e-mail.";
        } else {
            // Hashage du mot de passe
            $hashed_password = password_hash($mdp_patient, PASSWORD_DEFAULT);

            // Requête pour insérer le nouveau patient dans la base de données
            $insert_stmt = $bdd->prepare("INSERT INTO patients (nom_patient, prenom_patient, date_naiss_patient, email_patient, tel_patient, sexe_patient, mdp_patient) VALUES (:nom_patient, :prenom_patient, :date_naiss_patient, :email_patient, :tel_patient, :sexe_patient, :mdp_patient)");

            $insert_stmt->execute(array(
                ':nom_patient' => $nom_patient,
                ':prenom_patient' => $prenom_patient,
                ':date_naiss_patient' => $date_naiss_patient,
                ':email_patient' => $email_patient,
                ':tel_patient' => $tel_patient,
                ':sexe_patient' => $sexe_patient,
                ':mdp_patient' => $hashed_password
            ));

            if ($insert_stmt->rowCount() > 0) {
                header('Location: Patients.php');
                exit;
            } else {
                echo "Une erreur s'est produite lors de l'inscription. Veuillez réessayer.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProxyMed - Inscription Patients</title>
    <link rel="stylesheet" href="/ProxyMed/style/Authentification.css">
</head>
<body> 
    <?php include_once 'Header.php'?>
    <section class="inscription">
        <div class="container">
            <h3>Créer votre compte Patient</h3>
            <form method="POST">
                <h4>Informations personnelles :</h4>
                <div class="row">
                    <div class="form-group">
                        <label for="nom">Nom: </label>
                        <input type="text" id="nom" name="nom" placeholder="Nom" required > 
                        <div class="error"><?php echo $nomErr ?></div>
                    </div>

                    <div class="form-group">
                        <label for="prenom">Prénom: </label>
                        <input type="text" id="prenom" name="prenom" placeholder="Prénom" required>
                        <div class="error"><?php echo $prenomErr; ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label for="date_naiss">Date de naissance : </label>
                        <input type="date" id="date_naiss" name="date_naiss" max="<?php echo date('Y-m-d'); ?>" required> 
                        <div class="error"><?php echo $date_naiss_patientErr; ?></div>   
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label for="sexe">Sexe : </label>
                        <select id="sexe" name="sexe" required>
                            <option value="homme">Homme</option>
                            <option value="femme">Femme</option>
                            <option value="autre">Autre</option>
                        </select> 
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label for="tel">Numéro de téléphone: </label>
                        <input type="tel" id="tel" name="tel" pattern="[0-9]{10}" placeholder="(+213) 0y xx xx xx xx" required > 
                        <div class="error"><?php echo $telErr ?></div>
                    </div>
                </div>

                <h4>Informations de connexion :</h4>

                <div class="row">
                    <div class="form-group">
                        <label for="email">E-mail: </label>
                        <input type="email" id="email" name="email" placeholder="Ex: nom@gmail.com" required > 
                        <div class="error">
                            <?php echo $emailErr ?>
                            <?php echo $error3 ?>
                            <?php echo $error ?>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label for="mdp">Mot de passe: </label>
                        <input type="password" id="mdp" name="mdp" placeholder="********" required minlength="8" > 
                        <div class="error"><?php echo $mdpErr ?><?php echo $error4 ?></div>
                    </div>
                </div>

                <div class="row">
                    <div class="form-group">
                        <label for="confirm_mdp">Confirmer mot de passe: </label>
                        <input type="password" id="confirm_mdp" name="confirm_mdp" placeholder="********" required > 
                        <div class="error"><?php echo $confirm_mdpErr ?></div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="form-footer">           
                        <input type="submit" class="btn" value="M'inscrire" name="submit_patient">
                        <input id="reinitialiser" type="reset" class="btn" value="Réinitialiser">
                    </div>
                    <p>Vous avez déjà un compte? <a href="./Connexion_Patients.php">Connectez-vous ici</a></p>  
                </div>
            </form>
        </div>
    </section>
    <?php include_once 'Footer.php'?>
</body>
</html>
