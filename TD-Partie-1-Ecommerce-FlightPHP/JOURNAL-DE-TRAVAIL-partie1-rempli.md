# Journal de travail : TD E-commerce FlightPHP, partie 1 (site public)

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe | DSP6 |
| Date du TD | 17/12/2026 |
| Dépôt Git (URL) | https://github.com/Finaritra68/TD-Ecommerce-FlightPHP.git |
| Branche rendue | `main` |
| Dernier commit rendu (hash) |  |
| Lien vers le dépôt public ou accès donné à l'enseignant |  |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git |
|---|---|---|---|---|---|
| 1 | Razafindrazaka | Tiana Finaritra | 5070 | fifigege427@gmail.com | Finaritra68 |
| 2 |  |  |  |  |  |

## 2. Répartition des tâches

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, extraction du CSS (`style.css`), chemins `/assets/images` | Razafindrazaka Tiana Finaritra | ChatGPT | fait |  |
| 1 | Table `categorie`, menu, bande, vignettes et footer issus de la base | Razafindrazaka Tiana Finaritra | ChatGPT | fait |  |
| 2 | Table `produit`, page `/produits` et filtre par catégorie, nouveautés de l'accueil | Razafindrazaka Tiana Finaritra | ChatGPT | fait et testé |  |
| 3 | Fiche produit dynamique (prix, quantité et total), produits similaires | Razafindrazaka Tiana Finaritra | ChatGPT | fait et testé |  |

## 3. Journal chronologique

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat |
|---|---|---|---|---|---|---|---|---|
| 17/12/2026 | 8:40 | 9:10 | Razafindrazaka Tiana Finaritra | 0 | Création de la structure FlightPHP, séparation du layout/header/footer, extraction des styles du template et préparation de la page d'accueil. | `composer.json`, `public/index.php`, `public/.htaccess`, `public/assets/css/style.css`, `public/assets/images/`, `app/views/layout.php`, `app/views/partials/header.php`, `app/views/partials/footer.php`, `app/views/home.php`, `README.md` | 1 | OK |
| 17/12/2026 |  |  | Razafindrazaka Tiana Finaritra | 1 | Création de la table des catégories SQLite et affichage dynamique des catégories dans le menu, la bande, les vignettes et le footer. Initialisation de la base de données et vérification de son contenu. | `sql/schema.sql`, `data/shop.db`, `app/models/categorie.php`, `public/index.php`, `app/views/partials/header.php`, `app/views/partials/footer.php`, `app/views/home.php` |  | OK |
| 17/12/2026 |  |  | Razafindrazaka Tiana Finaritra | 2 | Création de la table `produit`, affichage de la liste des produits sur `/produits`, ajout du filtre par catégorie et affichage des nouveautés sur la page d'accueil. J'ai testé la page et le filtre dans le navigateur. | `sql/etape2.sql`, `data/shop.db`, `app/models/produit.php`, `public/index.php`, `app/views/produits.php`, `app/views/home.php`, `public/assets/css/style.css` |  | OK |
| 17/12/2026 |  |  | Razafindrazaka Tiana Finaritra | 3 | Création de la fiche produit dynamique avec affichage du prix, choix de la quantité, calcul du total et affichage des produits similaires. J'ai corrigé une erreur 500 causée par l'absence du fichier de vue `app/views/produit.php`, puis vérifié la page dans le navigateur. | `app/models/produit.php`, `public/index.php`, `app/views/produit.php`, `public/assets/css/style.css` |  | OK |

## 4. Journal des prompts (usage d'une IA)

### Prompt n° 1

- **Date et heure :** 17/12/2026
- **Auteur :** Finaritra
- **Outil et modèle :** ChatGPT
- **Étape concernée :** 0
- **Objectif visé :** Demander un accompagnement étape par étape pour le TD E-commerce FlightPHP, avec code, explications, tests, commits et journal.

**Prompt envoyé :**

