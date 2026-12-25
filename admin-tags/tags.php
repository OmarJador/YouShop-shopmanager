<?php 
require "./../database.php";
require "./tags-affichage.php";


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tags | ShopManager</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-1">

<!-- Barre de navigation -->
<nav class="navbar lg:navbar-expand border-bottom" aria-label="Navigation principale">
    <div class="container">
        <a class="navbar-brand" href="index.php">ShopManager</a>

        <button class="btn-icon navbar-toggler" type="button" data-bs-toggle="drawer"
                data-bs-target="#menuNavigation" aria-controls="menuNavigation" aria-label="Ouvrir le menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <dialog class="drawer drawer-end" id="menuNavigation" aria-labelledby="titreMenu">
            <div class="drawer-header">
                <h2 class="drawer-title" id="titreMenu">Menu</h2>
                <button class="btn-close" type="button" data-bs-dismiss="drawer" aria-label="Fermer"></button>
            </div>
            <div class="drawer-body">
                <!-- Section admin -->
                <span class="navbar-text fw-semibold lg:me-2" id="sectionAdmin">Admin</span>
                <ul class="nav navbar-nav" aria-labelledby="sectionAdmin">
                    <li class="nav-item"><a class="nav-link" href="categories.php">Catégories</a></li>
                    <li class="nav-item"><a class="nav-link active" aria-current="page" href="tags.php">Tags</a></li>
                    <li class="nav-item"><a class="nav-link" href="produits.php">Produits</a></li>
                </ul>

                <!-- Section utilisateur -->
                <span class="navbar-text fw-semibold lg:ms-auto lg:me-2" id="sectionUtilisateur">Utilisateur</span>
                <ul class="nav navbar-nav" aria-labelledby="sectionUtilisateur">
                    <li class="nav-item"><a class="nav-link" href="index.php">Produits</a></li>
                </ul>
            </div>
        </dialog>
    </div>
</nav>

<main class="container py-6">

    <header class="mb-6">
        <h1 class="fs-3xl mb-1">Tags</h1>
        <p class="fg-2 mb-0">Gérez les tags de vos produits.</p>
    </header>

    <div class="row g-6">

        <!-- Formulaire d'ajout -->
        <section class="col-12 lg:col-4">
            <div class="card">
                <form class="card-body" method="post">
                    <h2 class="fs-lg">Ajouter un tag</h2>

                    <div class="form-field">
                        <label class="form-label" for="nom">Nom</label>
                        <input class="form-control" type="text" id="nom" name="nom" maxlength="50" required>
                    </div>

                    <button class="btn-solid theme-primary" type="submit" name="ajouter">Ajouter</button>
                </form>
            </div>
        </section>

        <!-- Liste des tags -->
        <section class="col-12 lg:col-8">
            <div class="table-card bg-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Nom</th>
                                <th scope="col" class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Ligne d'exemple : à répéter pour chaque tag -->
                            <tr>
                                <td class="fg-2">1</td>
                                <td class="fw-semibold">Nouveau</td>
                                <td>
                                    <div class="d-flex justify-content-end gap-2">
                                        <a class="btn-outline btn-sm theme-primary" href="tags.php?id=1">Modifier</a>
                                        <form method="post">
                                            <input type="hidden" name="id" value="1">
                                            <button class="btn-outline btn-sm theme-danger" type="submit" name="supprimer">Supprimer</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <!-- Fin de la ligne d'exemple -->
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
