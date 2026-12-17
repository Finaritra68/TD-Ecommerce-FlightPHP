<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', PDO::class, ['sqlite:' . __DIR__ . '/../data/shop.db'], function (PDO $pdo): void {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

/** Affiche une vue dans le layout commun. */
function page(string $vue, array $donnees = []): void
{
    Flight::render('partials/header', [], 'header');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('partials/footer', [], 'footer');
    Flight::render('layout', ['titre' => $donnees['titre'] ?? 'Accueil']);
}

Flight::route('/', function (): void {
    page('home', ['titre' => 'Accueil']);
});

Flight::start();
