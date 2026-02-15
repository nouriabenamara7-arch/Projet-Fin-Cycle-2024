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
            // Requête SQL pour vérifier si l'e-mail existe dans la table des médecins
            $requete_medecin = "SELECT * FROM medecins WHERE email_med = :email";
            $stmt = $bdd->prepare($requete_medecin);
            $stmt->execute(array(':email' => $email));
            $row_medecin = $stmt->fetch(PDO::FETCH_ASSOC);

            // Vérification du statut de l'utilisateur
            if ($row_medecin) {
                if ($row_medecin['statut'] == 'Approuvé') {
                    // L'utilisateur est un médecin approuvé
                    if (password_verify($mot_de_passe_saisi, $row_medecin['mdp_med'])) {
                        // Mot de passe correct, connexion réussie
                        $_SESSION['logged_in'] = true;
                        $_SESSION['user_id'] = $row_medecin['id_med'];
                        $_SESSION['email'] = $row_medecin['email_med'];
                        $_SESSION['first_name'] = $row_medecin['prenom_med'];
                        $_SESSION['last_name'] = $row_medecin['nom_med'];
                        $_SESSION['tel'] = $row_medecin['tel_med'];
                        header("Location: Medecins.php");
                        exit();
                    } else {
                        $error1 = "Mot de passe incorrect.";
                    }
                } elseif ($row_medecin['statut'] == 'Refusé') {
                    // L'utilisateur est un médecin dont le compte a été refusé
                    $error1 = "Votre compte a été refusé.";
                } elseif ($row_medecin['statut'] == 'En attente') {
                    // L'utilisateur est un médecin en attente d'approbation
                    $error1 = "Votre compte est en attente d'approbation.";
                } else {
                $error1 = "L'adresse e-mail n'existe pas.";
                }
            }
    }
}
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>ProxyMed - Connexion Medecins</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/ProxyMed/style/Authentification.css">
</head>
<body> 
    <?php include_once 'Header.php'?>
    <!-- Login section-->
    <section class="login">
        <div class="container">
            <h3>Connexion Medecins</h3>
            <?php
            if (!empty($error1)) {
                echo '<div class="alert alert-danger">' . $error1 . '</div>';
            }
            ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            
                <div class="row">
                <div class="form-group">
                    <label for="email">E-mail: </label>
                    <input type="text" name="email" placeholder="Entrez votre adresse e-mail" class="box form-control">
                    <div class="error">
                        <?php echo $error3 ?>
                    </div>
                </div>
                </div>
                    <div class="form-group">
                        <label for="mdp">Mot de passe: </label>
                        <input type="password" name="password" placeholder="Entrez votre mot de passe" class="box"> 
                    <div class="error" ><?php echo $error2 ?></div>

                <div class="form-group">
                    <div class="form-footer">           
                        <input type="submit" value="Connexion" name="submit" class="btn">
                    </div>
                    <p>Vous êtes un patient ? <br> Connectez-vous maintenant <a href="Connexion_Patients.php">Ici</a></p> 
                    <br>
                    <p>Vous n'avez pas de compte ? <br> Inscrivez-vous maintenant en tant que  <a href="InscriptionMedecins.php">Médecin</a> / <a href="InscriptionPatients.php">Patient</a></p> 
                </div>  
            </form>

        </div>
    </section>
    <?php include_once 'Footer.php'?>
</body>

</html>
