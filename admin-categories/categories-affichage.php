<?php
function afficherCategories($conn)
{
    $sql = "SELECT * FROM categories";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $categories = $stmt->fetchAll();

    foreach ($categories as $categorie) {
        $id = $categorie["id"];
        $nom = htmlspecialchars($categorie["nom"]);
        $description = htmlspecialchars($categorie["description"]);

        echo <<<HTML
            <tr>
                <td class="fg-2">$id</td>
                <td class="fw-semibold">$nom</td>
                <td>$description</td>
                <td>
                    <div class="d-flex justify-content-end gap-2">
                        <a class="btn-outline btn-sm theme-primary" href="./categories.php?id=$id">Modifier</a>
                        <form method="post">
                            <input type="hidden" name="id" value="$id">
                            <button class="btn-outline btn-sm theme-danger" type="submit" name="supprimer">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
        HTML;
    }
}

