<?php

function afficherTags($conn)
{
    $sql = "SELECT * FROM tags";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $tags = $stmt->fetchAll();

    foreach ($tags as $tag) {
        $id = $tag["id"];
        $nom = htmlspecialchars($tag["nom"]);
        echo <<<HTML
                                    <tr>
                                <td class="fg-2">$id</td>
                                <td class="fw-semibold">$nom</td>
                                <td>
                                    <div class="d-flex justify-content-end gap-2">
                                        <a class="btn-outline btn-sm theme-primary" href="tags.php?id=$id">Modifier</a>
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
