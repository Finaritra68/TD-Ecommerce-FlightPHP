<div class="tpl-style-2">
    Livraison offerte dès 100 $ · Nouvelle collection de printemps
</div>

<header class="tpl-style-3">

    <a class="tpl-style-4" href="/">Hexashop</a>

    <nav class="tpl-style-5" aria-label="Navigation principale">

        <a class="tpl-style-6" href="/">Accueil</a>

        <?php foreach ($categories as $categorie): ?>

            <a class="tpl-style-6"
               href="/categorie/<?= e($categorie['id']) ?>">

                <?= e($categorie['nom']) ?>

            </a>

        <?php endforeach; ?>

        <a class="tpl-style-6" href="/produits">Produits</a>

        <a class="tpl-style-6" href="/#contact">À propos</a>

        <a class="tpl-style-6" href="/#contact">Contact</a>

    </nav>

    <a class="tpl-style-7" href="/">Panier (0)</a>

</header>