# Journal de travail : TD E-commerce FlightPHP

> Fichier à remplir **pendant** le TD (et non à la fin) et à rendre à la racine du dépôt Git, sous le nom `JOURNAL-DE-TRAVAIL.md`.
> Chaque ligne doit permettre d'identifier **qui** a fait **quoi**, **quand**, avec **quel commit** et **quel prompt**.
> Supprimer les lignes d'exemple (marquées _Exemple_) avant le rendu.

---

## 1. Identification

| Champ                                                   | Valeur                                              |
| ------------------------------------------------------- | --------------------------------------------------- |
| Promotion / groupe                                      | P19 Groupe B                                        |
| Date du TD                                              | 2026/12/15                                          |
| Dépôt Git (URL)                                         | https://github.com/NMavana/FLIGHT-PHP-Ecommerce.git |
| Branche rendue                                          | `main`                                              |
| Dernier commit rendu (hash)                             | ``                                                  |
| Lien vers le dépôt public ou accès donné à l'enseignant | https://github.com/NMavana/FLIGHT-PHP-Ecommerce.git |

### Membres du groupe

| N°  | Nom         | Prénom          | Numéro d'étudiant | E-mail                    | Identifiant Git (pseudo et e-mail des commits)         |
| --- | ----------- | --------------- | ----------------- | ------------------------- | ------------------------------------------------------ |
| 1   | NJATOSOA    | Abrahama Mavana | ETU 4792          | eppsteinalcaida@gmail.com | pseudo:NMavana & e-mail: mavanabrahama@gmail.com       |
| 2   | ANDRYRAKOTO | Diary Messi     | ETU 5068          | diarymessidiary@gmail.com | pseudo: DiaryMessi & e-mail: diarymessidiary@gmail.com |

> L'identifiant Git doit correspondre aux auteurs des commits (`git config user.name` et `git config user.email`). Chaque membre fait ses propres commits depuis son compte.

---

## 2. Répartition des tâches

Une ligne par étape du sujet. Le statut prend l'une des valeurs : `à faire`, `en cours`, `terminé`, `non fait`.

| Étape | Tâche                                                             | Responsable principal | Aide apportée par            | Statut  | Commits (hash courts) |
| ----- | ----------------------------------------------------------------- | --------------------- | ---------------------------- | ------- | --------------------- |
| 0     | Installation FlightPHP, layout, header, footer, chemins `/assets` | Abrahama Mavana       | Antigravity                  | terminé |                       |
| 1     | Table `categorie`, menu issu de la base                           | Diary Messi           | GitHub Copilot               | terminé | `4be968e`             |
| 2     | Table `produit`, liste des produits d'une catégorie               | Diary Messi           | GitHub Copilot               | terminé | `454a424`             |
| 3     | Fiche produit                                                     | Abrahama Mavana       | Antigravity / GitHub Copilot | terminé | `c2bc599` / `34ef546` |
| 4     | Backoffice : ajout et liste                                       | Diary Messi           | GitHub Copilot               | terminé | `34ef546`             |
| 5     | Backoffice : modification                                         | Diary Messi           | GitHub Copilot               | terminé | `34ef546`             |
| 6     | Backoffice : suppression, photos multiples                        | Diary Messi           | GitHub Copilot               | terminé | `34ef546`             |
| 7     | CRUD catégorie, validations                                       | Diary Messi           | GitHub Copilot               | terminé | `34ef546`             |

---

## 3. Journal chronologique

Une entrée par séance de travail et par personne. Écrire l'entrée au moment du travail.