```text
Contexte : TD « E-commerce FlightPHP, partie 1 » (fichiers joints : sujet PDF, template/version-A, JOURNAL-DE-TRAVAIL-partie1.md). PHP, FlightPHP 3, SQLite via PDO.

Tâche : ÉTAPE 0 uniquement. Mise en place technique :
- arborescence du sujet, composer.json ;
- public/index.php (autoload, chemin des vues, PDO SQLite, route /) ;
- fonction page($vue, $donnees) ;
- layout.php, partials/header.php, partials/footer.php ;
- home.php avec le contenu de index.html encore en dur ;
- public/assets/css/style.css (variables CSS, règles de base, classes principales) ;
- copie des images, chemins en /assets/images/...

Rendu attendu :
1. liste des fichiers créés ;
2. code complet de chaque fichier ;
3. 2 phrases d'explication par fichier, simples, pour que je puisse les expliquer moi-même ;
4. tests à faire dans le navigateur, comparés à index.html ;
5. message(s) de commit au format [etape-0] description courte ;
6. JOURNAL-DE-TRAVAIL-partie1.md mis à jour (sections 2, 3, 4, 5, 7) ;
7. zip etape-0-ecommerce.zip.

Règles pour le journal : n'invente jamais un hash de commit, une heure, un nom ou un résultat de test, écris « À COMPLÉTER ». Consigne mon prompt tel quel dans la section 4. Supprime les lignes d'exemple.
Si une information manque ou si le sujet est ambigu, pose-moi une seule question avant de coder.
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

Le projet est organisé autour de FlightPHP avec un point d'entrée unique, un layout commun et des vues séparées. Les styles du template sont externalisés et les chemins des ressources deviennent absolus.

**Utilisation de la réponse :** utilisée après modification.

- **Modifications faites par l'étudiant et raison :** J'ai suivi la structure proposée et adapté les fichiers au projet et au template du TD.
- **Vérification :** J'ai lancé le serveur PHP et vérifié le démarrage du site.
- **Fichier(s) et commit concernés :** fichiers de l'étape 0 listés en section 3 ; commit indiqué dans mon suivi : `1`.
- **Explication personnelle :** FlightPHP reçoit les requêtes dans `public/index.php`. Le layout et les partials permettent de réutiliser l'en-tête et le pied de page sur les différentes vues.

### Prompt n° 2

- **Date et heure :** 17/12/2026
- **Auteur :** Finaritra
- **Outil et modèle :** ChatGPT
- **Étape concernée :** 1
- **Objectif visé :** Diagnostiquer et corriger le problème HTTP 500 lié à la base SQLite.

**Prompt envoyé :**

```text
Demande d'aide pour résoudre une erreur HTTP 500 lors du lancement du serveur PHP et de l'accès à la page d'accueil.
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

Vérification des extensions SQLite, initialisation de la base de données avec `sql/schema.sql`, puis vérification de la présence des catégories dans la table `categorie`.

**Utilisation de la réponse :** utilisée.

- **Modifications faites par l'étudiant et raison :** J'ai initialisé la base SQLite à partir du schéma SQL pour créer les tables et insérer les catégories nécessaires au site.
- **Vérification :** Après initialisation de la base et redémarrage du serveur, la page d'accueil est devenue accessible.
- **Fichier(s) et commit concernés :** `data/shop.db`, `sql/schema.sql`.
- **Explication personnelle :** SQLite stocke les données du site dans un fichier. Le schéma SQL crée les tables nécessaires et permet ensuite au site de lire les catégories.

### Prompt n° 3

- **Date et heure :** 17/12/2026
- **Auteur :** Finaritra
- **Outil et modèle :** ChatGPT
- **Étape concernée :** 2
- **Objectif visé :** Confirmer que la liste des produits et le filtre fonctionnent avant de passer à la fiche produit.

**Prompt envoyé :**

