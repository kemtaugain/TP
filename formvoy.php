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
        <h2>Enregistrement dun voyager</h2>
        <form action="ajoutervoy.php" method="POST">

            <label> date</label>
            <input type="date" name="date_voyage" required>

            <label> heure </label>
            <input type="text" name="heure_depart" required>

            
    <input type="submit" value="enregistrer">

        </form>
        <div class="suivant">
            <a href="formchauf.php">Precedent</a>
            <a href="formtra.php">suivant</a>
        </div>
    </div>
</body>
</html>
