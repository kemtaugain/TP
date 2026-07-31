<?php 
require('connect.php');
if(isset($_POST['ville_depart'])){
$ville_depart = $_POST['ville_depart']; 
$ville_arrive = $_POST['ville_arrive']; 
$distance = $_POST['distance'];
$tarif_base = $_POST['tarif_base'];  
$sql = "INSERT INTO trajet (ville_depart,ville_arrive,distance,tarif_base) VALUES(?,?,?,?)";
$requete = $pdo->prepare($sql); 
$requete->execute([$ville_depart,$ville_arrive,$distance,$tarif_base]); 
echo "eleve enregistrem avec succes.";
}