```text
Contexte : TD « E-commerce FlightPHP, partie 1 ». Je pars du zip etape-1-ecommerce.zip joint (avec son journal). Requêtes préparées pour tous les paramètres, htmlspecialchars pour tout texte affiché, prix avec number_format($prix, 2, '.', '').

Tâche : ÉTAPE 2 uniquement. Produits :
- schema.sql : table produit (id, nom, prix, description, photo, categorie_id) et les 9 produits du sujet ;
- app/models/produit.php : tous_les_produits(), produits_par_categorie($id), derniers_produits($idCategorie, $limite) ;
- routes /produits et /categorie/@id:[0-9]+ qui utilisent la même vue ;
- vue produits.php : fil d'Ariane, titre (nom de la catégorie), onglets générés depuis les catégories (onglet actif en couleur accent), grille de cartes, message « Aucun produit pour le moment » si la catégorie est vide ;
- décalage CSS :nth-child(3n+2) et classe de variante pour le nom (24 px en liste, 20 px à l'accueil) ;
- section « Les nouveautés » de home.php : un bloc par catégorie, 3 produits, lien « Tout voir ».

Rendu attendu : liste des fichiers modifiés, code complet, 2 phrases d'explication par fichier, tests navigateur comparés à products.html et index.html, commit(s) [etape-2], journal mis à jour (sections 2, 3, 4, 5, 7), zip etape-2-ecommerce.zip.

Règles pour le journal : n'invente jamais un hash de commit, une heure, un nom ou un résultat de test, écris « À COMPLÉTER ». Consigne mon prompt tel quel (nouveau bloc n° 3).
Si une information manque ou si le sujet est ambigu, pose-moi une seule question avant de coder.
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

L'étape 2 a été considérée comme validée après ma confirmation que la page des produits et le filtre fonctionnaient.

**Utilisation de la réponse :** utilisée ; étape 2 validée.

- **Modifications faites par l'étudiant et raison :** J'ai testé la page `/produits` et le filtre par catégorie.
- **Vérification :** Le fonctionnement a été confirmé dans le navigateur.
- **Fichier(s) et commit concernés :** fichiers de l'étape 2 listés dans la section 3.
- **Explication personnelle :** La liste des produits est récupérée depuis SQLite. Le filtre permet d'afficher les produits appartenant à une catégorie choisie.

### Prompt n° 4

- **Date et heure :** 17/12/2026
- **Auteur :** Finaritra
- **Outil et modèle :** ChatGPT
- **Étape concernée :** 3
- **Objectif visé :** Confirmer que la fiche produit dynamique fonctionne.

**Prompt envoyé :**

```text
Contexte : TD « E-commerce FlightPHP, partie 1 ». Je pars du zip etape-2-ecommerce.zip joint (avec son journal). Requêtes préparées, htmlspecialchars, chemins en /assets/....

Tâche : ÉTAPE 3 uniquement. Fiche produit :
- fiche_produit($id) : produit avec le nom de sa catégorie, ou null ;
- produits_similaires($id, $categorieId, $limite) : même catégorie d'abord (ORDER BY (categorie_id = ?) DESC, id DESC) ;
- route /produit/@id:[0-9]+ avec Flight::notFound() si le produit n'existe pas ;
- vue fiche.php reprenant single-product.html : titre et fil d'Ariane, photo, catégorie avec lien, nom, prix, description, quantité (boutons − et +) avec total, « Vous aimerez aussi » avec 3 produits ;
- prix du script de quantité fourni par PHP : var q = 1, price = <?= (float) $produit['prix'] ?>;
- cartes de la liste et de l'accueil cliquables vers /produit/@id.

Rendu attendu : liste des fichiers modifiés, code complet, 2 phrases d'explication par fichier, tests navigateur comparés à single-product.html (y compris un id inexistant), commit(s) [etape-3], journal mis à jour (sections 2, 3, 4, 5, 7), zip etape-3-ecommerce.zip. Prépare aussi les sections 6 et 8 du journal en laissant mes réponses personnelles et le résultat de git shortlog à « À COMPLÉTER ».

Règles pour le journal : n'invente jamais un hash de commit, une heure, un nom ou un résultat de test, écris « À COMPLÉTER ». Consigne mon prompt tel quel (nouveau bloc n° 4).
Si une information manque ou si le sujet est ambigu, pose-moi une seule question avant de coder.
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

