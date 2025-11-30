# 🌍 Projet Optimisation Flux Commandes B2B - ÉNANWA

<p align="center">
  <strong>Plateforme complète de commerce électronique pour produits artisanaux</strong>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.40-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/Filament-4.2-F59E0B?style=for-the-badge&logo=php&logoColor=white" alt="Filament">
  <img src="https://img.shields.io/badge/Flutter-3.x-02569B?style=for-the-badge&logo=flutter&logoColor=white" alt="Flutter">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
</p>

---

## 📋 À Propos du Projet

**ÉNANWA** est une solution complète de commerce électronique B2B dédiée à la promotion et à la vente de produits artisanaux. Le projet est organisé en **mono-repo** contenant :

- 🖥️ **Backend API Laravel** avec panneau d'administration Filament
- 📱 **Application mobile Flutter** pour iOS et Android

---

## 📁 Structure du Projet

```
Projet-Optimisation-Flux-Commandes-B2B-ENANWA/
├── enanwa_api/              # Backend Laravel + Filament Admin Panel
│   ├── app/                 # Code de l'application
│   ├── database/            # Migrations, seeders, factories
│   ├── routes/              # Routes API et Web
│   ├── public/              # Assets publics
│   └── README.md            # Documentation API
│
├── enanwa_app/              # Application mobile Flutter
│   ├── lib/                 # Code Dart de l'application
│   ├── android/             # Configuration Android
│   ├── ios/                 # Configuration iOS
│   └── README.md            # Documentation App
│
├── .gitignore               # Gitignore global
└── README.md                # Ce fichier
```

---

## 🚀 Démarrage Rapide

### Backend API (Laravel)

```bash
# Se déplacer dans le dossier API
cd enanwa_api

# Installer les dépendances
composer install

# Configurer l'environnement
cp .env.example .env
php artisan key:generate

# Exécuter les migrations
php artisan migrate

# Créer l'utilisateur admin
php artisan db:seed --class=AdminUserSeeder

# Démarrer le serveur
php artisan serve
```

**Panneau d'administration** : `http://localhost:8000/admin`
- Email : `admin@enanwa.com`
- Mot de passe : `password`

📚 **Documentation complète** : Voir [enanwa_api/README.md](enanwa_api/README.md)

### Application Mobile (Flutter)

```bash
# Se déplacer dans le dossier App
cd enanwa_app

# Installer les dépendances
flutter pub get

# Lancer l'application
flutter run
```

📚 **Documentation complète** : Voir [enanwa_app/README.md](enanwa_app/README.md)

---

## 🎯 Fonctionnalités

### 🖥️ Backend & Panneau d'Administration

- ✅ **API RESTful** pour l'application mobile
- ✅ **Panneau d'administration moderne** avec Filament
- ✅ **Gestion des utilisateurs** (admin/client)
- ✅ **Gestion des produits** (CRUD, images, stock)
- ✅ **Gestion des commandes** (statuts, suivi)
- ✅ **Authentification sécurisée** avec Laravel Sanctum
- ✅ **Interface en français**
- ✅ **Design responsive**

### 📱 Application Mobile

- ✅ **Interface utilisateur moderne**
- ✅ **Catalogue de produits**
- ✅ **Panier d'achat**
- ✅ **Gestion des commandes**
- ✅ **Authentification utilisateur**
- ✅ **Profil utilisateur**
- ✅ **Notifications**

---

## 🛠️ Technologies Utilisées

### Backend
- **Laravel 12.40** - Framework PHP
- **Filament 4.2** - Panneau d'administration
- **Laravel Sanctum** - Authentification API
- **MySQL / SQLite** - Base de données

### Frontend Mobile
- **Flutter 3.x** - Framework mobile
- **Dart** - Langage de programmation
- **Provider / Riverpod** - Gestion d'état

---

## 📚 Documentation

### Guides Backend
- [📖 Guide de Démarrage Rapide](enanwa_api/QUICK_START.md)
- [⚙️ Configuration du Panneau Admin](enanwa_api/ADMIN_PANEL_SETUP.md)
- [🎨 Guide de Personnalisation](enanwa_api/CUSTOMIZATION_GUIDE.md)
- [📋 Résumé d'Implémentation](enanwa_api/IMPLEMENTATION_SUMMARY.md)
- [✨ Liste des Fonctionnalités](enanwa_api/FEATURES.md)

### Guides Application Mobile
- Documentation à venir dans `enanwa_app/`

---

## 🔐 Sécurité

- ✅ Authentification sécurisée
- ✅ Mots de passe hashés (bcrypt)
- ✅ Protection CSRF
- ✅ Validation des données
- ✅ API sécurisée avec tokens
- ✅ HTTPS recommandé en production

---

## 🌐 Déploiement

### Backend (Laravel)

**Prérequis** :
- PHP 8.2+
- Composer
- MySQL/PostgreSQL
- Extensions PHP : intl, zip, fileinfo, gd

**Hébergement recommandé** :
- Laravel Forge
- DigitalOcean
- AWS
- Heroku

### Application Mobile (Flutter)

**Prérequis** :
- Flutter SDK
- Android Studio (pour Android)
- Xcode (pour iOS, macOS uniquement)

**Distribution** :
- Google Play Store (Android)
- Apple App Store (iOS)

---

## 🤝 Contribution

Les contributions sont les bienvenues ! Pour contribuer :

1. Fork le projet
2. Créez une branche (`git checkout -b feature/AmazingFeature`)
3. Committez vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrez une Pull Request

---

## 📝 Workflow Git

### Branches Recommandées

```
main              # Production
├── develop       # Développement
├── feature/*     # Nouvelles fonctionnalités
├── bugfix/*      # Corrections de bugs
└── hotfix/*      # Corrections urgentes
```

### Commits Conventionnels

```
feat: Ajout d'une nouvelle fonctionnalité
fix: Correction d'un bug
docs: Mise à jour de la documentation
style: Formatage du code
refactor: Refactorisation du code
test: Ajout de tests
chore: Tâches de maintenance
```

---

## 🧪 Tests

### Backend (Laravel)

```bash
cd enanwa_api
php artisan test
```

### Application Mobile (Flutter)

```bash
cd enanwa_app
flutter test
```

---

## 📊 État du Projet

### Backend API ✅
- [x] Base de données et migrations
- [x] Modèles Eloquent
- [x] API RESTful
- [x] Panneau d'administration Filament
- [x] Authentification
- [x] Documentation

### Application Mobile 🚧
- [ ] Interface utilisateur
- [ ] Intégration API
- [ ] Authentification
- [ ] Gestion du panier
- [ ] Paiement
- [ ] Notifications

---

## 📞 Support

Pour toute question ou problème :

1. Consultez la documentation dans chaque dossier
2. Ouvrez une issue sur GitHub
3. Contactez l'équipe de développement

---

## 👥 Équipe

- **Développement Backend** : Laravel + Filament
- **Développement Mobile** : Flutter
- **Design UI/UX** : Interface utilisateur

---

## 📄 Licence

Ce projet est sous licence MIT. Voir le fichier [LICENSE](LICENSE) pour plus de détails.

---

## 🙏 Remerciements

- [Laravel](https://laravel.com) - Framework PHP
- [Filament](https://filamentphp.com) - Panneau d'administration
- [Flutter](https://flutter.dev) - Framework mobile
- La communauté open source

---

<p align="center">
  <strong>Fait avec ❤️ pour ÉNANWA</strong>
</p>

<p align="center">
  <sub>Optimisation des flux de commandes B2B</sub>
</p>

