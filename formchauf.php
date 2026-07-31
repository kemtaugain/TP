<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="">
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
        <h2>Enregistrement dun Chauffeur</h2>
        <form action="ajouterchauf.php" method="POST">
            <label> Matricule</label>
            <input type="text" name="matricule" required>

            <label> Nom complet</label>
            <input type="text" name="nom_complet" required>

            <label> Telephone</label>
            <input type="text" name="telephone" required>

            <label> Type de Permis</label>
            <input type="text" name="type_permis" required>

            <label> Numero du permis</label>
            <input type="text" name="numero_permis" required>

            <label> Date dexpiration</label>
            <input type="date" name="date_expiration_permis" required>
            
    <input type="submit" value="enregistrer">
        </form>
        <div class="suivant">
            <a href="formvoy.php">
                suivant
            </a>
        </div>
    </div>
</body>
</html>