L'étape 3 a été considérée comme validée après ma confirmation que la fiche produit s'affichait et fonctionnait correctement.

**Utilisation de la réponse :** utilisée ; étape 3 validée.

- **Modifications faites par l'étudiant et raison :** J'ai créé la vue de la fiche produit après avoir identifié son absence, puis j'ai testé la page.
- **Vérification :** La fiche produit s'est affichée correctement dans le navigateur.
- **Fichier(s) et commit concernés :** `app/models/produit.php`, `public/index.php`, `app/views/produit.php`, `public/assets/css/style.css`.
- **Explication personnelle :** La fiche récupère les informations d'un produit à partir de son identifiant. La quantité choisie permet de calculer le montant total et la page présente aussi des produits similaires.

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | Finaritra | 0 | modifiée | 1 |
| 2 | Finaritra | 1 | utilisée | 2 |
| 3 | Finaritra | 2 | utilisée | 3 |
| 4 | Finaritra | 3 | utilisée | 4 |

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée |
|---|---|---|---|---|---|---|
| 17/12/2026 | Razafindrazaka Tiana Finaritra | 1 | Erreur HTTP 500 lors de l'accès à la page d'accueil. | La base SQLite ne contenait pas encore la table `categorie`. | Initialisation de la base avec `sqlite3 data/shop.db < sql/schema.sql`, puis vérification des catégories et redémarrage du serveur PHP. | ChatGPT et terminal Linux |
| 17/12/2026 | Razafindrazaka Tiana Finaritra | 3 | Erreur 500 sur `/produit/1` ; message `Could not open input file: app/views/produit.php`. | Le fichier de vue `app/views/produit.php` était absent. | Création de `app/views/produit.php`, vérification de la syntaxe PHP avec `php -l`, puis test de la page dans le navigateur. | ChatGPT et terminal Linux |

## 6. Contribution et compréhension

### Contribution de chaque membre

Résultat de la commande :

```bash
git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---:|---:|---|
| Tiana Finaritra | 4 | 100% | Étapes 0, 1, 2 et 3 |

### Questions de compréhension

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/images/...` du template ont-ils été remplacés par `/assets/images/...` ? | Le `/` au début indique un chemin depuis la racine du site. Cela permet de retrouver les images même lorsqu'on change de page ou de route. |  |
| Pourquoi les styles écrits en ligne dans les pages du template ont-ils été regroupés dans `style.css` avec des variables CSS ? | Cela centralise les styles, évite les répétitions et facilite les modifications de l'apparence du site. Les variables CSS permettent de réutiliser les mêmes couleurs et valeurs. |  |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | Une requête préparée protège contre les injections SQL et permet de transmettre les valeurs séparément de la requête. |  |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | La connexion à SQLite et l'affichage dynamique des données ont demandé le plus d'attention, car il fallait vérifier les tables, les requêtes et les données affichées. |  |

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | oui |  |
| 1 | oui |  |
| 2 | oui |  |
| 3 | oui |  |

## 8. Liste de contrôle avant rendu

- [ ] Le dépôt est accessible à l'enseignant (public ou accès accordé).
- [ ] Le lien du dépôt et le hash du dernier commit sont renseignés.
- [ ] Tous les membres ont des commits à leur nom.
- [ ] Les messages de commit suivent le format `[etape-N] description courte`.
- [ ] Le fichier `sql/schema.sql` crée la base et insère des données de test (catégories et produits).
- [ ] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`.
- [ ] Les pages d'accueil, de liste et de fiche sont fidèles aux templates.
- [ ] Les chemins des images et des feuilles CSS commencent par `/` et les styles sont dans `public/assets/css/`.
- [ ] Les sections 2, 3, 4 et 6 sont remplies.
- [ ] Chaque prompt IA figure dans la section 4, avec son auteur.
- [ ] Les lignes d'exemple ont été supprimées.
