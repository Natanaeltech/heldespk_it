# 🎫 Heldespk IT - Système de Gestion de Tickets Avancé

Bienvenue dans **Heldespk IT**, un système de gestion de tickets professionnel et complet construit avec Symfony 8.

## 📋 Vue d'ensemble

Heldespk IT est une plateforme de gestion de tickets de support informatique avec un système de rôles complets permettant une collaboration efficace entre les clients, les techniciens et les administrateurs.

---

## 👥 Types d'Utilisateurs et Rôles

### 1️⃣ **Utilisateur (Client/Employé)** - `ROLE_USER`

**Permissions :**
- ✅ Créer des tickets de support
- ✅ Voir la liste de ses propres tickets
- ✅ Consulter les détails des tickets
- ✅ Ajouter des commentaires aux tickets
- ✅ Clôturer un ticket (optionnel)
- ✅ Suivre l'état de ses demandes en temps réel

**Accès :**
- `/` - Accueil
- `/tickets` - Liste de mes tickets
- `/tickets/{id}` - Détails du ticket
- `/tickets/create` - Créer un nouveau ticket

---

### 2️⃣ **Technicien (Support)** - `ROLE_TECHNICIAN`

**Permissions :**
- ✅ Voir tous les tickets qui lui sont assignés
- ✅ Modifier le statut des tickets (ouvert → en cours → fermé)
- ✅ Répondre aux tickets avec des commentaires
- ✅ Gérer les priorités des tickets assignés
- ✅ Marquer les tickets comme résolus

**Accès :**
- `/technician` - Tableau de bord technicien
- `/technician/tickets` - Mes tickets assignés
- `/technician/tickets/{id}` - Détails et gestion du ticket

**Fonctionnalités principales :**
- Dashboard avec statistiques des tickets assignés
- Mise à jour du statut (ouvert, en cours, fermé)
- Ajout de réponses/commentaires aux clients
- Marquage automatique de la date de résolution

---

### 3️⃣ **Administrateur** - `ROLE_ADMIN`

**Permissions :**
- ✅ Accéder au dashboard administrateur complet
- ✅ Gérer tous les tickets (tous les statuts)
- ✅ Assigner les tickets aux techniciens
- ✅ Gérer les utilisateurs (créer, modifier les rôles)
- ✅ Assigner les priorités
- ✅ Vue d'ensemble complète du système

**Accès :**
- `/admin` - Tableau de bord administrateur
- `/admin/tickets` - Gestion des tickets
- `/admin/users` - Gestion des utilisateurs

**Fonctionnalités principales :**
- Dashboard avec statistiques globales
- Assignation des tickets aux techniciens
- Gestion des rôles utilisateurs
- Vue complète de tous les tickets

---

## 🚀 Démarrage Rapide

### Comptes de Test Pré-créés

Le système inclut des comptes pré-configurés pour tester les différents rôles :

#### 👨‍💼 **Administrateur**
- Email: `admin@example.com`
- Mot de passe: `password123`
- Rôle: ROLE_ADMIN

#### 🔧 **Techniciens**
- Email: `technician1@example.com` | Password: `password123`
- Email: `technician2@example.com` | Password: `password123`
- Rôle: ROLE_TECHNICIAN

#### 👤 **Clients/Utilisateurs**
- Email: `user1@example.com` | Password: `password123`
- Email: `user2@example.com` | Password: `password123`
- Email: `user3@example.com` | Password: `password123`
- Rôle: ROLE_USER

---

## 🎯 Fonctionnalités Clés

### 📌 **Gestion des Tickets**

#### Statuts Disponibles
- **Ouvert** (open) - Ticket nouvellement créé
- **En cours** (in_progress) - Ticket assigné et en cours de traitement
- **Fermé** (closed) - Ticket résolu

#### Priorités
- **Basse** (low) - Problème mineur
- **Normale** (normal) - Problème standard
- **Haute** (high) - Problème critique

#### Cycle de Vie d'un Ticket
```
Client crée ticket → Admin assigne au technicien → 
Technicien réagit → Client commente → Technicien clôture →
Ticket résolu avec date de résolution
```

### 💬 **Système de Commentaires**

- Tous les utilisateurs peuvent ajouter des commentaires
- Chaque commentaire affiche l'auteur et l'horodatage
- Support des conversations multiples sur un même ticket
- Historique complet des interactions

### 👁️ **Traçabilité Complète**

- **Créateur du ticket** : Qui a ouvert le ticket
- **Assigné à** : Quel technicien est responsable
- **Assigné par** : Quel administrateur a fait l'assignation
- **Date de création** : Quand le problème a été signalé
- **Date de résolution** : Quand a été le ticket fermé

---

## 🔐 Contrôle d'Accès et Sécurité

### Permissions par Route

```yaml
Routes Publiques:
  /                    # Accueil
  /login              # Connexion
  /register           # Inscription

Routes Utilisateur:
  /tickets            # Voir ses tickets
  /tickets/create     # Créer un ticket
  /tickets/{id}       # Détails du ticket

Routes Technicien:
  /technician         # Dashboard
  /technician/tickets # Tickets assignés

Routes Admin:
  /admin              # Dashboard admin
  /admin/tickets      # Gestion tickets
  /admin/users        # Gestion utilisateurs
```

### Restrictions

- Les techniciens **ne voient que** leurs tickets assignés
- Les clients **ne voient que** leurs propres tickets
- Seuls les administrateurs **peuvent assigner** les tickets
- Seul le créateur **peut modifier** un ticket (sauf admin)
- Seuls les **rôles autorisés** peuvent accéder à certains chemins

