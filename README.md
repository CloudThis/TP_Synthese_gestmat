# GestMat : le prêt de matériel

Compte rendu du TP de synthèse Symfony, BTS SIO 2e année.

GestMat recense le matériel du lycée (ordinateurs, vidéoprojecteurs, caméras, kits Arduino…) et enregistre les prêts et les retours.

## Comptes de test

Tous les comptes ont le mot de passe `motdepasse`.

| Compte | Rôle | Droits |
|---|---|---|
| admin@gestmat.fr | ROLE_ADMIN | Tout, y compris la gestion des catégories |
| gestion@gestmat.fr | ROLE_GESTIONNAIRE | Ajouter, modifier et supprimer du matériel ; gérer les prêts |
| eleve@gestmat.fr | aucun | Consulter le catalogue et ses propres prêts |
| eleve2@gestmat.fr | aucun | Idem |

## Partie 1 : mise en place

- Projet créé avec `symfony new gestmat --webapp`, base `gestmat` configurée et créée.
- Page d'accueil sur la route `/` (`app_home`), titre « Prêt de matériel ».
- Bootstrap, barre de navigation (« GestMat », « Matériel ») et pied de page « GestMat · Lycée » suivi de l'année, obtenue avec le filtre `date('Y')`.
- Thème Bootstrap des formulaires activé, langue par défaut `fr`.

## Partie 2 : le modèle de données

- Entités `Categorie` et `Materiel`, reliées en `ManyToOne` / `OneToMany` : `$categorie->getMateriels()`.
- Fixtures : 4 catégories et 10 matériels, de `MAT-0001` à `MAT-0010`. Certains n'ont ni date d'achat ni description.

## Partie 3 : le catalogue

| Page | URL | Contenu |
|---|---|---|
| Accueil | `/` | Nombre de matériels (par le dépôt) et bouton vers le catalogue |
| Catalogue | `/materiels` | Référence, nom (lien vers le détail), catégorie (lien), tri par nom |
| Recherche | `/materiels?q=ordi` | Matériels dont le nom contient le texte, nombre de résultats |
| Détail | `/materiels/{id}` | Toutes les informations, date au format jj/mm/aaaa, « Inconnue » et « Aucune description. » si vides, 404 si l'id n'existe pas |
| Catégorie | `/materiels/categorie/{id}` | Nom, nombre de matériels et leur liste |

- Le catalogue et la recherche utilisent `MaterielRepository::findAvecCategorie()` : **une seule requête SQL**, catégories comprises (`join` + `addSelect`), vérifié dans le profileur.
- La recherche utilise un paramètre lié (`setParameter`). Test d'injection : `/materiels?q=' OR 1=1 --` ne renvoie aucun résultat et ne provoque pas d'erreur.

## Partie 4 : la gestion du matériel

- Formulaire `MaterielType` : catégorie affichée par son nom, date d'achat en champ de date, libellés en français.
- Actions écrites à la main : ajout (`/materiels/nouveau`), modification (`/materiels/{id}/modifier`) et suppression (`/materiels/{id}/supprimer`, en POST avec jeton CSRF). L'ajout et la modification partagent le fragment `_form.html.twig`. Chaque action affiche un message flash.
- Règles de validation (chaque message a été vérifié) :

| Champ | Règle | Message |
|---|---|---|
| nom | Obligatoire, 100 caractères au plus | Messages par défaut de Symfony |
| reference | Obligatoire, format `MAT-` + 4 chiffres | La référence doit respecter le format MAT-0000. |
| reference | Unique | Cette valeur est déjà utilisée. |
| dateAchat | Pas dans le futur | La date d'achat ne peut pas être dans le futur. |
| categorie | Obligatoire | Message par défaut de Symfony |

- Gestion des catégories générée avec `make:crud` et traduite en français. Le nom est obligatoire et unique.

## Partie 5 : la sécurité

- Entité `User` identifiée par son adresse e-mail, avec sa migration.
- Les 4 comptes ci-dessus sont dans les fixtures.
- Connexion avec `make:security:form-login`, gabarit traduit, déconnexion. Le menu affiche l'adresse de l'utilisateur et « Déconnexion », ou « Connexion ».
- `role_hierarchy` : `ROLE_ADMIN` hérite de `ROLE_GESTIONNAIRE`.
- Protection côté serveur avec `#[IsGranted]` : `ROLE_GESTIONNAIRE` sur la gestion du matériel, `ROLE_ADMIN` sur tout le contrôleur des catégories.
- Boutons et liens masqués avec `is_granted()` dans Twig.

| Test | Résultat |
|---|---|
| Visiteur sur une page de gestion | Redirigé vers la connexion |
| eleve sur une page de gestion | Erreur 403 |
| gestion sur `/categorie` | Erreur 403 |
| admin | Accès à tout |

## Partie 6 : les prêts

- Entité `Pret` : `materiel`, `emprunteur`, `dateDebut`, `dateRetourPrevue` (postérieure à la date de début) et `dateRetour` (vide tant que le matériel n'est pas rendu). Accessible depuis le matériel par `getPrets()`.
- `Materiel::estDisponible()` : disponible si aucun prêt n'est sans date de retour.
- Catalogue : badge « Disponible » ou « Emprunté », toujours en une seule requête SQL.
- Page « Prêter » (`/materiels/{id}/preter`, gestionnaires) : emprunteur affiché par son adresse, date de retour prévue. La date de début est fixée par le contrôleur. Un matériel déjà emprunté renvoie au détail avec un message d'erreur.
- Détail : historique des prêts pour les gestionnaires, du plus récent au plus ancien. Chaque prêt en cours a un bouton « Enregistrer le retour » (POST, jeton CSRF), qui fixe la date de retour au jour même.
- Page « Mes prêts » (`/mes-prets`, utilisateurs connectés) : ses propres prêts, du plus récent au plus ancien, avec leur état.
- Fixtures : 3 prêts, avec des dates relatives au jour du chargement :

| Matériel | Emprunteur | État |
|---|---|---|
| MAT-0001 | eleve | Rendu |
| MAT-0006 | eleve | En cours |
| MAT-0008 | eleve2 | En retard (date de retour prévue dépassée) |

## Pour aller plus loin

| Bonus | Réalisation |
|---|---|
| Les retards | `Pret::estEnRetard()` et `getJoursDeRetard()`. Badge rouge « En retard de X jour(s) » dans « Mes prêts » et l'historique. Page « Retards » (`/prets/retards`, gestionnaires) avec `PretRepository::findEnRetard()`. |
| Supprimer une catégorie | Une catégorie qui contient du matériel ne peut pas être supprimée : bouton masqué et refus côté serveur avec un message. Une catégorie vide se supprime normalement. |
| L'accueil | Affiche aussi le nombre de prêts en cours (prêts sans date de retour). |
