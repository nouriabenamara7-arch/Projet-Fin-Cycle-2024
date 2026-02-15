<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["med_id"])) {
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

    // Vérification de l'action de suppression
    if ($_POST['action'] === 'supp') {
        $med_id = $_POST['med_id'];

        // Préparation et exécution de la requête de suppression
        $stmt = $bdd->prepare("DELETE FROM medecins WHERE id_med = :med_id");
        $stmt->bindParam(':med_id', $med_id);
        $stmt->execute();

        // Vérification de la réussite de la suppression avant la redirection
        if ($stmt->rowCount() > 0) {
            // Redirection vers la page principale des demandes d'inscription
            header("Location: Admins.php");
            exit;
        } else {
            echo "La suppression du médecin a échoué.";
        }
    }
} else {
    // Gérer le cas où l'ID du médecin n'est pas fourni ou la méthode de requête n'est pas POST
    header("Location: error.php");
    exit;
}
?>