---

## 📊 Dashboard par Rôle

### Dashboard Client
- Liste de ses tickets personnels
- Statut actuel de chaque ticket
- Options de création et modification

### Dashboard Technicien
- Nombre de tickets assignés
- Nombre de tickets ouverts
- Liste des tickets récents assignés
- Accès rapide aux tickets à traiter

### Dashboard Administrateur
- Nombre total de tickets
- Nombre de tickets ouverts
- Nombre de tickets fermés
- Nombre total d'utilisateurs
- Vue d'ensemble du système

---

## 📁 Structure de la Base de Données

### Entité User
```
- id (int)
- email (string, unique)
- name (string)
- password (string, hashed)
- roles (array) [ROLE_USER, ROLE_TECHNICIAN, ROLE_ADMIN]
- tickets (relation) - Tickets créés
- comments (relation) - Commentaires
- assigned_tickets (relation) - Tickets assignés
```

### Entité Ticket
```
- id (int)
- title (string)
- description (text)
- status (string) [open, in_progress, closed]
- priority (string) [low, normal, high]
- author (relation) - User qui a créé
- assigned_to (relation) - Technicien assigné
- assigned_by (relation) - Admin qui a assigné
- created_at (datetime)
- updated_at (datetime)
- resolved_at (datetime, nullable)
- comments (relation) - Commentaires
```

### Entité Comment
```
- id (int)
- content (text)
- author (relation) - User qui a commenté
- ticket (relation) - Ticket commenté
- created_at (datetime)
```

---

## 🛠️ Configuration & Installation

### Prérequis
- PHP 8.1+
- Composer
- SQLite (inclus)
- Symfony 8.0

### Installation Basique

```bash
cd g:/projet_symfony/ticket/heldespk_it

# Les dépendances sont déjà installées
# Les migrations sont déjà exécutées

# Charger les données de test
php bin/console doctrine:fixtures:load --no-interaction

# Démarrer le serveur
symfony serve --no-tls

# Ou avec PHP natif
php -S 127.0.0.1:8000 -t public/
```

Accédez à : **http://localhost:8000**

---

## 📚 Workflows Courants

### 1️⃣ **Workflow Client : Créer et Suivre un Ticket**

```
1. Login avec un compte utilisateur
2. Cliquer sur "➕ New Ticket"
3. Remplir formulaire (titre, description, priorité)
4. Soumettre
5. Voir le ticket assigné à un technicien
6. Commenter le ticket
7. Suivre la résolution
```

### 2️⃣ **Workflow Technicien : Répondre à un Ticket**

```
1. Login avec un compte technicien
2. Accéder à "🔧 Support → My Tickets"
3. Cliquer sur un ticket assigné
4. Mettre à jour le statut (In Progress / Closed)
5. Ajouter une réponse/commentaire
6. Télécharger/fournir une solution
7. Marquer comme "Closed" une fois résolu
```

### 3️⃣ **Workflow Admin : Gérer le Système**

```
1. Login avec le compte admin
2. Accéder au "🔧 Admin Dashboard"
3. Voir les statistiques globales
4. Aller à "Manage Tickets"
5. Assigner les tickets aux techniciens
6. Aller à "Manage Users"
7. Modifier les rôles des utilisateurs
```

---

## 🔧 Maintenance & Développement

### Créer une Migration
```bash
php bin/console make:migration
php bin/console doctrine:migrations:migrate
```

### Recharger les Fixtures
```bash
php bin/console doctrine:fixtures:load
```

### Vider le Cache
```bash
php bin/console cache:clear
```

### Créer un Nouvel Utilisateur
```bash
php bin/console make:user
# Ou via le formulaire /register
```

---

## 🎨 UI/UX

- **Bootstrap 5.3** - Design responsive et moderne
- **Navigation intuitive** - Menus déroulants par rôle
- **Badges colorés** - Statuts et priorités visuellement identifiables
- **Modales** - Pour les actions critiques (assignation, changement de rôle)
- **Alertes** - Feedback utilisateur clair

---

## 🔒 Sécurité

✅ Hashage des mots de passe (bcrypt)
✅ Protection CSRF sur tous les formulaires
✅ Authentification
✅ Contrôle d'accès basé sur les rôles (RBAC)
✅ Validation des données en entrée
✅ Voters Doctrine pour les permissions granulaires

---

## 📖 Documentation Complète

### Pour Plus d'Information
- [Symfony Docs](https://symfony.com/doc)
- [Doctrine ORM](https://www.doctrine-project.org/index.html)
- [Bootstrap 5](https://getbootstrap.com/docs/5.3/)
- [Twig Templates](https://twig.symfony.com/doc)

---

## 🎉 Conclusion

Heldespk IT est maintenant **complètement fonctionnel** avec :
- ✅ 3 rôles distincts (Client, Technicien, Admin)
- ✅ Système de tickets complet avec assignations
- ✅ Gestion des statuts et priorités
- ✅ Système de commentaires intégré
- ✅ Dashboards adaptés à chaque rôle
- ✅ Interface moderne et responsive
- ✅ Données de test pré-chargées

**Commencez à utiliser le système sans plus attendre !** 🚀

---

## 📞 Support & Questions

Pour toute question ou pour ajouter des fonctionnalités :
1. Consulter les logs : `var/log/`
2. Vérifier le profiler Symfony
3. Consulter la documentation Symfony
4. Modifier le code selon vos besoins

**Bonne utilisation !** 🎫
