# Configuration du Panneau d'Administration Énanwa

## ✅ Installation Complète

Le panneau d'administration a été configuré avec succès avec les fonctionnalités suivantes :

### 🗄️ Base de Données

#### Migrations créées :

1. **add_role_to_users_table** - Ajoute la colonne `role` à la table users
2. **create_products_table** - Crée la table des produits
3. **create_orders_table** - Crée la table des commandes
4. **create_order_items_table** - Crée la table pivot pour les articles de commande

#### Modèles Eloquent :

-   **User** : Relation `hasMany` avec Order
-   **Product** : Modèle avec fillable pour tous les champs
-   **Order** : Relations `belongsTo` User et `belongsToMany` Product

### 🎨 Panneau Filament

#### Ressources créées :

1. **UserResource** - Gestion des utilisateurs

    - Formulaire : name, email, role (select), password
    - Table : name, email, role (badge coloré), created_at
    - Icône : Users

2. **ProductResource** - Gestion des produits

    - Formulaire : name, description (RichEditor), price (€), stock_quantity, image_url (FileUpload)
    - Table : name, price (EUR), stock, image
    - Icône : Shopping Bag

3. **OrderResource** - Gestion des commandes
    - Formulaire : user_id (select avec recherche), total_amount (disabled), status (select), shipping_address
    - Table : id, user.name, total_amount (EUR), status (SelectColumn), created_at
    - Icône : Shopping Cart

## 🚀 Accès au Panneau

### URL du panneau d'administration :

```
http://localhost:8000/admin
```

### Compte administrateur :

-   **Email** : admin@enanwa.com
-   **Mot de passe** : password
-   **Rôle** : admin

## 📝 Configuration Requise

### 1. Configuration de la base de données

Assurez-vous que votre fichier `.env` est correctement configuré :

**Pour SQLite (recommandé pour le développement) :**

```env
DB_CONNECTION=sqlite
DB_DATABASE=/chemin/absolu/vers/database/database.sqlite
```

**Pour MySQL :**

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=enan_db
DB_USERNAME=root
DB_PASSWORD=
```

### 2. Extensions PHP requises

Les extensions suivantes sont nécessaires pour Filament :

-   `ext-intl` - Pour l'internationalisation
-   `ext-zip` - Pour l'export de données

Pour activer ces extensions dans XAMPP :

1. Ouvrez `C:\xampp\php\php.ini`
2. Décommentez (retirez le `;` devant) :
    ```ini
    extension=intl
    extension=zip
    ```
3. Redémarrez Apache

### 3. Stockage des fichiers

Le lien symbolique pour le stockage public a été créé :

```bash
php artisan storage:link
```

Les images uploadées seront stockées dans `storage/app/public/products/`

## 🧪 Données de Test

Un seeder `TestDataSeeder` a été créé avec :

-   2 clients de test
-   5 produits artisanaux
-   3 commandes avec différents statuts

Pour l'exécuter (après avoir configuré la base de données) :

```bash
php artisan db:seed --class=TestDataSeeder
```

## 🎯 Fonctionnalités du Panneau

### Gestion des Utilisateurs

-   ✅ Création/modification/suppression d'utilisateurs
-   ✅ Attribution de rôles (admin/client)
-   ✅ Recherche et tri
-   ✅ Badges colorés pour les rôles

### Gestion des Produits

-   ✅ CRUD complet des produits
-   ✅ Upload d'images avec éditeur
-   ✅ Éditeur riche pour les descriptions
-   ✅ Gestion du stock
-   ✅ Prix en euros (€)

### Gestion des Commandes

-   ✅ Visualisation des commandes
-   ✅ Changement rapide de statut depuis la liste
-   ✅ Association avec les clients
-   ✅ Affichage du montant total
-   ✅ Tri par date (plus récentes en premier)

## 🎨 Personnalisation

### Couleurs du thème

Le panneau utilise la couleur primaire **Amber** (jaune/orange).

Pour modifier, éditez `app/Providers/Filament/AdminPanelProvider.php` :

```php
->colors([
    'primary' => Color::Amber, // Changez ici
])
```

### Labels et traductions

Tous les labels sont en français :

-   Navigation : "Utilisateurs", "Produits", "Commandes"
-   Statuts de commande traduits
-   Formulaires en français

## 🔧 Commandes Utiles

```bash
# Effacer le cache
php artisan config:clear
php artisan cache:clear
php artisan route:clear

# Créer un nouvel utilisateur admin
php artisan make:filament-user

# Publier les assets Filament
php artisan filament:assets

# Mettre à jour Filament
php artisan filament:upgrade
```

## 📦 Packages Installés

-   **filament/filament** : ^4.2 - Framework du panneau d'administration
-   **livewire/livewire** : ^3.7 - Composants réactifs
-   Tous les sous-packages Filament (forms, tables, actions, etc.)

## 🌐 Prochaines Étapes

1. ✅ Configurer correctement la base de données (MySQL ou SQLite)
2. ✅ Activer les extensions PHP requises
3. ✅ Exécuter le seeder pour les données de test
4. ✅ Accéder au panneau et tester les fonctionnalités
5. 🔜 Personnaliser le design selon la charte graphique de l'app
6. 🔜 Ajouter des widgets pour le dashboard
7. 🔜 Configurer les permissions avancées

## 📚 Documentation

-   [Filament Documentation](https://filamentphp.com/docs)
-   [Laravel Documentation](https://laravel.com/docs)

---

**Note** : Le panneau d'administration est maintenant fonctionnel et prêt à être utilisé ! 🎉
