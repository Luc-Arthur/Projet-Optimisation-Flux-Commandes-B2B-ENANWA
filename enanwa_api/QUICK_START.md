# 🚀 Guide de Démarrage Rapide - Panneau d'Administration Énanwa

## ✅ Prérequis

Avant de commencer, assurez-vous que :
- ✅ PHP 8.2+ est installé
- ✅ Composer est installé
- ✅ Les migrations ont été exécutées
- ✅ L'utilisateur admin a été créé

## 🎯 Démarrage en 3 Étapes

### Étape 1 : Vérifier la Configuration

```bash
# Vérifier que tout est bien configuré
php artisan about
```

### Étape 2 : Démarrer le Serveur

```bash
# Démarrer le serveur de développement Laravel
php artisan serve
```

Le serveur démarre sur `http://localhost:8000`

### Étape 3 : Accéder au Panneau

Ouvrez votre navigateur et accédez à :
```
http://localhost:8000/admin
```

**Identifiants de connexion :**
- Email : `admin@enanwa.com`
- Mot de passe : `password`

## 📋 Checklist de Vérification

Avant d'utiliser le panneau, vérifiez que :

- [ ] La base de données est configurée (SQLite ou MySQL)
- [ ] Les migrations ont été exécutées : `php artisan migrate`
- [ ] L'utilisateur admin existe : `php artisan db:seed --class=AdminUserSeeder`
- [ ] Le lien symbolique storage est créé : `php artisan storage:link`
- [ ] Le serveur Laravel est démarré : `php artisan serve`

## 🎨 Première Utilisation

### 1. Connexion

1. Accédez à `http://localhost:8000/admin`
2. Entrez les identifiants admin
3. Vous arrivez sur le Dashboard

### 2. Créer un Produit

1. Cliquez sur **"Produits"** dans le menu latéral
2. Cliquez sur **"Nouveau produit"**
3. Remplissez le formulaire :
   - Nom du produit
   - Description (avec éditeur riche)
   - Prix en euros
   - Quantité en stock
   - Image (optionnelle)
4. Cliquez sur **"Créer"**

### 3. Gérer les Utilisateurs

1. Cliquez sur **"Utilisateurs"** dans le menu
2. Vous pouvez :
   - Voir tous les utilisateurs
   - Créer de nouveaux utilisateurs
   - Modifier les rôles (admin/client)
   - Rechercher par nom ou email

### 4. Gérer les Commandes

1. Cliquez sur **"Commandes"** dans le menu
2. Vous pouvez :
   - Voir toutes les commandes
   - Changer le statut directement depuis la liste
   - Voir les détails d'une commande
   - Filtrer par statut

## 🔧 Commandes Utiles

### Développement

```bash
# Démarrer le serveur
php artisan serve

# Démarrer avec un port spécifique
php artisan serve --port=8080

# Effacer tous les caches
php artisan optimize:clear

# Voir les routes Filament
php artisan route:list --path=admin
```

### Base de Données

```bash
# Exécuter les migrations
php artisan migrate

# Réinitialiser la base de données (⚠️ supprime toutes les données)
php artisan migrate:fresh

# Réinitialiser et remplir avec des données de test
php artisan migrate:fresh --seed

# Exécuter uniquement le seeder de test
php artisan db:seed --class=TestDataSeeder
```

### Filament

```bash
# Créer un nouvel utilisateur admin
php artisan make:filament-user

# Publier les assets Filament
php artisan filament:assets

# Mettre à jour Filament
php artisan filament:upgrade

# Créer une nouvelle ressource
php artisan make:filament-resource NomDuModele --generate
```

## 🐛 Résolution de Problèmes

### Problème : "Page not found" sur /admin

**Solution :**
```bash
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

### Problème : Les images ne s'affichent pas

**Solution :**
```bash
php artisan storage:link
```

Vérifiez que le dossier `public/storage` existe.

### Problème : Erreur de connexion à la base de données

**Solution pour SQLite :**
1. Vérifiez que le fichier `database/database.sqlite` existe
2. Si non, créez-le : `touch database/database.sqlite` (Linux/Mac) ou créez un fichier vide sous Windows
3. Exécutez les migrations : `php artisan migrate`

**Solution pour MySQL :**
1. Vérifiez que MySQL est démarré (XAMPP/WAMP)
2. Vérifiez les identifiants dans le fichier `.env`
3. Créez la base de données si elle n'existe pas

### Problème : Extensions PHP manquantes

**Solution :**
1. Ouvrez `php.ini` (pour XAMPP : `C:\xampp\php\php.ini`)
2. Décommentez (retirez le `;`) devant :
   ```ini
   extension=intl
   extension=zip
   extension=fileinfo
   extension=gd
   ```
3. Redémarrez Apache

### Problème : Erreur 500 après connexion

**Solution :**
```bash
php artisan config:clear
php artisan view:clear
composer dump-autoload
```

## 📊 Données de Test

Pour avoir des données de démonstration :

```bash
php artisan db:seed --class=TestDataSeeder
```

Cela créera :
- 2 clients de test
- 5 produits artisanaux
- 3 commandes avec différents statuts

## 🌐 Accès depuis un autre appareil

Pour accéder au panneau depuis un autre appareil sur le même réseau :

```bash
# Démarrer le serveur sur toutes les interfaces
php artisan serve --host=0.0.0.0 --port=8000
```

Puis accédez depuis l'autre appareil :
```
http://[VOTRE_IP_LOCALE]:8000/admin
```

Exemple : `http://192.168.1.100:8000/admin`

## 📱 Mode Production

Quand vous êtes prêt pour la production :

```bash
# Optimiser l'application
php artisan optimize

# Mettre en cache les routes
php artisan route:cache

# Mettre en cache la configuration
php artisan config:cache

# Mettre en cache les vues
php artisan view:cache
```

**Important :** N'oubliez pas de :
- Changer `APP_ENV=production` dans `.env`
- Changer `APP_DEBUG=false` dans `.env`
- Générer une nouvelle `APP_KEY` : `php artisan key:generate`
- Configurer un vrai serveur web (Apache/Nginx)
- Utiliser HTTPS
- Changer le mot de passe admin

## 🎓 Prochaines Étapes

1. ✅ Personnaliser les couleurs du thème (voir `CUSTOMIZATION_GUIDE.md`)
2. ✅ Ajouter des widgets au dashboard
3. ✅ Configurer les permissions utilisateurs
4. ✅ Ajouter des filtres avancés sur les tables
5. ✅ Créer des rapports et statistiques
6. ✅ Intégrer avec l'API pour l'application Flutter

## 📚 Ressources

- [Documentation Filament](https://filamentphp.com/docs)
- [Documentation Laravel](https://laravel.com/docs)
- [Filament Plugins](https://filamentphp.com/plugins)
- [Filament Community](https://github.com/filamentphp/filament/discussions)

## 💡 Astuces

1. **Raccourcis clavier** : Utilisez `Ctrl+K` (ou `Cmd+K` sur Mac) pour la recherche globale
2. **Dark Mode** : Cliquez sur votre avatar en haut à droite pour changer de thème
3. **Bulk Actions** : Sélectionnez plusieurs lignes pour des actions en masse
4. **Filtres** : Utilisez les filtres en haut des tables pour affiner les résultats
5. **Export** : Utilisez les actions de bulk pour exporter des données

---

**Bon développement ! 🚀**

Si vous rencontrez des problèmes, consultez les fichiers :
- `ADMIN_PANEL_SETUP.md` pour la configuration détaillée
- `CUSTOMIZATION_GUIDE.md` pour la personnalisation avancée

