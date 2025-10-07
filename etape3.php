<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "recensement_db";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}

if (!isset($_SESSION['adresse'])) {
    header("Location: etape2.php");
    exit();
}

// Inclure PHPMailer
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$email_destinataire = "ratacter@gmail.com";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['etape3'])) {
    $_SESSION['message'] = mysqli_real_escape_string($conn, $_POST['message']);

    // Insertion en base de données
    $sql = "INSERT INTO utilisateurs (nom, prenoms, sexe, adresse, date_naissance, lieu_naissance, telephone, whatsapp, message)
            VALUES ('{$_SESSION['nom']}', '{$_SESSION['prenoms']}', '{$_SESSION['sexe']}', '{$_SESSION['adresse']}', '{$_SESSION['date_naissance']}', '{$_SESSION['lieu_naissance']}', '{$_SESSION['telephone']}', '{$_SESSION['whatsapp']}', '{$_SESSION['message']}')";

    if ($conn->query($sql) === TRUE) {
        // Configuration de PHPMailer
        $mail = new PHPMailer(true);
        try {
            // Paramètres du serveur SMTP
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'ratacter@gmail.com'; // Remplace par ton adresse Gmail
            $mail->Password = 'fgbrxfhplwdsvvlo'; // Remplace par ton mot de passe d'application
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;

            // Destinataire, expéditeur et sujet
            $mail->setFrom('ratacter@gmail.com', 'Recensement Site');
            $mail->addAddress($email_destinataire);
            $mail->Subject = 'Nouveau Recensement d\'Informations';

            // Corps de l'email (HTML)
            $mail->isHTML(true);
            $mail->Body = "
                <h2>Nouveau Recensement</h2>
                <p><strong>Nom :</strong> {$_SESSION['nom']}</p>
                <p><strong>Prénoms :</strong> {$_SESSION['prenoms']}</p>
                <p><strong>Sexe :</strong> {$_SESSION['sexe']}</p>
                <p><strong>Adresse :</strong> {$_SESSION['adresse']}</p>
                <p><strong>Date de Naissance :</strong> {$_SESSION['date_naissance']}</p>
                <p><strong>Lieu de Naissance :</strong> {$_SESSION['lieu_naissance']}</p>
                <p><strong>Téléphone :</strong> {$_SESSION['telephone']}</p>
                <p><strong>WhatsApp :</strong> {$_SESSION['whatsapp']}</p>
                <p><strong>Message :</strong> {$_SESSION['message']}</p>
            ";
            $mail->AltBody = "Nom: {$_SESSION['nom']}\nPrénoms: {$_SESSION['prenoms']}\nSexe: {$_SESSION['sexe']}\nAdresse: {$_SESSION['adresse']}\nDate de Naissance: {$_SESSION['date_naissance']}\nLieu de Naissance: {$_SESSION['lieu_naissance']}\nTéléphone: {$_SESSION['telephone']}\nWhatsApp: {$_SESSION['whatsapp']}\nMessage: {$_SESSION['message']}";

            // Envoi de l'email
            $mail->send();
            echo "<p style='color: green; text-align: center;'>Données envoyées avec succès ! Merci.</p>";
        } catch (Exception $e) {
            echo "<p style='color: red; text-align: center;'>Erreur lors de l'envoi de l'email: {$mail->ErrorInfo}</p>";
        }

        // Nettoyage session
        session_destroy();
    } else {
        echo "<p style='color: red; text-align: center;'>Erreur: " . $conn->error . "</p>";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recensement d'Informations - Étape 3</title>
    <style>
        body { font-family: Arial, sans-serif; background: linear-gradient(to right, #f0f4f8, #d9e2ec); margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #333; }
        form { display: flex; flex-direction: column; }
        label { margin: 10px 0 5px; font-weight: bold; }
        textarea { padding: 10px; border: 1px solid #ccc; border-radius: 5px; transition: border 0.3s; }
        textarea:focus { border-color: #007bff; }
        button { background: #007bff; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; transition: background 0.3s; }
        button:hover { background: #0056b3; }
        a { text-align: center; display: block; margin-top: 10px; color: #007bff; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Recensement d'Informations - Étape 3 : Message ou Avis</h1>
        <form method="POST">
            <label for="message">Votre Message ou Avis :</label>
            <textarea id="message" name="message" rows="5" required><?php echo isset($_SESSION['message']) ? $_SESSION['message'] : ''; ?></textarea>

            <button type="submit" name="etape3">Envoyer</button>
        </form>
        <a href="etape2.php">Retour à l'étape 2</a>
    </div>
</body>
</html>