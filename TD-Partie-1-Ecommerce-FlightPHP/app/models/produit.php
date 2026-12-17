<?php
declare(strict_types=1);

function tous_les_produits(PDO $pdo): array
{
    $requete = $pdo->prepare(
        'SELECT produit.*, categorie.nom AS categorie_nom
         FROM produit
         INNER JOIN categorie
         ON produit.categorie_id = categorie.id
         ORDER BY produit.id ASC'
    );

    $requete->execute();

    return $requete->fetchAll();
}

function produits_par_categorie(PDO $pdo, int $idCategorie): array
{
    $requete = $pdo->prepare(
        'SELECT produit.*, categorie.nom AS categorie_nom
         FROM produit
         INNER JOIN categorie
         ON produit.categorie_id = categorie.id
         WHERE produit.categorie_id = :id
         ORDER BY produit.id ASC'
    );

    $requete->execute([
        'id' => $idCategorie
    ]);

    return $requete->fetchAll();
}

function derniers_produits(
    PDO $pdo,
    int $idCategorie,
    int $limite = 3
): array {
    $requete = $pdo->prepare(
        'SELECT *
         FROM produit
         WHERE categorie_id = :id
         ORDER BY id DESC
         LIMIT :limite'
    );

    $requete->bindValue(':id', $idCategorie, PDO::PARAM_INT);
    $requete->bindValue(':limite', $limite, PDO::PARAM_INT);

    $requete->execute();

    return $requete->fetchAll();
}

// Récupérer un produit par son identifiant
function produit_par_id(PDO $pdo, int $id): ?array
{
    $requete = $pdo->prepare(
        'SELECT produit.*, categorie.nom AS categorie_nom
         FROM produit
         INNER JOIN categorie
         ON produit.categorie_id = categorie.id
         WHERE produit.id = :id'
    );

    $requete->execute(['id' => $id]);

    $produit = $requete->fetch();

    return $produit ?: null;
}

// Récupérer les produits de la même catégorie
function produits_similaires(
    PDO $pdo,
    int $idCategorie,
    int $idProduit,
    int $limite = 4
): array {
    $requete = $pdo->prepare(
        'SELECT *
         FROM produit
         WHERE categorie_id = :categorie
         AND id != :produit
         ORDER BY id DESC
         LIMIT :limite'
    );

    $requete->bindValue(':categorie', $idCategorie, PDO::PARAM_INT);
    $requete->bindValue(':produit', $idProduit, PDO::PARAM_INT);
    $requete->bindValue(':limite', $limite, PDO::PARAM_INT);

    $requete->execute();

    return $requete->fetchAll();
}