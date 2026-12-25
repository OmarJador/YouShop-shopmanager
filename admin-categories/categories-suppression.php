<?php
function supprimerCategorie($conn, $id)
{

    try {
        $sql = "DELETE FROM categories WHERE categories.id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute(["$id"]);
        header("location: categories.php");
        echo "supp success";
    } catch (PDOException $th) {
        echo $th;
    }
}

if (isset($_POST["supprimer"])) {
    supprimerCategorie($conn, $_POST["id"]);
}
