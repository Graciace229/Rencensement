<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Connexion à la DB (à réutiliser dans tous les fichiers)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "recensement_db";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}

// Si formulaire étape 1 soumis
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['etape1'])) {
    $_SESSION['nom'] = mysqli_real_escape_string($conn, $_POST['nom']);
    $_SESSION['prenoms'] = mysqli_real_escape_string($conn, $_POST['prenoms']);
    $_SESSION['sexe'] = mysqli_real_escape_string($conn, $_POST['sexe']);
    header("Location: etape2.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recensement d'Informations - Étape 1</title>
    <style>
        body { font-family: Arial, sans-serif; background: linear-gradient(to right, #f0f4f8, #d9e2ec); margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        h1 { text-align: center; color: #333; }
        form { display: flex; flex-direction: column; }
        label { margin: 10px 0 5px; font-weight: bold; }
        input, select { padding: 10px; border: 1px solid #ccc; border-radius: 5px; transition: border 0.3s; }
        input:focus, select:focus { border-color: #007bff; }
        button { background: #007bff; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer; transition: background 0.3s; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Recensement d'Informations - Étape 1 : Infos de Base</h1>
        <form method="POST">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" required value="<?php echo isset($_SESSION['nom']) ? $_SESSION['nom'] : ''; ?>">

            <label for="prenoms">Prénoms :</label>
            <input type="text" id="prenoms" name="prenoms" required value="<?php echo isset($_SESSION['prenoms']) ? $_SESSION['prenoms'] : ''; ?>">

            <label for="sexe">Sexe :</label>
            <select id="sexe" name="sexe" required>
                <option value="">Sélectionnez</option>
                <option value="Homme" <?php echo (isset($_SESSION['sexe']) && $_SESSION['sexe'] == 'Homme') ? 'selected' : ''; ?>>Homme</option>
                <option value="Femme" <?php echo (isset($_SESSION['sexe']) && $_SESSION['sexe'] == 'Femme') ? 'selected' : ''; ?>>Femme</option>
                <option value="Autre" <?php echo (isset($_SESSION['sexe']) && $_SESSION['sexe'] == 'Autre') ? 'selected' : ''; ?>>Autre</option>
            </select>

            <button type="submit" name="etape1">Suivant</button>
        </form>
    </div>
</body>
</html>