<footer class="tpl-style-65" id="contact">

    <div class="tpl-style-66">

        <div class="tpl-style-29">

            <span class="tpl-style-67">Hexashop</span>

            <p class="tpl-style-68">
                16501 Collins Ave, Sunny Isles Beach,
                FL 33160, United States
            </p>

            <p class="tpl-style-69">
                hexashop@company.com<br>
                010-020-0340
            </p>

        </div>

        <div class="tpl-style-70">

            <b class="tpl-style-71">Boutique</b>

            <?php foreach ($categories as $categorie): ?>

                <a class="tpl-style-72"
                   href="/categorie/<?= e($categorie['id']) ?>">

                    <?= e($categorie['nom']) ?>

                </a>

            <?php endforeach; ?>

        </div>

        <div class="tpl-style-70">

            <b class="tpl-style-71">Liens utiles</b>

            <a class="tpl-style-72" href="/">Accueil</a>
            <a class="tpl-style-72" href="/#contact">À propos</a>
            <a class="tpl-style-72" href="/#contact">Aide</a>
            <a class="tpl-style-72" href="/#contact">Contact</a>

        </div>

        <div class="tpl-style-70">

            <b class="tpl-style-71">Horaires</b>

            <span>
                Tous les jours<br>
                07:30 - 21:30
            </span>

            <span>North Miami Beach</span>

        </div>

    </div>

    <div class="tpl-style-73">
        Copyright © 2022 HexaShop Co., Ltd.
        Tous droits réservés. Design d'origine : TemplateMo.
    </div>

</footer>