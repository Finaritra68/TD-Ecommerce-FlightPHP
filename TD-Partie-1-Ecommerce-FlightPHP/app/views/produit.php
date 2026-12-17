<?php
$prix = (float) $produit['prix'];
?>

<section class="fiche-produit">

    <div class="fiche-fil-ariane">
        <a href="/">Accueil</a> /
        <a href="/categorie/<?= e($produit['categorie_id']) ?>">
            <?= e($produit['categorie_nom']) ?>
        </a> /
        <?= e($produit['nom']) ?>
    </div>

    <div class="fiche-produit-contenu">

        <div class="fiche-produit-photo">
            <img
                src="/<?= e($produit['photo']) ?>"
                alt="<?= e($produit['nom']) ?>"
            >
        </div>

        <div class="fiche-produit-infos">

            <span class="fiche-categorie">
                <?= e($produit['categorie_nom']) ?>
            </span>

            <h1><?= e($produit['nom']) ?></h1>

            <p class="fiche-prix">
                $<?= number_format($prix, 2, '.', '') ?>
            </p>

            <p class="fiche-description">
                <?= e($produit['description']) ?>
            </p>

            <div class="fiche-commande">

                <label for="quantite">Quantité</label>

                <div class="fiche-quantite">
                    <button type="button" id="moins">−</button>

                    <span id="quantite">1</span>

                    <button type="button" id="plus">+</button>
                </div>

                <div class="fiche-total">
                    <span>Total :</span>
                    <strong id="total">
                        $<?= number_format($prix, 2, '.', '') ?>
                    </strong>
                </div>

                <button type="button" class="fiche-bouton">
                    Ajouter au panier
                </button>

            </div>
        </div>

    </div>
</section>

<section class="tpl-style-113">

    <div class="tpl-style-114">
        <h2 class="tpl-style-115">Vous aimerez aussi.</h2>

        <a href="/categorie/<?= e($produit['categorie_id']) ?>"
           class="tpl-style-116">
            Voir toute la catégorie
        </a>
    </div>

    <?php if (empty($similaires)): ?>

        <p>Aucun produit similaire pour le moment.</p>

    <?php else: ?>

        <div class="tpl-style-117">

            <?php foreach ($similaires as $similaire): ?>

                <a href="/produit/<?= e($similaire['id']) ?>">

                    <img
                        src="/<?= e($similaire['photo']) ?>"
                        alt="<?= e($similaire['nom']) ?>"
                        class="tpl-style-99"
                    >

                    <h3 class="tpl-style-118">
                        <?= e($similaire['nom']) ?>
                    </h3>

                    <strong>
                        $<?= number_format(
                            (float) $similaire['prix'],
                            2,
                            '.',
                            ''
                        ) ?>
                    </strong>

                </a>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const prix = <?= json_encode($prix) ?>;

    let quantite = 1;

    const affichageQuantite = document.getElementById('quantite');
    const affichageTotal = document.getElementById('total');

    function actualiserTotal() {
        affichageQuantite.textContent = quantite;

        affichageTotal.textContent =
            '$' + (prix * quantite).toFixed(2);
    }

    document.getElementById('plus').addEventListener('click', function () {
        quantite++;
        actualiserTotal();
    });

    document.getElementById('moins').addEventListener('click', function () {
        if (quantite > 1) {
            quantite--;
            actualiserTotal();
        }
    });
});
</script>