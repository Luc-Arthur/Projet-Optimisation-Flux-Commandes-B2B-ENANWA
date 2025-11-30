# 🌍 Énanwa API - Panneau d'Administration

<p align="center">
  <strong>API Laravel avec Panneau d'Administration Filament pour la plateforme Énanwa</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.40-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/Filament-4.2-F59E0B?style=for-the-badge&logo=php&logoColor=white" alt="Filament">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
</p>

---

## 📋 À Propos

**Énanwa** est une plateforme de commerce électronique dédiée à la promotion et à la vente de produits artisanaux. Cette API Laravel fournit :

- 🔐 **API RESTful** pour l'application mobile Flutter
- 🎨 **Panneau d'administration** moderne avec Filament
- 📦 **Gestion complète** des produits, commandes et utilisateurs
- 🌐 **Interface multilingue** (français)

---

## 🚀 Démarrage Rapide

### Prérequis

- PHP 8.2 ou supérieur
- Composer
- SQLite ou MySQL
- Extensions PHP : `intl`, `zip`, `fileinfo`, `gd`

### Installation

```bash
# 1. Cloner le repository
git clone <votre-repo>
cd enanwa_api

# 2. Installer les dépendances
composer install

# 3. Configurer l'environnement
cp .env.example .env
php artisan key:generate

# 4. Configurer la base de données dans .env
# Pour SQLite (recommandé pour le développement)
DB_CONNECTION=sqlite
DB_DATABASE=/chemin/absolu/vers/database/database.sqlite

# 5. Exécuter les migrations
php artisan migrate

# 6. Créer l'utilisateur admin
php artisan db:seed --class=AdminUserSeeder

# 7. (Optionnel) Ajouter des données de test
php artisan db:seed --class=TestDataSeeder

# 8. Créer le lien symbolique pour le storage
php artisan storage:link

# 9. Démarrer le serveur
php artisan serve
```

### Accès au Panneau d'Administration

**URL** : `http://localhost:8000/admin`

**Identifiants** :
- Email : `admin@enanwa.com`
- Mot de passe : `password`

---

## 📚 Documentation

### Guides Disponibles

| Document | Description |
|----------|-------------|
| [📖 QUICK_START.md](QUICK_START.md) | Guide de démarrage rapide et résolution de problèmes |
| [⚙️ ADMIN_PANEL_SETUP.md](ADMIN_PANEL_SETUP.md) | Configuration détaillée du panneau d'administration |
| [🎨 CUSTOMIZATION_GUIDE.md](CUSTOMIZATION_GUIDE.md) | Guide de personnalisation du design et des fonctionnalités |
| [📋 IMPLEMENTATION_SUMMARY.md](IMPLEMENTATION_SUMMARY.md) | Résumé complet de l'implémentation |

### Démarrage Recommandé

1. Lisez d'abord **QUICK_START.md** pour démarrer rapidement
2. Consultez **ADMIN_PANEL_SETUP.md** pour comprendre la structure
3. Explorez **CUSTOMIZATION_GUIDE.md** pour personnaliser selon vos besoins

---

## 🎯 Fonctionnalités

### Panneau d'Administration

#### 👥 Gestion des Utilisateurs
- ✅ CRUD complet (Create, Read, Update, Delete)
- ✅ Gestion des rôles (admin/client)
- ✅ Recherche et filtrage
- ✅ Validation des emails
- ✅ Hashage sécurisé des mots de passe

#### 🛍️ Gestion des Produits
- ✅ Création et modification de produits
- ✅ Éditeur riche pour les descriptions
- ✅ Upload et édition d'images
- ✅ Gestion du stock en temps réel
- ✅ Prix en euros avec validation

#### 📦 Gestion des Commandes
- ✅ Visualisation complète des commandes
- ✅ Changement rapide de statut
- ✅ Association avec les clients
- ✅ Suivi des produits commandés
- ✅ Historique des commandes

### API REST

- 🔐 Authentification avec Laravel Sanctum
- 📱 Endpoints pour l'application Flutter
- 🔄 Synchronisation en temps réel
- 📧 Envoi d'emails (Welcome, confirmations)

---

## 🗄️ Structure de la Base de Données

### Tables Principales

#### `users`
- Informations des utilisateurs
- Rôles : admin / client
- Authentification

#### `products`
- Catalogue des produits artisanaux
- Prix, stock, descriptions
- Images

#### `orders`
- Commandes des clients
- Statuts : pending, processing, shipped, delivered, cancelled
- Montant total, adresse de livraison

#### `order_items` (pivot)
- Détails des produits dans chaque commande
- Quantité, prix au moment de la commande

