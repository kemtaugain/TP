<?php 
require('connect.php');
if(isset($_POST['date_voyage'])){
$date = $_POST['date_voyage']; 
$heure= $_POST['heure_depart']; 
$sql = "INSERT INTO voyage(date_voyage,heure_depart) VALUES(?,?)";
$requete = $pdo->prepare($sql); 
$requete->execute([$date,$heure]); 
echo "eleve enregistre avec succes.";
}