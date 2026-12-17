<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/models/categorie.php';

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

Flight::start();