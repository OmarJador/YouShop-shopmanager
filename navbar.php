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
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="categories.php">Catégories</a></li>
                        <li class="nav-item"><a class="nav-link" href="tags.php">Tags</a></li>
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