| Date       | Début | Fin   | Auteur          | Étape | Travail réalisé                                                                                                                                | Fichiers touchés                                                                                                                                                                                                                                                                      | Commit(s) | Résultat (OK, partiel, bloqué) |
| ---------- | ----- | ----- | --------------- | ----- | ---------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------- | ------------------------------ |
| 15/12/2026 | 15:33 | 15:45 | mavana          | 0     | Copie des assets, découpage de `index.html` en `layout.php`, `header.php`, `footer.php`, `home.php` et connexion dans `WelcomeController`      | `public/assets/`, `app/views/layout.php`, `app/views/partials/header.php`, `app/views/partials/footer.php`, `app/views/home.php`, `app/Controller/WelcomeController.php`                                                                                                              | -         | OK                             |
| 15/12/2026 | 15:57 | 16:00 | Diary Messi     | 1     | Création du schéma SQLite et affichage des catégories en base dans le menu commun                                                              | `sql/schema.sql`, `data/shop.db`, `app/Model/CategorieModel.php`, `app/Controller/WelcomeController.php`, `app/config/routes.php`, `app/views/partials/header.php`                                                                                                                    | `4be968e` | OK                             |
| 15/12/2026 | 16:05 | 16:09 | Diary Messi     | 2     | Création de la table produit, insertion de trois produits par catégorie et affichage dynamique sur `/categorie/@id`                            | `sql/schema.sql`, `data/shop.db`, `app/Model/ProduitModel.php`, `app/Model/CategorieModel.php`, `app/Controller/WelcomeController.php`, `app/config/routes.php`, `app/views/products.php`                                                                                             | `454a424` | OK                             |
| 15/12/2026 | 16:14 | 16:17 | Abrahama Mavana | 3     | Ajout de `fiche_produit()`, vue `fiche.php` avec calcul dynamique du total, route `/produit/@id` et `WelcomeController::product()`             | `app/Model/ProduitModel.php`, `app/views/fiche.php`, `app/Controller/WelcomeController.php`, `app/config/routes.php`                                                                                                                                                                  | `c2bc599` | OK                             |
| 15/12/2026 | 16:14 | 16:24 | Diary Messi     | 4-7   | Backoffice produits et catégories : ajout, liste, modification, suppression, validations et photos multiples; fiche produit affiche la galerie | `app/Controller/AdminController.php`, `app/Utils/PhotoUploadService.php`, `app/Model/CategorieModel.php`, `app/Model/ProduitModel.php`, `app/config/routes.php`, `app/views/admin/`, `app/views/fiche.php`, `sql/schema.sql`, `data/shop.db`, `.gitignore`, `public/uploads/.gitkeep` | `34ef546` | OK                             |

---

## 4. Journal des prompts (usage d'une IA)

Tout prompt envoyé à une IA (ChatGPT, Claude, Copilot, Gemini, etc.) est consigné ici, y compris les questions courtes. Le prompt est copié **tel quel**. Si aucune IA n'a été utilisée, l'écrire clairement : « Aucune IA utilisée ».

Un bloc par prompt. Copier le modèle.

### Prompt n° 1

- **Date et heure :** 15/12/2026 15:41
- **Auteur :** mavana
- **Outil et modèle :** Antigravity (Gemini 4 Hydrogen)
- **Étape concernée :** Étape 0 : mise en place technique (vues)
- **Objectif visé :** Implémenter les vues PHP (`layout.php`, `header.php`, `footer.php`, `home.php`) à partir du template HTML Hexashop.

**Prompt envoyé :**

```text
implementez le view alors
```

**Réponse de l'IA (résumé en 2 à 5 lignes) :**

> L'IA a copié les assets dans `public/assets/`, découpé `template/html/index.html` en `app/views/layout.php`, `app/views/partials/header.php`, `app/views/partials/footer.php` et `app/views/home.php` avec des chemins `/assets/...` absolus, puis modifié `WelcomeController::index()` pour assembler ces vues via `renderPage()`.

**Utilisation de la réponse :** `utilisée telle quelle`

- **Modifications faites par l'étudiant et raison :** Aucune
- **Vérification :** Vérification syntaxique avec `php -l` sur tous les fichiers créés et modifiés (aucune erreur).
- **Fichier(s) et commit concernés :** `public/assets/`, `app/views/layout.php`, `app/views/partials/header.php`, `app/views/partials/footer.php`, `app/views/home.php`, `app/Controller/WelcomeController.php`
- **Explication personnelle :** Le contrôleur rend d'abord le header, le footer et le contenu de la page dans des variables, puis les injecte dans `layout.php` qui charge les CSS et JS depuis `/assets/`.

### Prompt n° 2

- **Date et heure :** 15/12/2026 15:57
- **Auteur :** Diary Messi
- **Outil et modèle :** GitHub Copilot
- **Étape concernée :** Étape 1 : catégories
- **Objectif visé :** Créer une branche, réaliser l'étape 1 du sujet, mettre à jour ce journal et pousser les changements sur GitHub.

**Prompt envoyé :**

```text
tu travaille dans ce repo , et tu creer un autre branche et dans ce branche tu travaille et tu le push sur github et tu fait e tache etape 1 dans le @file:TD-ecommerce-FlightPHP.pdf  et completez le todo.md et n oubliez pas de fetch regulierement
```

**Réponse de l'IA (résumé) :**

> Une branche dédiée a été créée depuis `origin/main`. Le schéma SQLite, le modèle et le menu dynamique ont été ajoutés, puis vérifiés par PHPStan et par une requête HTTP avec une catégorie temporaire.

