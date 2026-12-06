# API de suivi des demandes d'actes

## 1. Présentation du projet

Le projet **Suivi des demandes d'actes** consiste à concevoir et développer une API REST permettant aux usagers d'effectuer des demandes d'actes administratifs et de suivre leur évolution.

L'application prévoit deux types d'utilisateurs :
- **Usager :** peut créer une demande et consulter ses propres demandes.
- **Administrateur :** peut consulter et traiter les demandes, ainsi que gérer les utilisateurs.

## 2. Technologies utilisées

- **PHP 8.2**
- **Laravel 12**
- **MySQL**
- **Laravel Sanctum** pour l'authentification par jetons API.
- **Git et GitHub** pour la gestion des versions du projet.

## 3. Fonctionnalités développées

# Gestion des demandes

- Enregistrement d'une demande d'acte.
- Validation des données envoyées.
- Consultation des demandes.
- Filtrage des demandes par statut.
- Modification du statut d'une demande.
- Gestion des motifs de rejet.
- Vérification des transitions autorisées entre les statuts.

### Gestion des utilisateurs et authentification

- Création d'un compte utilisateur.
- Connexion d'un utilisateur.
- Déconnexion avec révocation du jeton d'accès.
- Attribution automatique du rôle `usager` à l'inscription.
- Installation et configuration de Laravel Sanctum.
- Préparation de la gestion du NPI et de l'association entre les demandes et leurs propriétaires.

## 4. Types d'actes pris en charge

L'API prend actuellement en charge trois types de demandes :

- Acte de naissance (`acte_naissance`)
- Casier judiciaire (`casier_judiciaire`)
- Certificat de résidence (`certificat_residence`)

## 5. Gestion des statuts

Une demande peut évoluer selon les statuts suivants :

| Statut | Description |
|---|---|
| `deposee` | Demande enregistrée |
| `en_traitement` | Demande en cours de traitement |
| `validee` | Demande acceptée |
| `rejetee` | Demande rejetée |

Les transitions sont contrôlées afin d'éviter les modifications incohérentes.

## 6. Principales routes API développées

| Méthode HTTP | Route | Fonction |
|---|---|---|
| POST | `/api/register` | Inscription |
| POST | `/api/login` | Connexion |
| POST | `/api/logout` | Déconnexion |
| POST | `/api/demandes` | Enregistrement d'une demande |
| GET | `/api/demandes` | Consultation et filtrage |
| PATCH | `/api/demandes/{id}/statut` | Modification du statut |

**Remarque :** la sécurisation complète des routes et le contrôle des accès selon les rôles restent à finaliser.

## 7. Base de données

La base de données utilisée est `suivi_demandes_actes`.

Les principales tables concernées sont :

- `users` : informations des utilisateurs, rôle et NPI.
- `demandes` : informations relatives aux demandes d'actes.
- `personal_access_tokens` : jetons d'authentification générés par Sanctum.

Des migrations ont été créées pour faire évoluer progressivement la structure de la base de données.

## 8. Tests réalisés

Les tests ont été effectués avec PowerShell à l'aide de `Invoke-RestMethod`.

Les fonctionnalités déjà testées comprennent notamment :
- L'enregistrement d'une demande.
- La validation des champs obligatoires.
- Le rejet des données invalides.
- La consultation et le filtrage des demandes.
- La modification du statut.
- L'inscription d'un utilisateur.
- La connexion et la déconnexion.

## 9. Prochaines étapes

Les prochaines étapes du développement sont :

1. Finaliser l'intégration du NPI lors de l'inscription.
2. Associer chaque demande à l'utilisateur connecté.
3. Sécuriser les routes avec Laravel Sanctum.
4. Limiter chaque usager à la consultation de ses propres demandes.
5. Réserver le traitement des demandes à l'administrateur.
6. Mettre en place la gestion des utilisateurs par l'administrateur.
7. Effectuer les tests de sécurité et les tests fonctionnels complémentaires.

# 10. Installation du projet

# Prérequis

- PHP 8.2 ou supérieur
- Composer
- MySQL
- Git

# Cloner le dépôt

```bash
git clone https://github.com/Denise-houndjo/suivi-demandes-actes.git
```

# Accéder au projet

```bash
cd suivi-demandes-actes
```

# Installer les dépendances

```bash
composer install
```

# Configurer l'environnement

Copier le fichier `.env.example` vers `.env`, puis configurer les paramètres de connexion à la base de données.

# Générer la clé de l'application

```bash
php artisan key:generate
```

# Exécuter les migrations

```bash
php artisan migrate
```

# Démarrer le serveur

```bash
php artisan serve


L'API sera accessible à l'adresse :

http://127.0.0.1:8000



Projet en cours de développement.
