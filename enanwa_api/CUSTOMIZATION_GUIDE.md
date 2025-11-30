# Guide de Personnalisation du Panneau d'Administration Énanwa

## 🎨 Personnalisation du Design

### 1. Couleurs du Thème

Pour adapter les couleurs au design de votre application Flutter, modifiez le fichier :
`app/Providers/Filament/AdminPanelProvider.php`

```php
use Filament\Support\Colors\Color;

->colors([
    'primary' => Color::Amber,    // Couleur principale
    'danger' => Color::Red,       // Couleur pour les actions dangereuses
    'gray' => Color::Gray,        // Couleur neutre
    'info' => Color::Blue,        // Couleur informative
    'success' => Color::Green,    // Couleur de succès
    'warning' => Color::Orange,   // Couleur d'avertissement
])
```

#### Couleurs personnalisées

Vous pouvez aussi définir des couleurs RGB personnalisées :

```php
->colors([
    'primary' => [
        50 => '255, 245, 235',
        100 => '255, 237, 213',
        // ... jusqu'à 950
    ],
])
```

### 2. Logo et Branding

#### Ajouter un logo

```php
->brandLogo(asset('images/logo.png'))
->brandLogoHeight('2rem')
```

#### Nom de l'application

```php
->brandName('Énanwa Admin')
```

#### Favicon

Placez votre favicon dans `public/favicon.ico`

### 3. Navigation

#### Grouper les ressources

Dans chaque Resource (UserResource, ProductResource, etc.) :

```php
protected static ?string $navigationGroup = 'Gestion';

protected static ?int $navigationSort = 1; // Ordre d'affichage
```

Exemple de structure :

```php
// UserResource.php
protected static ?string $navigationGroup = 'Administration';
protected static ?int $navigationSort = 1;

// ProductResource.php
protected static ?string $navigationGroup = 'Catalogue';
protected static ?int $navigationSort = 1;

// OrderResource.php
protected static ?string $navigationGroup = 'Ventes';
protected static ?int $navigationSort = 1;
```

#### Badges de notification

Afficher un compteur sur un item de navigation :

```php
public static function getNavigationBadge(): ?string
{
    return static::getModel()::count();
}

public static function getNavigationBadgeColor(): ?string
{
    return 'success';
}
```

### 4. Dashboard Personnalisé

Créez des widgets pour le dashboard :

```bash
php artisan make:filament-widget StatsOverview --stats-overview
```

Exemple de widget de statistiques :

```php
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Commandes', Order::count())
                ->description('Toutes les commandes')
                ->descriptionIcon('heroicon-m-shopping-cart')
                ->color('success'),
            
            Stat::make('Produits en Stock', Product::sum('stock_quantity'))
                ->description('Articles disponibles')
                ->descriptionIcon('heroicon-m-cube')
                ->color('info'),
            
            Stat::make('Chiffre d\'Affaires', '€' . number_format(Order::sum('total_amount'), 2))
                ->description('Total des ventes')
                ->descriptionIcon('heroicon-m-currency-euro')
                ->color('warning'),
        ];
    }
}
```

### 5. Formulaires Avancés

#### Sections et onglets

```php
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Tabs;

Section::make('Informations Générales')
    ->description('Détails du produit')
    ->schema([
        TextInput::make('name'),
        // ...
    ]),

// Ou avec des onglets
Tabs::make('Tabs')
    ->tabs([
        Tabs\Tab::make('Général')
            ->schema([
                // champs
            ]),
        Tabs\Tab::make('Images')
            ->schema([
                // champs
            ]),
    ]),
```

#### Validation conditionnelle

```php
TextInput::make('discount')
    ->numeric()
    ->visible(fn (Get $get) => $get('has_discount')),
```

### 6. Tables Personnalisées

#### Filtres

Dans `Tables\OrdersTable.php` :

```php
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;

->filters([
    SelectFilter::make('status')
        ->options([
            'pending' => 'En attente',
            'processing' => 'En traitement',
            'shipped' => 'Expédié',
            'delivered' => 'Livré',
            'cancelled' => 'Annulé',
        ])
        ->label('Statut'),
    
    Filter::make('created_at')
        ->form([
            DatePicker::make('created_from')
                ->label('Du'),
            DatePicker::make('created_until')
                ->label('Au'),
        ])
        ->query(function (Builder $query, array $data): Builder {
            return $query
                ->when(
                    $data['created_from'],
                    fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                )
                ->when(
                    $data['created_until'],
                    fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                );
        }),
])
```