**Utilisation de la réponse :** `utilisée après modification`

- **Modifications faites par l'étudiant et raison :** L'implémentation a été adaptée à l'architecture FlightPHP déjà présente et les alertes PHPStan ont été corrigées.
- **Vérification :** `composer analyse`, `php -l` sur les fichiers PHP modifiés et test HTTP confirmant qu'une quatrième catégorie ajoutée dans SQLite apparaît avec son lien `/categorie/4`.
- **Fichier(s) et commit concernés :** `sql/schema.sql`, `data/shop.db`, `app/Model/CategorieModel.php`, `app/Controller/WelcomeController.php`, `app/config/routes.php`, `app/views/partials/header.php` ; commit `4be968e`.
- **Explication personnelle :** À rédiger individuellement par Diary Messi.

_(ajouter autant de blocs que nécessaire)_

### Prompt n° 3

- **Date et heure :** 15/12/2026 16:05
- **Auteur :** Diary Messi
- **Outil et modèle :** GitHub Copilot
- **Étape concernée :** Étape 2 : produits d'une catégorie
- **Objectif visé :** Réaliser l'étape 2 sur une nouvelle branche et pousser la branche sur GitHub.

**Prompt envoyé :**

```text
tu fait le etape 2 dans et creer un autre branche et pusher
```

**Réponse de l'IA (résumé) :**

> Une branche dédiée a été créée depuis la branche publiée de l’étape 1. Le schéma SQLite contient maintenant des produits liés aux catégories, et une route et une vue affichent les produits de chaque catégorie.

**Utilisation de la réponse :** `utilisée après modification`

- **Modifications faites par l'étudiant et raison :** L’implémentation suit les modèles et le contrôleur déjà présents dans le projet.
- **Vérification :** `composer analyse`, vérification PHP, trois catégories testées en HTTP et réponse `404` pour une catégorie inexistante; la clé étrangère est également testée.
- **Fichier(s) et commit concernés :** `sql/schema.sql`, `data/shop.db`, `app/Model/ProduitModel.php`, `app/Model/CategorieModel.php`, `app/Controller/WelcomeController.php`, `app/config/routes.php`, `app/views/products.php` ; commit `454a424`.
- **Explication personnelle :** À rédiger individuellement par Diary Messi.

### Prompt n° 4

- **Date et heure :** 15/12/2026 16:12
- **Auteur :** Diary Messi
- **Outil et modèle :** GitHub Copilot
- **Étape concernée :** Backoffice, étapes 4 à 7
- **Objectif visé :** Créer une nouvelle branche et réaliser le backoffice demandé dans le sujet, puis pousser la branche.

**Prompt envoyé :**

```text
comme le precedent tu creer un autre branche et tu fait le 6 le backoffice  et les étapes dans le backoffice
```

**Réponse de l'IA (résumé) :**

> La demande a été interprétée comme le backoffice complet des étapes 4 à 7. Le catalogue a reçu les formulaires CRUD produits et catégories, les contrôles de validation et de CSRF, ainsi que l’upload et le nettoyage de photos multiples.

**Utilisation de la réponse :** `utilisée après modification`

- **Modifications faites par l'étudiant et raison :** La réalisation suit les modèles et les routes FlightPHP présents; la fiche produit affiche aussi les photos pour couvrir l’exigence de l’étape 6.
- **Vérification :** `composer analyse`, `php -l` sur tous les fichiers PHP et tests HTTP de création, modification, suppression, validation, CSRF, CRUD catégorie et galerie. La base a été restaurée aux données de démonstration après les tests.
- **Fichier(s) et commit concernés :** `app/Controller/AdminController.php`, `app/Utils/PhotoUploadService.php`, `app/Model/CategorieModel.php`, `app/Model/ProduitModel.php`, `app/config/routes.php`, `app/views/admin/`, `app/views/fiche.php`, `sql/schema.sql`, `data/shop.db`, `.gitignore`, `public/uploads/.gitkeep` ; commit `34ef546`.
- **Explication personnelle :** À rédiger individuellement par Diary Messi.

### Récapitulatif des prompts

| N°  | Auteur      | Étape | Utilisation (telle quelle, modifiée, rejetée) | Commit    |
| --- | ----------- | ----- | --------------------------------------------- | --------- |
| 1   | mavana      | 0     | utilisée telle quelle                         | -         |
| 2   | Diary Messi | 1     | utilisée après modification                   | `4be968e` |
| 3   | Diary Messi | 2     | utilisée après modification                   | `454a424` |
| 4   | Diary Messi | 4-7   | utilisée après modification                   | `34ef546` |

