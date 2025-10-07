<?php
include 'index.php'; 

if (!isset($_SESSION['nom'])) {
    header("Location: index.php"); 
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['etape2'])) {
    $_SESSION['adresse'] = mysqli_real_escape_string($conn, $_POST['adresse']);
    $_SESSION['date_naissance'] = mysqli_real_escape_string($conn, $_POST['date_naissance']);
    $_SESSION['lieu_naissance'] = mysqli_real_escape_string($conn, $_POST['lieu_naissance']);
    $_SESSION['telephone'] = mysqli_real_escape_string($conn, $_POST['telephone']);
    $_SESSION['whatsapp'] = mysqli_real_escape_string($conn, $_POST['whatsapp']);
    header("Location: etape3.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recensement d'Informations - Étape 2</title>
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <div class="container">
        <h1>Recensement d'Informations - Étape 2 : Infos Personnelles</h1>
        <form method="POST">
            <label for="adresse">Adresse :</label>
            <input type="text" id="adresse" name="adresse" value="<?php echo isset($_SESSION['adresse']) ? $_SESSION['adresse'] : ''; ?>">

            <label for="date_naissance">Date de Naissance :</label>
            <input type="date" id="date_naissance" name="date_naissance" value="<?php echo isset($_SESSION['date_naissance']) ? $_SESSION['date_naissance'] : ''; ?>">

            <label for="lieu_naissance">Lieu de Naissance :</label>
            <input type="text" id="lieu_naissance" name="lieu_naissance" value="<?php echo isset($_SESSION['lieu_naissance']) ? $_SESSION['lieu_naissance'] : ''; ?>">

            <label for="telephone">Numéro de Téléphone :</label>
            <input type="tel" id="telephone" name="telephone" pattern="[0-9]{10}" value="<?php echo isset($_SESSION['telephone']) ? $_SESSION['telephone'] : ''; ?>">

            <label for="whatsapp">Numéro WhatsApp :</label>
            <input type="tel" id="whatsapp" name="whatsapp" pattern="[0-9]{10}" value="<?php echo isset($_SESSION['whatsapp']) ? $_SESSION['whatsapp'] : ''; ?>">

            <button type="submit" name="etape2">Suivant</button>
        </form>
        <a href="index.php">Retour à l'étape 1</a>
    </div>
</body>
</html>