# Panneau d'Administration Énanwa

## 🎯 Objectif

Ce document décrit le panneau d'administration de la plateforme Énanwa, construit avec Laravel et Filament v4.

## 📋 Fonctionnalités

Le panneau d'administration permet de gérer :

### 1. **Utilisateurs** 👥
- Visualisation de tous les utilisateurs (admins et clients)
- Création et modification d'utilisateurs
- Attribution des rôles (admin/client)
- Recherche par nom ou email

### 2. **Produits** 🛍️
- Gestion complète du catalogue de produits
- Upload d'images avec éditeur intégré
- Éditeur de texte riche pour les descriptions
- Gestion des stocks
- Prix en euros (€)

### 3. **Commandes** 📦
- Visualisation de toutes les commandes
- Modification du statut des commandes directement depuis la liste
- Statuts disponibles :
  - En attente (pending)
  - En traitement (processing)
  - Expédié (shipped)
  - Livré (delivered)
  - Annulé (cancelled)
- Affichage du client, montant total et date de création

## 🚀 Accès au Panneau

### URL d'accès
```
http://localhost:8000/admin
```

### Compte administrateur par défaut
- **Email** : `admin@enanwa.com`
- **Mot de passe** : `password`

⚠️ **Important** : Changez ce mot de passe en production !

## 📊 Structure de la Base de Données

### Tables créées

#### `users`
- Colonne `role` ajoutée (valeurs : 'admin', 'client')
- Index sur la colonne `role` pour les performances

#### `products`
- `name` : Nom du produit
- `description` : Description (HTML)
- `price` : Prix (decimal 8,2)
- `stock_quantity` : Quantité en stock
- `image_url` : URL de l'image

#### `orders`
- `user_id` : Référence vers l'utilisateur
- `total_amount` : Montant total (decimal 10,2)
- `status` : Statut de la commande
- `shipping_address` : Adresse de livraison

#### `order_items` (table pivot)
- `order_id` : Référence vers la commande
- `product_id` : Référence vers le produit
- `quantity` : Quantité commandée
- `price` : Prix au moment de la commande

### Relations Eloquent

- **User** → `hasMany` → **Order**
- **Order** → `belongsTo` → **User**
- **Order** → `belongsToMany` → **Product** (via `order_items`)

## 🎨 Personnalisation

Le panneau utilise la couleur primaire **Amber** (jaune/orange) pour correspondre à l'identité visuelle d'Énanwa.

### Icônes de navigation
- Utilisateurs : `Heroicon::OutlinedUsers`
- Produits : `Heroicon::OutlinedShoppingBag`
- Commandes : `Heroicon::OutlinedShoppingCart`

## 🛠️ Commandes Artisan Utiles

### Créer un nouvel administrateur
```bash
php artisan db:seed --class=AdminUserSeeder
```

### Générer des données de test
```bash
php artisan db:seed --class=TestDataSeeder
```

### Créer le lien symbolique pour le stockage
```bash
php artisan storage:link
```

### Exécuter les migrations
```bash
php artisan migrate
```

### Nettoyer le cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## 📝 Notes Techniques

### Filament v4
- Compatible avec Laravel 12
- Architecture moderne avec Schemas et Tables séparés
- Support complet de Livewire 3

### Sécurité
- Authentification requise pour accéder au panneau
- Middleware CSRF activé
- Mots de passe hashés avec bcrypt

### Upload d'images
- Stockage dans `storage/app/public/products/`
- Accessible via `/storage/products/`
- Éditeur d'image intégré pour recadrage

## 🔄 Prochaines Étapes Possibles

1. **Ajouter des filtres** sur les tables (par statut, date, etc.)
2. **Créer des widgets** sur le dashboard (statistiques, graphiques)
3. **Ajouter des exports** (CSV, Excel) pour les commandes
4. **Implémenter la gestion des catégories** de produits
5. **Ajouter un système de notifications** pour les nouvelles commandes
6. **Créer des rapports** de ventes et d'inventaire

## 📞 Support

Pour toute question ou problème, consultez la documentation officielle :
- [Laravel](https://laravel.com/docs)
- [Filament](https://filamentphp.com/docs)

