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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['med_id']) && isset($_POST['action'])) {
        $med_id = $_POST['med_id'];
        $action = $_POST['action'];

        // Mettre à jour le statut du médecin en fonction de l'action choisie
        if ($action === 'accept') {
            $stmt = $bdd->prepare("UPDATE medecins SET statut = 'Approuvé' WHERE id_med = :med_id");
        } elseif ($action === 'reject') {
            $stmt = $bdd->prepare("UPDATE medecins SET statut = 'Refusé' WHERE id_med = :med_id");
        }

        $stmt->bindParam(':med_id', $med_id);
        $stmt->execute();
    }
}

// Redirection vers la page principale des demandes d'inscription
header("Location: Admins.php");
exit;
?>
