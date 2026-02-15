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
            // Requête SQL pour vérifier si l'e-mail existe dans la table des admins
            $requete_admin = "SELECT * FROM admins WHERE email_admin = :email";
            $stmt = $bdd->prepare($requete_admin);
            $stmt->execute(array(':email' => $email));
            $row_admin = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row_admin) {
                // L'utilisateur est un administrateur
                if (password_verify($mot_de_passe_saisi, $row_admin['mdp_admin'])) {
                    $_SESSION['logged_in'] = true;
                    $_SESSION['email'] = $row_admin['email_admin'];
                    header("Location: Admins.php"); 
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
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>ProxyMed - Connexion Admins</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/ProxyMed/style/Authentification.css">
</head>
<body> 
    <?php include_once 'Header.php'?>
    <!-- Login section-->
    <section class="login">
        <div class="container">
            <h3>Connexion Admins</h3>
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
                    <div class="error" ><?php echo $error2 ?><?php echo $error1 ?></div>
                </div>
                <div class="form-group">
                    <div class="form-footer">
                        <input type="submit" value="Connexion" name="submit" class="btn">
                    </div>
                </div>

        </div>
    </section>
    <?php include_once 'Footer.php'?>
</body>

</html>