---

## 🛠️ Technologies Utilisées

### Backend
- **Laravel 12.40** - Framework PHP
- **Filament 4.2** - Panneau d'administration
- **Livewire 3.7** - Composants réactifs
- **Laravel Sanctum** - Authentification API

### Base de Données
- **SQLite** (développement)
- **MySQL** (production)

### Frontend (Admin)
- **Tailwind CSS** - Framework CSS
- **Alpine.js** - Interactivité JavaScript
- **Blade** - Moteur de templates

---

## 📁 Structure du Projet

```
enanwa_api/
├── app/
│   ├── Filament/              # Ressources Filament
│   │   └── Admin/
│   │       └── Resources/     # UserResource, ProductResource, OrderResource
│   ├── Http/
│   │   └── Controllers/       # API Controllers
│   ├── Models/                # Eloquent Models
│   └── Providers/
├── database/
│   ├── migrations/            # Migrations de la base de données
│   └── seeders/               # Seeders (AdminUser, TestData)
├── routes/
│   ├── api.php               # Routes API
│   └── web.php               # Routes Web
├── public/
│   └── storage/              # Lien symbolique pour les fichiers
└── storage/
    └── app/
        └── public/
            └── products/      # Images des produits
```

---

## 🔐 Sécurité

- ✅ Authentification requise pour le panneau admin
- ✅ Mots de passe hashés avec bcrypt
- ✅ Protection CSRF
- ✅ Validation des données côté serveur
- ✅ Middleware d'authentification
- ✅ Sanctum pour l'API

---

## 🧪 Tests et Données de Démonstration

### Créer des Données de Test

```bash
php artisan db:seed --class=TestDataSeeder
```

Cela créera :
- 2 clients de test
- 5 produits artisanaux
- 3 commandes avec différents statuts

---

## 🔧 Commandes Utiles

```bash
# Développement
php artisan serve                    # Démarrer le serveur
php artisan migrate                  # Exécuter les migrations
php artisan db:seed                  # Exécuter les seeders
php artisan storage:link             # Créer le lien symbolique

# Cache
php artisan config:clear             # Effacer le cache de config
php artisan route:clear              # Effacer le cache des routes
php artisan view:clear               # Effacer le cache des vues
php artisan optimize:clear           # Effacer tous les caches

# Filament
php artisan make:filament-user       # Créer un utilisateur admin
php artisan filament:assets          # Publier les assets
php artisan filament:upgrade         # Mettre à jour Filament

# Production
php artisan optimize                 # Optimiser l'application
php artisan config:cache             # Mettre en cache la config
php artisan route:cache              # Mettre en cache les routes
```

---

## 🌐 Déploiement

### Configuration pour la Production

1. **Environnement**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com
```

2. **Base de données**
- Configurer MySQL/PostgreSQL
- Exécuter les migrations

3. **Optimisation**
```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

4. **Sécurité**
- Changer le mot de passe admin
- Configurer HTTPS
- Configurer les CORS pour l'API

---

## 📈 Prochaines Étapes

### Court Terme
- [ ] Personnaliser les couleurs du thème
- [ ] Ajouter un logo personnalisé
- [ ] Tester toutes les fonctionnalités

### Moyen Terme
- [ ] Créer des widgets pour le dashboard
- [ ] Ajouter des filtres avancés
- [ ] Implémenter les permissions
- [ ] Créer des rapports

### Long Terme
- [ ] Intégration complète avec l'app Flutter
- [ ] Notifications en temps réel
- [ ] Système de promotions
- [ ] Analytics et graphiques

---

## 🤝 Contribution

Les contributions sont les bienvenues ! Pour contribuer :

1. Fork le projet
2. Créez une branche (`git checkout -b feature/AmazingFeature`)
3. Committez vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrez une Pull Request

---

## 📞 Support

Pour toute question ou problème :

1. Consultez la [documentation](QUICK_START.md)
2. Ouvrez une issue sur GitHub
3. Contactez l'équipe de développement

---

## 📄 Licence

Ce projet est sous licence MIT. Voir le fichier [LICENSE](LICENSE) pour plus de détails.

---

## 🙏 Remerciements

- [Laravel](https://laravel.com) - Framework PHP
- [Filament](https://filamentphp.com) - Panneau d'administration
- [Tailwind CSS](https://tailwindcss.com) - Framework CSS
- La communauté open source

---

<p align="center">
  <strong>Fait avec ❤️ pour Énanwa</strong>
</p>

<p align="center">
  <sub>Propulsé par Laravel & Filament</sub>
</p>
