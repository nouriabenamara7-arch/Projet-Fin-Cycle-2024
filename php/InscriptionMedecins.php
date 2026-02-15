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
    // En cas d'erreur de connexion, affichage de l'erreur
    echo "Erreur de connexion : " . $e->getMessage();
}

// Initialisation des variables d'erreur
$nomErr = $prenomErr = $emailErr = $telErr = $mdpErr = $confirm_mdpErr = $communeErr = $num_CNIERR = $specialiteERR = $error =$error2 =$error3= $error4=$date_naiss_medErr =$coordonnees_med_longErr = $coordonnees_med_latErr = "";

if(isset($_POST['submit_med'])){
    // Récupération des données du formulaire
    $nom_med = $_POST['nom_med'];
    $prenom_med = $_POST['prenom_med'];
    $email_med = $_POST['email_med'];
    $tel_med = $_POST['tel_med'];
    $mdp_med = $_POST['mdp_med'];
    $confirm_mdp_med = $_POST['confirm_mdp_med'];
    $pays_med = $_POST['pays_med'];
    $wilaya_med = $_POST['wilaya_med'];
    $commune_med = $_POST['commune_med'];
    $specialite_med = $_POST['specialite_med'];
    $num_CNI_med = $_POST['num_CNI_med'];
    $sexe_med = $_POST['sexe_med'];
    $date_naiss_med = $_POST['date_naiss_med'];
    $annee_diplome_med = $_POST['annee_diplome_med'];
    $coordonnees_med_long = $_POST['coordonnees_med_long'];
    $coordonnees_med_lat = $_POST['coordonnees_med_lat'];

    // Validation des champs
    if (empty($nom_med)) {
        $nomErr = "Nom obligatoire.";
    } elseif (!preg_match('/^[a-zA-Z]*$/', $nom_med)) {
        $nomErr = "Votre nom doit seulement contenir des lettres.";
    }
    if (empty($prenom_med)) {
        $prenomErr = "Prénom obligatoire.";
    } elseif (!preg_match('/^[a-zA-Z]*$/', $prenom_med)) {
        $prenomErr = "Votre prénom doit seulement contenir des lettres.";
    }

    if (empty($date_naiss_med)) {
        $date_naiss_medErr = "Nom obligatoire.";
    }

    if (empty($tel_med)) {
        $telErr = "Numéro de téléphone obligatoire.";
    } elseif (!preg_match('/^[0-9]{10}+$/', $tel_med)) {
        $telErr = "Veuillez saisir un numéro de téléphone valide.";
    }

    if (empty($commune_med)) {
        $communeErr = "Commune obligatoire.";
    } elseif (!preg_match('/^[a-zA-Z]*$/', $commune_med)) {
        $communeErr = "Le nom de la commune doit seulement contenir des lettres.";
    }

    if (empty($num_CNI_med)) {
        $num_CNIERR= "Numéro de carte national identité Obligatoire.";
    } elseif (!preg_match('/^[0-9]{18}+$/', $num_CNI_med)) {
        $num_CNIERR = "Veuillez saisirz un numéro de carte national identité valide.";
    }

    if (empty($mdp_med)) {
        $mdpErr = "Mot de passe obligatoire.";
    }elseif (!preg_match('/^.{8,}+$/', $mdp_med)) {
        $error4 =" le mot de passe doit contenir au moins 8 caractère";
    }

    if (empty($confirm_mdp_med)) {
        $confirm_mdpErr = "Veuillez remplir ce champ obligatoire.";
    }

    if (empty($coordonnees_med_long)) {
        $coordonnees_med_longErr = "La longitude est obligatoire.";
    } elseif (!is_numeric($coordonnees_med_long) || $coordonnees_med_long < -180 || $coordonnees_med_long > 180) {
        $coordonnees_med_longErr = "La longitude doit être un nombre entre -180 et 180.";
    }

    if (empty($coordonnees_med_lat)) {
        $coordonnees_med_latErr = "La latitude est obligatoire.";
    } elseif (!is_numeric($coordonnees_med_lat) || $coordonnees_med_lat < -180 || $coordonnees_med_lat > 180) {
        $coordonnees_med_latErr = "La latitude doit être un nombre entre -180 et 180.";
    }

    if (empty($email_med)) {
        $emailErr = "Adresse e-mail obligatoire.";
    } elseif (!filter_var($email_med, FILTER_VALIDATE_EMAIL)) {
        $error3 = "Le format de l'adresse e-mail saisie n'est pas valide.";
    } else {
        // Vérification si les mots de passe correspondent
        if ($mdp_med !== $confirm_mdp_med) {
            $confirm_mdpErr = "Veuillez confirmer le mot de passe correctement.";
        } else {
            // Requête SQL pour vérifier si l'e-mail existe deja dans la table des médecins
            $requete_medecin = "SELECT * FROM medecins WHERE email_med = :email";
            $stmt = $bdd->prepare($requete_medecin);
            $stmt->execute(array(':email' => $email_med));
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            // Requête SQL pour vérifier si l'e-mail existe deja dans la table des patients
            $requete_patient = "SELECT * FROM patients WHERE email_patient = :email";
            $stmt = $bdd->prepare($requete_patient);
            $stmt->execute(array(':email' => $email_med));
            $row_patient = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Vérification si un compte existe déjà avec cette adresse e-mail
            if ($row || $row_patient) {
                $emailErr = "Un compte existe déjà avec cette adresse e-mail.";
            } else {
                // Hashage du mot de passe
                $hashed_password = password_hash($mdp_med, PASSWORD_DEFAULT);
                
                // Requête pour insérer le nouveau médecin dans la base de données
                $insert_stmt = $bdd->prepare("INSERT INTO medecins (nom_med, date_naiss_med, prenom_med, email_med, mdp_med, tel_med, sexe_medecin, pays_med, wilaya_med, commune_med, num_CNI_med, annee_diplome_med, specialite_med, coordonnees_med_long, coordonnees_med_lat) VALUES (:nom_med, :date_naiss_med, :prenom_med, :email_med, :mdp_med, :tel_med, :sexe_medecin, :pays_med, :wilaya_med, :commune_med, :num_CNI_med, :annee_diplome_med, :specialite_med, :coordonnees_med_long, :coordonnees_med_lat)");

                $insert_stmt->execute(array(
                    ':nom_med' => $nom_med,
                    ':date_naiss_med' => $date_naiss_med,
                    ':prenom_med' => $prenom_med,
                    ':email_med' => $email_med,
                    ':mdp_med' => $hashed_password,
                    ':tel_med' => $tel_med,
                    ':sexe_medecin' => $sexe_med,
                    ':pays_med' => $pays_med,
                    ':wilaya_med' => $wilaya_med,
                    ':commune_med' => $commune_med,
                    ':num_CNI_med' => $num_CNI_med,
                    ':annee_diplome_med' => $annee_diplome_med,
                    ':specialite_med' => $specialite_med,
                    ':coordonnees_med_long' => $coordonnees_med_long,
                    ':coordonnees_med_lat' => $coordonnees_med_lat
                ));

                if ($insert_stmt->rowCount() > 0) {
                    // Redirection vers une page de succès ou de profil
                    header('Location: Medecins.php');
                    exit;
                } else {
                    // Erreur lors de l'insertion dans la base de données
                    echo "Une erreur s'est produite lors de l'inscription. Veuillez réessayer.";
                }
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
  <title>ProxyMed - Inscription Medecins</title>
  <link rel="stylesheet" href="/ProxyMed/style/Authentification.css">
</head>
<body> 
    <?php include_once 'Header.php'?>
    <section class="inscription">
    <div class="container"> 
        <h3>Créer votre compte Médecin</h3>
        
        <form method="POST">
            <h4>Informations personnelles</h4>
            <div class="row">
                <div class="form-group">
                    <label for="nom_med">Nom: </label>
                    <input type="text" id="nom_med" name="nom_med" placeholder="Nom"required > 
                    <div class="error"><?php echo $nomErr ?></div>
                </div>
                <div class="form-group">
                    <label for="prenom_med">Prénom: </label>
                    <input type="text" id="prenom_med" name="prenom_med" placeholder="Prénom" required>
                    <div class="error"><?php echo $prenomErr; ?></div>
                    
                </div>  
           </div>

           <div class="row">
                <div class="form-group">
                    <label for="tel_med">Numéro de télèphone: </label>
                    <input type="tel" id="tel_med" name="tel_med" length="10" placeholder="(+213) 0y xx xx xx xx" required minlength="10" > 
                    </div>
                    <div class="error"><?php echo $telErr ?></div>
            </div>

           <div class="row">
                <div class="form-group">        
                    <label for="date_naissance_med">Date de naissance : </label>
                    <input type="date" id="date_naiss_med" name="date_naiss_med" max="<?php echo date('Y-m-d'); ?>" required>  
                    <div class="error"><?php echo $date_naiss_medErr; ?></div>   
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="sexe_med">Sexe : </label>
                    <select id="sexe_med" name="sexe_med" required>
                        <option value="homme">Homme</option>
                        <option value="femme">Femme</option>
                        <option value="autre">Autre</option>
                    </select> 
                    
                </div>
            </div>

            <div class="row">
                <div class="form-group">            
                    <label for="specialite_med">Specialité: </label>
                    <input type="text" id="specialite_med" name="specialite_med" placeholder="Ex:ophtalmologue" required > 
                    </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="annee_diplome_med">L'année d'obtention du diplome: </label>
                    <input type="number" id="annee_diplome_med" name="annee_diplome_med" min="1950" max="<?php echo date('Y'); ?>" value="<?php echo date('Y'); ?>" required > 
                    </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="num_CNI_med">Numéro de carte d'identité national: </label>
                    <input type="text" id="num_CNI_med" name="num_CNI_med" placeholder="xxxxxxxxxxxxxxxxxxx" required minlength="18"> 
                    <div class="error"><?php echo $num_CNIERR; ?></div>
                </div>
            </div>

            <h4>Informations sur la localisation:</h4>

            <div class="row">
                <div class="form-group">
                    <label for="pays_med">Pays : </label>
                    <select id="pays_med" name="pays_med" required>
                        <option value="Algérie">Algérie</option>
                    </select> 
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="wilaya_med">Wilaya : </label>
                    <select id="wilaya_med" name="wilaya_med" required>
                        <option value="Tizi-Ouzou">Tizi-Ouzou</option>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="commune_med">Commune : </label>
                    <input type="text" id="commune_med" name="commune_med" placeholder="commune" required > 
                    <div class="error"><?php echo $communeErr ?></div>
                </div>
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="coordonnees_med_lat">La latitude de votre adresse: </label>
                    <input type="text" id="coordonnees_med_lat" name="coordonnees_med_lat" placeholder="Latitude" required > 
                    <div class="error"><?php echo $coordonnees_med_latErr ?></div>
                </div>
                <div class="form-group">
                    <label for="coordonnees_med_long">La longitude de votre adresse: </label>
                    <input type="text" id="coordonnees_med_long" name="coordonnees_med_long" placeholder="Longitude" required > 
                    <div class="error"><?php echo $coordonnees_med_longErr ?></div>
                </div>
            </div>

            <h4>Informations de connexion</h4>

            <div class="row">
                <div class="form-group">
                    <label for="email_med">E-mail: </label>
                    <input type="email" id="email_med" name="email_med" placeholder="Ex: nom@gmail.com" required > 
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
                    <input type="password" id="mdp_med" name="mdp_med" placeholder="********" required minlength="8"> 
                    <div class="error" ><?php echo $mdpErr ?><?php echo $error4 ?></div>
                </div>
                <div class="form-group">
                    <label for="confirm_mdp_med">Confirmer le mot de passe: </label>
                    <input type="password" id="confirm_mdp_med" name="confirm_mdp_med" placeholder="********" required > 
                    <div class="error"><?php echo $confirm_mdpErr ?></div>
                </div>
            </div>

            <div class="form-group">
                    <div class="form-footer">           
                        <input type="submit" class="btn" value="M'inscrire" name="submit_med">
                        <input id="reinitialiser" type="reset" class="btn" value="Réinitialiser">
                    </div>
                    <p>Vous avez déjà un compte? <a href="./Connexion_Medecins.php">Connectez-vous ici</a></p>
            </div>
        </form>
    </div>
    </section>
    <?php include_once 'Footer.php'?>
</body>
</html>
