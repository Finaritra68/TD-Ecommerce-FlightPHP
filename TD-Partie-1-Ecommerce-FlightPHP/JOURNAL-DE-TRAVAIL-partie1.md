# Journal de travail : TD E-commerce FlightPHP, partie 1 (site public)

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL-partie1.md`. La partie 2 aura son propre journal.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées *Exemple*) avant le rendu.

---

## 1. Identification

| Champ | Valeur |
|---|---|
| Promotion / groupe |DSP6 |
| Date du TD | 17/12/2026|
| Dépôt Git (URL) |https://github.com/Finaritra68/TD-Ecommerce-FlightPHP.git |
| Branche rendue | `main` |
| Dernier commit rendu (hash) | |
| Lien vers le dépôt public ou accès donné à l'enseignant | |

### Membres du groupe

| N° | Nom | Prénom | Numéro d'étudiant | E-mail | Identifiant Git (pseudo et e-mail des commits) |
|---|---|---|---|---|---|
| 1 |Razafindrazaka |Tiana Finaritra | 5070| fifigege427@gmail.com| Finaritra68|
| 2 | | | | | |

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape de la partie 1. Les informations personnelles et les commits réels restent .

| Étape | Tâche | Responsable principal | Aide apportée par | Statut | Commits (hash courts) |
|---|---|---|---|---|---|
| 0 | Installation FlightPHP, layout, header, footer, extraction du CSS (`style.css`), chemins `/assets/images` | 1 | ChatGPT | fait |  |
| 1 | Table `categorie`, menu, bande, vignettes et footer issus de la base |  |  | à faire |  |
| 2 | Table `produit`, page `/produits` et filtre par catégorie, nouveautés de l'accueil |  |  | à faire |  |
| 3 | Fiche produit dynamique (prix, quantité et total), produits similaires |  |  | à faire |  |

---

## 3. Journal chronologique

| Date | Début | Fin | Auteur | Étape | Travail réalisé | Fichiers touchés | Commit(s) | Résultat (OK, partiel, bloqué) |
|---|---|---|---|---|---|---|---|---|
| 17/12/2026 |  8:40|9:10  | Razafindrazaka Tiana Finaritra  | 0 | Création de la structure FlightPHP, séparation du layout/header/footer, extraction des styles du template et préparation de la page d'accueil. Vérification navigateur à effectuer. | `composer.json`, `public/index.php`, `public/.htaccess`, `public/assets/css/style.css`, `public/assets/images/`, `app/views/layout.php`, `app/views/partials/header.php`, `app/views/partials/footer.php`, `app/views/home.php`, `data/shop.db`, `README.md` |1  | OK|

---

## 4. Journal des prompts (usage d'une IA)

### Prompt n° 1

- **Date et heure :** 
- **Auteur :** 
- **Outil et modèle :** ChatGPT
- **Étape concernée :** 0 
- **Objectif visé :** Demander un accompagnement étape par étape pour le TD E-commerce FlightPHP, avec code, explications, tests, commits et journal.

**Prompt envoyé :**

```textContexte : TD « E-commerce FlightPHP, partie 1 » (fichiers joints : sujet PDF, template/version-A, JOURNAL-DE-TRAVAIL-partie1.md). PHP, FlightPHP 3, SQLite via PDO.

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

> Le projet est organisé autour de FlightPHP avec un point d'entrée unique, un layout commun et des vues séparées. Les styles du template sont externalisés et les chemins des ressources deviennent absolus.

**Utilisation de la réponse :** `utilisée après modification`

- **Modifications faites par l'étudiant et raison :** 
- **Vérification :**  (démarrage du serveur et comparaison visuelle avec `template/version-A/index.html` dans le navigateur).
- **Fichier(s) et commit concernés :** fichiers de l'étape 0 listés en section 3 ; commit : .
- **Explication personnelle :** 

### Récapitulatif des prompts

| N° | Auteur | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit |
|---|---|---|---|---|
| 1 | Finaritra | 0 | modifiée |  |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
|---|---|---|---|---|---|---|
|  |  | 0 |  |  |  |  |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
git shortlog -sne --all
```

| Membre | Nombre de commits | Part estimée du travail (%) | Parties réalisées |
|---|---|---|---|
| | | | |
| | | | |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question | Réponse de l'étudiant 1 | Réponse de l'étudiant 2 |
|---|---|---|
| Pourquoi les chemins `assets/images/...` du template ont-ils été remplacés par `/assets/images/...` ? | | |
| Pourquoi les styles écrits en ligne dans les pages du template ont-ils été regroupés dans `style.css` avec des variables CSS ? | | |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | | |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ? | | |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues |
|---|---|---|
| 0 | partiel | Installer les dépendances avec Composer, lancer FlightPHP et comparer la page d'accueil au template dans le navigateur. Vérifier également les derniers détails de fidélité CSS. |
| 1 | non |  |
| 2 | non |  |
| 3 | non |  |

---

## 8. Liste de contrôle avant rendu

- [ ] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [ ] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [ ] Tous les membres ont des commits à leur nom
- [ ] Les messages de commit suivent le format `[etape-N] description courte`
- [ ] Le fichier `sql/schema.sql` crée la base et insère des données de test (catégories et produits)
- [ ] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [ ] Les pages d'accueil, de liste et de fiche sont fidèles à `index.html`, `products.html` et `single-product.html` (couleurs, polices, images)
- [ ] Les chemins des images et des feuilles CSS commencent par `/` et les styles sont dans `public/assets/css/`
- [ ] Les sections 2, 3, 4 et 6 sont remplies
- [ ] Chaque prompt IA figure dans la section 4, avec son auteur
- [ ] Les lignes d'exemple ont été supprimées
