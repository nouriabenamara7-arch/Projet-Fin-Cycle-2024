<?php
session_start();

$servername = "localhost";
$username = "root";
$password = ""; // Assurez-vous d'avoir défini votre mot de passe si nécessaire
$dbname = "ProxyMedBdd";

// Connexion à la base de données
try {
    $bdd = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
}

$error1 = $error2 = $error3 = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    // Récupération de l'adresse e-mail et du mot de passe soumis
    $email = $_POST['email'];
    $mot_de_passe_saisi = $_POST['password'];
    
    // Vérification si l'e-mail est vide
    if (empty($email) || empty($mot_de_passe_saisi)) {
        $error2 = "Veuillez saisir l'adresse e-mail et le mot de passe";
    } else {
        // Vérification de la syntaxe de l'adresse e-mail
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error3 = "Le format de l'adresse e-mail saisie n'est pas valide";
        } else {
            // Requête SQL pour vérifier si l'e-mail existe dans la table des patients
            $requete_patient = "SELECT * FROM patients WHERE email_patient = :email";
            $stmt = $bdd->prepare($requete_patient);
            $stmt->execute(array(':email' => $email));
            $row_patient = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row_patient) {
                // L'utilisateur est un patient
                if (password_verify($mot_de_passe_saisi, $row_patient['mdp_patient'])) {
                    $_SESSION['logged_in'] = true;
                    $_SESSION['user_id'] = $row_patient['id_patient'];
                    $_SESSION['email'] = $row_patient['email_patient'];
                    $_SESSION['first_name'] = $row_patient['prenom_patient'];
                    $_SESSION['last_name'] = $row_patient['nom_patient'];
                    $_SESSION['tel'] = $row_patient['tel_patient'];
                    // Mot de passe correct, connexion réussie
                    header("Location: Patients.php");
                    exit();
                } else {
                    $error1 = "Mot de passe incorrect.";
                }
            } else {
                $error1 = "L'adresse e-mail n'existe pas.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>ProxyMed - Connexion Patients</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/ProxyMed/style/Authentification.css">
</head>
<body>
    <?php include_once 'Header.php'?>
    <!-- Login section -->
    <section class="login">
        <div class="container">
            <h3>Connexion Patient</h3>
            <?php
            if (!empty($error1)) {
                echo '<div class="alert alert-danger">' . $error1 . '</div>';
            }
            if (!empty($error2)) {
                echo '<div class="alert alert-danger">' . $error2 . '</div>';
            }
            if (!empty($error3)) {
                echo '<div class="alert alert-danger">' . $error3 . '</div>';
            }
            ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                <div class="row">
                    <div class="form-group">
                        <label for="email">E-mail: </label>
                        <input type="text" name="email" placeholder="Entrez votre adresse e-mail" class="box form-control">
                    </div>
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe: </label>
                    <input type="password" name="password" placeholder="Entrez votre mot de passe" class="box">
                </div>
                <div class="form-group">
                    <div class="form-footer">
                        <input type="submit" value="Connexion" name="submit" class="btn">
                    </div>
                    <p>Vous êtes un médecins ? <br> Connectez-vous maintenant <a href="Connexion_Medecins.php">Ici</a></p>
                    <br>
                    <p>Vous n'avez pas de compte ? <br> Inscrivez-vous maintenant en tant que  <a href="InscriptionMedecins.php">Médecin</a> / <a href="InscriptionPatients.php">Patient</a></p>
                </div>
            </form>
        </div>
    </section>
    <?php include_once 'Footer.php'?>
</body>
</html>
