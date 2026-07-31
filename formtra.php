<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <link rel="stylesheet" href="style.css">
</head>
<body>
     <header>
        <h1>AGENCE DE TRANSPORT</h1>
    </header>
    <nav>
        <a href="formchauf.php">Chauffeur</a>
        <a href="formvoy.php">voyage</a>
        <a href="formtra.php">trajet</a>
    </nav>
    <div class="total">
        <h2>Enregistrement dun trajet</h2>
        <form action="ajoutertra.php" method="POST">

            <label> ville de depart</label>
            <input type="text" name="ville_depart" required>

            <label> ville d'arrive</label>
            <input type="text" name="viile_arrive" required>

            <label> distance (KM)</label>
            <input type="number" name="distance" required>

            <label> tarif de base</label>
            <input type="number" name="tarif_base" required>

            
    <input type="submit" value="enregistrer">
        </form>
        <div class="suivant">
            <a href="formvoy.php">Precedant</a>
            <a href="formchauf.php">Accueil</a>
        </div>
    </div>
</body>
</html>