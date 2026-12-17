<section class="tpl-style-75">

    <div class="tpl-style-76">
        <a href="/">Accueil</a> / Produits
    </div>

    <div class="tpl-style-78">

        <h1 class="tpl-style-79">Tous nos produits.</h1>

        <p class="tpl-style-80">
            Découvrez l'ensemble de nos pièces pour femmes,
            hommes et enfants.
        </p>

    </div>

    <nav class="tpl-style-81">

        <a
            href="/produits"
            class="<?= $active === null ? 'tpl-style-82' : 'tpl-style-83' ?>"
        >
            Tout
        </a>

        <?php foreach ($categories as $categorie): ?>

            <a
                href="/categorie/<?= e($categorie['id']) ?>"
                class="<?= $active === (int) $categorie['id'] ? 'tpl-style-82' : 'tpl-style-83' ?>"
            >
                <?= e($categorie['nom']) ?>
            </a>

        <?php endforeach; ?>

    </nav>

</section>

<section class="tpl-style-84">

    <?php if (empty($produits)): ?>

        <p>Aucun produit pour le moment.</p>

    <?php else: ?>

        <div class="tpl-style-85">

            <?php foreach ($produits as $produit): ?>

                <article class="tpl-style-86">

                    <a href="/produit/<?= e($produit['id']) ?>">

                        <img
                            src="/<?= e($produit['photo']) ?>"
                            alt="<?= e($produit['nom']) ?>"
                            class="product-image"
                        >

                    </a>

                    <div class="tpl-style-87">

                        <a href="/produit/<?= e($produit['id']) ?>">

                            <span class="tpl-style-88">
                                <?= e($produit['nom']) ?>
                            </span>

                        </a>

                        <strong>
                            $<?= number_format(
                                (float) $produit['prix'],
                                2,
                                '.',
                                ''
                            ) ?>
                        </strong>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>

