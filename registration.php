<?php
session_start();
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Get form data
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $email = $_POST['email'];
        $cin = $_POST['cin'];
        $pseudo = $_POST['pseudo'];
        $password = password_hash($_POST['donor-password'], PASSWORD_DEFAULT);
        $telephone = $_POST['donor-phone'] ?? null;

        // Insert into donateur table
        $stmt = $conn->prepare("INSERT INTO donateur 
            (nom, prenom, email, CIN, pseudo, pwrd, telephone) 
            VALUES (?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->bind_param("sssssss",
            $nom,
            $prenom,
            $email,
            $cin,
            $pseudo,
            $password,
            $telephone
        );

        if ($stmt->execute()) {
            $_SESSION['success'] = "Inscription réussie! Vous pouvez maintenant vous connecter.";
            header("Location: connexion.php");
            exit();
        }
    } catch (Exception $e) {
        $_SESSION['error'] = "Erreur lors de l'inscription: " . $e->getMessage();
        header("Location: inscription.php");
        exit();
    }
}
?>
<?php
session_start();
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Get form data
        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $cin = $_POST['cin'];
        $email = $_POST['email'];
        $nom_association = $_POST['name'];
        $adresse = $_POST['address'];
        $matricule = $_POST['registration'];
        $telephone = $_POST['phone'];
        $pseudo = $_POST['association-pseudo'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        // Handle logo upload
        $logo = null;
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] == UPLOAD_ERR_OK) {
            $logo = file_get_contents($_FILES['logo']['tmp_name']);
        }

        // Insert into responsable_association table
        $stmt = $conn->prepare("INSERT INTO responsable_association 
            (nom, prenom, CIN, email, nom_association, adresse_association, 
            matricule_fiscal, telephone, pseudo, pwrd, logo) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->bind_param("ssssssssssb",
            $nom,
            $prenom,
            $cin,
            $email,
            $nom_association,
            $adresse,
            $matricule,
            $telephone,
            $pseudo,
            $password,
            $logo
        );

        $stmt->send_long_data(10, $logo); // For blob data

        if ($stmt->execute()) {
            $_SESSION['success'] = "Inscription de l'association réussie!";
            header("Location: connexion.php");
            exit();
        }
    } catch (Exception $e) {
        $_SESSION['error'] = "Erreur lors de l'inscription: " . $e->getMessage();
        header("Location: inscription.php");
        exit();
    }
}
?>