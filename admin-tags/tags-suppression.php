<?php

function supprimerTag($conn,$id){

$sql = "DELETE FROM tags WHERE tags.id = ?";
$stmt = $conn->prepare($sql);
$stmt->execute(["$id"]);

header("location: tags.php");



}

if(isset($_POST["supprimer"])){
    supprimerTag($conn,$_POST["id"]);
}


?>