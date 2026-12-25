<?php
require  "./../database.php";

require  "./categories-affichage.php";

require  "./categories-ajout.php";

require  "./categories-suppression.php";

require "./categories-modification.php";

?>



<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catégories | ShopManager</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css">
</head>

<body class="bg-1">

    <?php require "./../navbar.php" ?>

    <main class="container py-6">

        <header class="mb-6">
            <h1 class="fs-3xl mb-1">Catégories</h1>
            <p class="fg-2 mb-0">Gérez les catégories de votre boutique.</p>
        </header>

        <div class="row g-6">

            <!-- Formulaire d'ajout -->
            <section class="col-12 lg:col-4">
                <div class="card">
                    <form class="card-body" method="POST" action="">
                        <input type="hidden" name="id" value="<?= $id ?>">
                        <h2 class="fs-lg">Ajouter une catégorie</h2>

                        <div class="form-field">
                            <label class="form-label" for="nom">Nom</label>
                            <input class="form-control" type="text" id="nom" name="nom" maxlength="100" value="<?= htmlspecialchars($nom) ?>" required>
                        </div>

                        <div class="form-field">
                            <label class="form-label" for="description">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4" required><?= htmlspecialchars($description) ?></textarea>
                        </div>

                        <?php if ($id): ?>
                            <button class="btn-solid theme-primary" type="submit" name="modifier">Enregistrer</button>
                        <?php else: ?>
                            <button class="btn-solid theme-primary" type="submit" name="ajouter">Ajouter</button>
                        <?php endif; ?>
                    </form>
                </div>
            </section>

            <!-- Liste des catégories -->
            <section class="col-12 lg:col-8">
                <div class="table-card bg-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Nom</th>
                                    <th scope="col">Description</th>
                                    <th scope="col" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php afficherCategories($conn) ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <!-- Nécessaire pour ouvrir le menu sur petit écran -->
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>