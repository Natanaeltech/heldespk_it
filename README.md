# Heldespk IT - Système de Gestion de Tickets

Bienvenue dans **Heldespk IT**, un système de gestion de tickets complet et fonctionnel construit avec Symfony 8.

## 📋 Fonctionnalités

✅ **Gestion des Tickets**
- Créer, lire, modifier et supprimer des tickets
- Assigner des priorités (basse, normale, haute)
- Gérer le statut des tickets (ouvert, en cours, fermé)
- Tracer les commentaires sur les tickets

 **Système d'Authentification**
- Inscription des utilisateurs
- Connexion/déconnexion sécurisée
- HashagePassword des mots de passe avec bcrypt

 **Commentaires**
- Ajouter des commentaires sur les tickets
- Afficher l'historique des commentaires
- Tracer les auteurs des commentaires

 **Interface Utilisateur**
- Bootstrap 5 pour un design responsive
- Navigation intuitives
- Pages élégantes et ergonomiques

##  Installation et Démarrage Rapide

### Prérequis
- PHP 8.1 ou supérieur
- Composer
- Symfony CLI (optionnel mais recommandé)

### Étapes d'installation

1. **Accédez au répertoire du projet**
   ```bash
   cd g:/projet_symfony/ticket/heldespk_it
   ```

2. **Les dépendances sont déjà installées** (composer install a été exécuté)

3. **La base de données est déjà créée et migrée**
   ```bash
   php bin/console doctrine:migrations:migrate
   ```

4. **Charger les données de test (fixtures)**
   ```bash
   php bin/console doctrine:fixtures:load --no-interaction
   ```

5. **Démarrer le serveur de développement**
   ```bash
   symfony serve --no-tls
   ```
   
   Ou avec PHP natif:
   ```bash
   php -S 127.0.0.1:8000 -t public/
   ```

6. **Accédez l'application**
   - Ouvrez votre navigateur et allez à `http://localhost:8000`

## 👤 Comptes de Test

###  **Administrateur**
- **Email**: `admin@example.com`
- **Mot de passe**: `password123`
- **Rôle**: ROLE_ADMIN
- **Accès**: `/admin` - Gestion complète du système

### 🔧 **Techniciens (Support)**
- **Email**: `technician1@example.com` | `technician2@example.com`
- **Mot de passe**: `password123`
- **Rôle**: ROLE_TECHNICIAN
- **Accès**: `/technician` - Gestion des tickets assignés

### 👤 **Clients/Utilisateurs** 
- **Email**: `user1@example.com`, `user2@example.com`, `user3@example.com`
- **Mot de passe**: `password123` (pour tous)
- **Rôle**: ROLE_USER
- **Accès**: `/tickets` - Gestion de leurs propres tickets

**Total :** 8 tickets pré-créés avec des assignations et commentaires

##  Structure du Projet

```
heldespk_it/
├── bin/
│   └── console                  # Exécutable Symfony
├── config/
│   ├── packages/               # Configuration des bundles
│   └── routes.yaml             # Routes
├── migrations/                 # Migrations Doctrine
├── public/
│   └── index.php               # Point d'entrée
├── src/
│   ├── Controller/             # Contrôleurs
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   └── TicketController.php
│   ├── Entity/                 # Entités Doctrine
│   │   ├── User.php
│   │   ├── Ticket.php
│   │   └── Comment.php
│   ├── Repository/             # Dépôts Doctrine
│   ├── Security/               # Sécurité & Voters
│   └── DataFixtures/           # Fixtures pour les tests
├── templates/                  # Templates Twig
│   ├── base.html.twig
│   ├── home/
│   ├── ticket/
│   └── auth/
└── var/
    └── data_dev.db             # Base de données SQLite
```

##  Fonctionnalités Principales

### 1. Page d'Accueil (`/`)
- Bienvenue et instructions
- Liens rapides vers les principales fonctionnalités
- Affichage basé sur le statut d'authentification

### 2. Système de Tickets (`/tickets`)
- **Liste des tickets** : Affiche tous les tickets avec un aperçu
- **Créer un ticket** : Formulaire pour créer un nouveau ticket
- **Afficher un ticket** : Détails complets avec commentaires
- **Modifier un ticket** : Éditer titre, description, priorité, statut
- **Supprimer un ticket** : Réservé au créateur du ticket

### 3. Système de Commentaires
- Ajouter des commentaires sur les tickets
- Afficher les commentaires avec auteur et date
- Chaque ticker peut avoir plusieurs commentaires

### 4. Authentification (`/register`, `/login`)
- **Inscription** : Créer un nouveau compte
- **Connexion** : Accès sécurisé
- **Déconnexion** : Terminer la session

##  Contrôle d'Accès

- **Routes publiques** : Accueil, inscription, connexion
- **Routes protégées** : Gestion des tickets, commentaires
- **Permissions** : Seul le créateur d'un ticket peut le modifier/supprimer

## 🗄️ Base de Données

### Entités
1. **User** - Utilisateurs du système
   - id, email, password, name, roles
   - Relations: One-To-Many avec Ticket et Comment

2. **Ticket** - Tickets de support
   - id, title, description, status, priority
   - createdAt, updatedAt
   - Relations: Many-To-One avec User (author), One-To-Many avec Comment

3. **Comment** - Commentaires sur les tickets
   - id, content, createdAt
   - Relations: Many-To-One avec Ticket et User (author)

##  Développement

### Créer une migration
```bash
php bin/console make:migration
```

### Exécuter les migrations
```bash
php bin/console doctrine:migrations:migrate
```

### Récharger les fixtures
```bash
php bin/console doctrine:fixtures:load
```

### Vider le cache
```bash
php bin/console cache:clear
```

##  Dépendances Principales

- **Symfony 8.0** - Framework PHP
- **Doctrine ORM** - Gestion de la base de données
- **Twig** - Moteur de templates
- **Bootstrap 5** - Framework CSS
- **Symfony Security** - Authentification et autorisation

##  Interface Utilisateur

L'application utilise:
- **Bootstrap 5.3** pour les styles et la responsivité
- **Twig** pour les templates dynamiques
- **Icons emoji** pour une meilleure UX

##  Notes de Sécurité

- Les mots de passe sont hashés avec bcrypt
- CSRF protection activée sur tous les formulaires
- Contrôle d'accès basé sur les rôles (RBAC)
- Validation des données en entrée

##  Contribuer

Pour contribuer au projet:
1. Créez une branche (`git checkout -b feature/AmazingFeature`)
2. Committez vos changements (`git commit -m 'Add some AmazingFeature'`)
3. Poussez vers la branche (`git push origin feature/AmazingFeature`)
4. Ouvrez une Pull Request

## 📄 Licence

Ce projet est sous licence propriétaire.

##  Conclusion

Heldespk IT est maintenant prêt à l'emploi ! Vous pouvez démarrer le serveur et commencer à gérer vos tickets immédiatement.

Pour toute question ou problème, consultez la documentation Symfony officielle: https://symfony.com/doc

## roles ppoour le technician 
Email: technician1@example.com
Mot de passe: password123