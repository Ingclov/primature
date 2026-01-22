<?php
require_once('../config/db_config.php');

if (isset($_POST['nom'])){
    $nom = $_POST['nom'];
}
else{
    echo $nom. 'nom defini';
}

if(isset($_POST['prenom'])){
    $prenom = $_POST['prenom'];
}
else{
    echo $prenom. 'prenom defini';
}

if(isset($_POST['pseudo'])){
    $pseudo = $_POST['pseudo'];
}
else{
    echo $pseudo. 'pseudo defini';
}

if(isset($_POST['poste'])){
    $poste = $_POST['poste'];
}
else{
    echo $poste. 'poste defini';
}

if(isset($_POST['ministere'])){
    $ministere = $_POST['ministere'];
}
else{
    echo $ministere. 'prenom defini';
}

if(isset($_POST['etat'])){
    $etat = $_POST['etat'];
}
else{
    echo $etat. 'etat defini';
}

if(isset($_POST['password'])){
    $password = $_POST['password'];
}
else{
    echo $password. 'password defini';
}

$sql = "iNSERT INTO `users` (`nom`, `prenom`, `pseudo`, `poste`, `ministere`, `etat`, `password`) VALUES (?,?,?,?,?,?,?)";
$stmt = $pdo->prepare($sql);
$stmt->execute(array($nom, $prenom, $pseudo, $poste, $ministere, $etat, $password));
header("Location: ../pages/usersList.php");
echo 'Users added successfuly';

?>