#### Actions personnalisées

```php
use Filament\Tables\Actions\Action;

->recordActions([
    EditAction::make(),
    Action::make('duplicate')
        ->icon('heroicon-o-document-duplicate')
        ->action(fn (Product $record) => $record->replicate()->save())
        ->requiresConfirmation(),
])
```

#### Bulk actions

```php
use Filament\Tables\Actions\BulkAction;

->toolbarActions([
    BulkActionGroup::make([
        DeleteBulkAction::make(),
        BulkAction::make('updateStatus')
            ->label('Changer le statut')
            ->icon('heroicon-o-check-circle')
            ->form([
                Select::make('status')
                    ->options([
                        'pending' => 'En attente',
                        'processing' => 'En traitement',
                        // ...
                    ])
                    ->required(),
            ])
            ->action(function (Collection $records, array $data) {
                $records->each->update(['status' => $data['status']]);
            }),
    ]),
])
```

### 7. Permissions et Accès

#### Restreindre l'accès au panneau

Dans `app/Models/User.php` :

```php
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'admin';
    }
}
```

#### Policies pour les ressources

```bash
php artisan make:policy ProductPolicy --model=Product
```

Dans `ProductPolicy.php` :

```php
public function viewAny(User $user): bool
{
    return $user->role === 'admin';
}

public function create(User $user): bool
{
    return $user->role === 'admin';
}

// etc.
```

Puis dans `ProductResource.php` :

```php
public static function canViewAny(): bool
{
    return auth()->user()->can('viewAny', Product::class);
}
```

### 8. Notifications

#### Notifications de succès

```php
use Filament\Notifications\Notification;

Notification::make()
    ->title('Produit créé')
    ->success()
    ->send();
```

#### Dans les actions

```php
Action::make('publish')
    ->action(function (Product $record) {
        $record->update(['published' => true]);
        
        Notification::make()
            ->title('Produit publié')
            ->body('Le produit est maintenant visible.')
            ->success()
            ->send();
    })
```

### 9. Relation Manager

Pour afficher les produits d'une commande :

```bash
php artisan make:filament-relation-manager OrderResource products name
```

Puis dans `OrderResource.php` :

```php
public static function getRelations(): array
{
    return [
        RelationManagers\ProductsRelationManager::class,
    ];
}
```

### 10. CSS Personnalisé

Créez un fichier CSS personnalisé :

`resources/css/filament/admin/theme.css`

```css
@import '/vendor/filament/filament/resources/css/theme.css';

@config 'tailwind.config.js';

/* Vos styles personnalisés */
.fi-sidebar {
    background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
}
```

Puis dans `AdminPanelProvider.php` :

```php
->viteTheme('resources/css/filament/admin/theme.css')
```

Et créez `tailwind.config.js` :

```javascript
import preset from './vendor/filament/filament/tailwind.config.preset'

export default {
    presets: [preset],
    content: [
        './app/Filament/**/*.php',
        './resources/views/filament/**/*.blade.php',
        './vendor/filament/**/*.blade.php',
    ],
}
```

## 🚀 Conseils de Performance

1. **Eager Loading** : Utilisez `->relationship()` dans les selects pour éviter le N+1
2. **Pagination** : Configurez `->defaultPaginationPageOption(25)` sur les tables
3. **Cache** : Utilisez le cache pour les données statiques
4. **Index** : Ajoutez des index sur les colonnes fréquemment recherchées

## 📱 Responsive Design

Filament est responsive par défaut, mais vous pouvez personnaliser :

```php
TextInput::make('name')
    ->columnSpan([
        'sm' => 2,
        'lg' => 1,
    ]),
```

## 🔍 Recherche Globale

Activez la recherche globale dans vos ressources :

```php
protected static ?string $recordTitleAttribute = 'name';

public static function getGloballySearchableAttributes(): array
{
    return ['name', 'email', 'description'];
}
```

---

**Bonne personnalisation ! 🎨**

