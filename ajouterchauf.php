<?php 
require('connect.php');
if(isset($_POST['matricule'])){
$matricule = $_POST['matricule']; 
$nom = $_POST['nom_complet']; 
$telephone = $_POST['telephone']; 
$type = $_POST['type_permis'];
$numero = $_POST['numero_permis'];  
$date= $_POST['date_expiration_permis']; 
$sql = "INSERT INTO chauffeur(matricule,nom_complet,telephone,type_permis,numero_permis,date_expiration_permis) VALUES(?,?,?,?,?,?)";
$requete = $pdo->prepare($sql); 
$requete->execute([$matricule,$nom,$telephone,$type,$numero,$date]); 
echo "eleve enregistre avec succes.";
}
