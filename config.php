<?php
require 'connexion.php';


if (isset($_POST['submit'])) {

  $pseudo = $_POST["pseudo"];
  $password = $_POST["password"];
  $link = mysqli_connect("localhost", "root", "", "pweb2");
  $result= mysqli_query($link,"SELECT * FROM donateur WHERE pseudo = '$pseudo' and password = '$password'");


if (empty($pseudo)) {
  echo "<font color='red'><b> Veuillez inserer votre nom d'utilisateur </b></font>";
} else if (empty($password)) {
  echo "<font color='red'><b> Veuillez inserer votre mot de passe </b></font>";
}
else if  (mysqli_num_rows($result)!=0){
session_start();
$_SESSION["pseudo"]=$pseudo;
$result1= mysqli_query($link,"SELECT nom FROM donateur WHERE pseudo = '$pseudo' and password = '$password'");
if ($row=mysqli_fetch_assoc($result1)){
$_SESSION["nom"]=$row['nom'];
var_dump($_SESSION);
header("Location: projets.html"); 
exit(); }} else {
                echo "<font color='red'><b> Utilisateur non existant ou bien vous avez mal saisie vos coordonnees !  </b></font>";
              }
}
?>