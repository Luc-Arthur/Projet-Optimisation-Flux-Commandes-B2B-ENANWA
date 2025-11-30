# 📧 Configuration Email avec Mailtrap

## 🔧 Étape 1 : Configuration de Mailtrap

### 1. Créez un compte Mailtrap

-   Allez sur https://mailtrap.io
-   Créez un compte gratuit
-   Connectez-vous à votre tableau de bord

### 2. Récupérez vos identifiants SMTP

-   Dans votre tableau de bord Mailtrap
-   Cliquez sur votre inbox
-   Allez dans l'onglet **"SMTP Settings"**
-   Sélectionnez **"Laravel 9+"** dans le menu déroulant
-   Copiez les credentials

### 3. Configurez le fichier .env

Ouvrez votre fichier `.env` dans `C:\Users\lawal\enanwa_api\` et ajoutez/modifiez ces lignes :

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=votre_username_mailtrap
MAIL_PASSWORD=votre_password_mailtrap
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="noreply@enanwa.com"
MAIL_FROM_NAME="Énanwa"
```

**⚠️ IMPORTANT** : Remplacez `votre_username_mailtrap` et `votre_password_mailtrap` par vos vraies credentials Mailtrap !

## 🧪 Étape 2 : Tester l'envoi d'email

### Test manuel avec Tinker

Ouvrez un terminal et exécutez :

```bash
cd C:\Users\lawal\enanwa_api
php artisan tinker
```

Puis dans Tinker :

```php
use App\Mail\WelcomeMail;
use Illuminate\Support\Facades\Mail;

Mail::to('test@example.com')->send(new WelcomeMail('Test User'));
```

Si tout fonctionne, vous devriez voir l'email dans votre inbox Mailtrap !

### Vérifier les logs Laravel

Les logs sont dans : `C:\Users\lawal\enanwa_api\storage\logs\laravel.log`

Recherchez les lignes avec :

-   `📥 Requête d'inscription reçue`
-   `✅ Utilisateur créé avec succès`
-   `📧 Tentative d'envoi d'email`
-   `✅ Email envoyé avec succès`

## 🚀 Étape 3 : Tester avec Flutter

1. **Démarrez le serveur Laravel** :

```bash
cd C:\Users\lawal\enanwa_api
php artisan serve
```

2. **Lancez l'app Flutter** :

```bash
cd C:\Users\lawal\enanwa_app
flutter run
```

3. **Créez un compte** depuis l'app
4. **Vérifiez Mailtrap** - l'email devrait apparaître !

## 🔍 Dépannage

### L'email n'arrive pas dans Mailtrap ?

**1. Vérifiez que le serveur Laravel tourne**

```bash
php artisan serve
```

**2. Vérifiez les logs Laravel**

```bash
tail -f storage/logs/laravel.log
```

**3. Testez la connexion SMTP**

```bash
php artisan tinker
```

```php
config('mail.mailers.smtp.host')  // Doit afficher: sandbox.smtp.mailtrap.io
config('mail.mailers.smtp.username')  // Doit afficher votre username
```

**4. Vérifiez que cache est vidé**

```bash
php artisan config:clear
php artisan cache:clear
```

### Erreur "Connection refused" ?

-   Vérifiez votre pare-feu Windows
-   Vérifiez que les credentials Mailtrap sont corrects
-   Essayez le port 25 ou 465 si 2525 ne fonctionne pas

### L'app Flutter ne se connecte pas à Laravel ?

**Pour Windows/Chrome** : Utilisez `http://127.0.0.1:8000/api/register`

**Pour émulateur Android** : Utilisez `http://10.0.2.2:8000/api/register`

**Pour appareil physique** : Utilisez l'IP de votre PC (ex: `http://192.168.1.XX:8000/api/register`)

## ✅ Checklist finale

-   [ ] Compte Mailtrap créé
-   [ ] Credentials ajoutés dans `.env`
-   [ ] Test Tinker réussi
-   [ ] Serveur Laravel démarré
-   [ ] App Flutter lancée
-   [ ] Inscription testée
-   [ ] Email reçu dans Mailtrap

## 📝 Notes

-   Les emails en mode `log` sont sauvegardés dans `storage/logs/laravel.log`
-   En production, remplacez Mailtrap par un vrai service SMTP (SendGrid, Amazon SES, etc.)
-   N'oubliez pas de commiter `.env.example` mais JAMAIS `.env` (qui contient vos secrets)

