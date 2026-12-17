<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/models/categorie.php';
require_once __DIR__ . '/../app/models/produit.php';

Flight::set(
    'flight.views.path',
    __DIR__ . '/../app/views'
);

Flight::register(
    'db',
    PDO::class,
    ['sqlite:' . __DIR__ . '/../data/shop.db'],
    function (PDO $pdo): void {
        $pdo->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        $pdo->setAttribute(
            PDO::ATTR_DEFAULT_FETCH_MODE,
            PDO::FETCH_ASSOC
        );
    }
);

function e(string|int|null $valeur): string
{
    return htmlspecialchars(
        (string) $valeur,
        ENT_QUOTES,
        'UTF-8'
    );
}

function page(string $vue, array $donnees = []): void
{
    $categories = liste_categories(Flight::db());

    $donnees['categories'] = $categories;

    Flight::render(
        'partials/header',
        ['categories' => $categories],
        'header'
    );

    Flight::render(
        $vue,
        $donnees,
        'contenu'
    );

    Flight::render(
        'partials/footer',
        ['categories' => $categories],
        'footer'
    );

    Flight::render('layout', [
        'titre' => $donnees['titre'] ?? 'Accueil'
    ]);
}

Flight::route('/', function (): void {
    page('home', ['titre' => 'Accueil']);
});

// Page de tous les produits
Flight::route('/produits', function (): void {
    page('produits', [
        'titre' => 'Tous nos produits',
        'produits' => tous_les_produits(Flight::db()),
        'active' => null
    ]);
});

// Page des produits d'une catégorie
Flight::route('/categorie/@id:[0-9]+', function ($id): void {
    $idCategorie = (int) $id;

    page('produits', [
        'titre' => 'Produits par catégorie',
        'produits' => produits_par_categorie(
            Flight::db(),
            $idCategorie
        ),
        'active' => $idCategorie
    ]);
});

// Fiche détaillée d'un produit
Flight::route('/produit/@id:[0-9]+', function ($id): void {
    $pdo = Flight::db();
    $idProduit = (int) $id;

    $produit = produit_par_id($pdo, $idProduit);

    if ($produit === null) {
        Flight::halt(404, 'Produit introuvable.');
    }

    $similaires = produits_similaires(
        $pdo,
        (int) $produit['categorie_id'],
        $idProduit,
        4
    );

    page('produit', [
        'titre' => $produit['nom'],
        'produit' => $produit,
        'similaires' => $similaires
    ]);
});
Flight::start();