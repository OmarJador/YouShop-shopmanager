<?php
// Valeurs vides = mode ajout
$id = '';
$nom = '';
$description = '';

// Clic sur Enregistrer : on sauvegarde
if (isset($_POST['modifier'])) {
    $sql = $conn->prepare('UPDATE categories SET nom = ?, description = ? WHERE id = ?');
    $sql->execute([$_POST['nom'], $_POST['description'], $_POST['id']]);
    header('Location: categories.php');
    exit;
}

// Clic sur Modifier : on récupère la catégorie
if (isset($_GET['id'])) {
    $sql = $conn->prepare('SELECT * FROM categories WHERE id = ?');
    $sql->execute([$_GET['id']]);
    $categorie = $sql->fetch(PDO::FETCH_ASSOC);

    if ($categorie) {
        $id = $categorie['id'];
        $nom = $categorie['nom'];
        $description = $categorie['description'];
    }
}