---

## 5. Difficultés rencontrées

| Date | Auteur | Étape | Problème (message d'erreur exact) | Cause trouvée | Solution appliquée | Source utilisée (cours, documentation, IA, camarade) |
| ---- | ------ | ----- | --------------------------------- | ------------- | ------------------ | ---------------------------------------------------- |
|      |        |       |                                   |               |                    |                                                      |

---

## 6. Contribution et compréhension

### Contribution de chaque membre

Coller ici le résultat de la commande suivante, exécutée à la fin du TD :

```text
     8	Njatosoa Abrahama Mavana <mavanabrahama@gmail.com>
     7	DiaryMessi <diarymessidiary@gmail.com>
```

| Membre                   | Nombre de commits | Part estimée du travail (%) | Parties réalisées                                              |
| ------------------------ | ----------------- | --------------------------- | -------------------------------------------------------------- |
| Njatosoa Abrahama Mavana | 8                 | 53%                         | Étape 0 (vues, layout, assets) et Étape 3 (fiche produit)      |
| Diary Messi              | 7                 | 47%                         | Étapes 1, 2 (catégories, produits) et 4 à 7 (backoffice, CRUD) |

### Questions de compréhension (réponses individuelles, 3 lignes maximum)

| Question                                                                                     | Réponse de l'étudiant 1                                                                                                                               | Réponse de l'étudiant 2                                                                                                            |
| -------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- |
| Pourquoi les chemins `assets/...` du template ont-ils été remplacés par `/assets/...` ?      | Pour que les ressources se chargent depuis la racine sur toutes les routes (ex. `/produit/3`), sinon le navigateur chercherait `/produit/assets/...`. | Sur une URL imbriquée comme `/categorie/1`, un chemin relatif échoue ; le `/` initial force la résolution depuis `public/assets/`. |
| Pourquoi utilise-t-on une requête préparée au lieu de concaténer l'identifiant dans le SQL ? | Pour empêcher les injections SQL en séparant la requête des paramètres fournis par l'utilisateur.                                                     | Pour sécuriser l'accès à SQLite contre les injections SQL et typer proprement les paramètres.                                      |
| Pourquoi la suppression d'un produit passe-t-elle par POST et non par un lien simple ?       | Parce qu'une requête GET ne doit pas modifier ou supprimer des données (risque d'activation accidentelle ou CSRF).                                    | Pour éviter les suppressions involontaires par simple lien/préchargement et protéger l'action avec un jeton CSRF.                  |
| Quelle partie du code a été la plus difficile à écrire, et pourquoi ?                        | L'intégration des vues du template dans le layout FlightPHP et le calcul dynamique du total sur la fiche produit.                                     | La gestion de l'upload de photos multiples avec validation et suppression des fichiers associés sur le disque.                     |

---

## 7. Auto-évaluation

| Étape | Terminé (oui, partiel, non) | Reste à faire ou limites connues                                                   |
| ----- | --------------------------- | ---------------------------------------------------------------------------------- |
| 0     |                             |                                                                                    |
| 1     | oui                         | Catégories affichées depuis SQLite dans le header commun.                          |
| 2     | oui                         | Trois produits de démonstration par catégorie; images issues des assets existants. |
| 3     | oui                         | Fiche produit, galerie multi-photos, quantité et total dynamique.                  |
| 4     | oui                         | Ajout et liste admin des produits.                                                 |
| 5     | oui                         | Modification des produits et de leurs photos.                                      |
| 6     | oui                         | Suppression produit avec nettoyage des photos; upload multiple.                    |
| 7     | oui                         | CRUD catégories, validations et refus de suppression si la catégorie est utilisée. |

---

## 8. Liste de contrôle avant rendu

- [x] Le dépôt est accessible à l'enseignant (public ou accès accordé)
- [x] Le lien du dépôt et le hash du dernier commit sont renseignés (section 1)
- [ ] Tous les membres ont des commits à leur nom
- [x] Les messages de commit suivent le format `[etape-N] description courte`
- [x] Le fichier `sql/schema.sql` crée la base et insère des données de test
- [x] Le projet démarre avec `composer install` puis `php -S localhost:8000 -t public`
- [x] Les sections 2, 3, 4 et 6 sont remplies
- [x] Chaque prompt IA figure dans la section 4, avec son auteur
- [x] Le fichier `sql/schema.sql` crée la table `categorie` et insère les catégories de départ
- [x] Les lignes d'exemple ont été supprimées
