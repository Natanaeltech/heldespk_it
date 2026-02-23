N'oublier pas de mettre une petite etoiles 


# Heldespk IT - Système de Gestion de Tickets


Bienvenue dans **Heldespk IT**, un système de gestion de tickets complet et fonctionnel construit avec Symfony .

##  Fonctionnalités

**Gestion des Tickets**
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
##  Structure du Projet
```
heldespk_it/
├── bin/
│   └── console                  
├── config/
│   ├── packages/               
│   └── routes.yaml             
├── migrations/                
├── public/
│   └── index.php               
├── src/
│   ├── Controller/             
│   │   ├── HomeController.php
│   │   ├── AuthController.php
│   │   └── TicketController.php
│   ├── Entity/                 
│   │   ├── User.php
│   │   ├── Ticket.php
│   │   └── Comment.php
│   ├── Repository/             
│   ├── Security/               
│   └── DataFixtures/           
├── templates/                 
│   ├── base.html.twig
│   ├── home/
│   ├── ticket/
│   └── auth/
└── var/
    └── data_dev.db             
```

##  Fonctionnalités Principales

### 1. Page d'Accueil 
- Bienvenue et instructions
- Liens rapides vers les principales fonctionnalités
- Affichage basé sur le statut d'authentification

### 2. Système de Tickets 
- **Liste des tickets** : Affiche tous les tickets avec un aperçu
- **Créer un ticket** : Formulaire pour créer un nouveau ticket
- **Afficher un ticket** : Détails complets avec commentaires
- **Modifier un ticket** : Éditer titre, description, priorité, statut
- **Supprimer un ticket** : Réservé au créateur du ticket

### 3. Système de Commentaires
- Ajouter des commentaires sur les tickets
- Afficher les commentaires avec auteur et date
- Chaque ticker peut avoir plusieurs commentaires

### 4. Authentification 
- **Inscription** : Créer un nouveau compte
- **Connexion** : Accès sécurisé
- **Déconnexion** : Terminer la session

##  Contrôle d'Accès

- **Routes publiques** : Accueil, inscription, connexion
- **Routes protégées** : Gestion des tickets, commentaires
- **Permissions** : Seul le créateur d'un ticket peut le modifier/supprimer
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

##  Notes de Sécurité

- Les mots de passe sont hashés avec bcrypt
- CSRF protection activée sur tous les formulaires
- Contrôle d'accès basé sur les rôles (RBAC)
- Validation des données en entrée


##  Conclusion

Heldespk IT est maintenant prêt à l'emploi ! Vous pouvez démarrer le serveur et commencer à gérer vos tickets immédiatement.

Pour toute question ou problème, consultez la documentation Symfony officielle: https://symfony.com/doc

N'oublier pas de mettre une petite etoiles 