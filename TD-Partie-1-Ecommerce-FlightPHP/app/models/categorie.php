<?php
declare(strict_types=1);

function liste_categories(PDO $pdo): array
{
    $requete = $pdo->prepare(
        'SELECT id, nom, description, image
         FROM categorie
         ORDER BY id ASC'
    );

    $requete->execute();

    return $requete->fetchAll();
}