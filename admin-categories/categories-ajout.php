<?php 
function ajouterCategorie($conn){

    $nom = $_POST["nom"];
    $description = $_POST["description"];

    try {
        $sql = "INSERT INTO categories (nom,description) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute(["$nom","$description"]);
        header("location: categories.php");
    } catch (PDOException $th) {
        echo $th;
    }
}

if(isset($_POST["ajouter"])){
    // var_dump ($_POST["id"]);
    ajouterCategorie($conn);
}

?>