# 🏠 ImmoPlus - Plateforme Immobilière

Une plateforme immobilière complète développée avec Laravel 12, offrant une expérience utilisateur moderne et intuitive pour clients, courtiers et administrateurs.

## ✨ Fonctionnalités

### 👥 Système Multi-Rôles
- **Clients** : Recherche, favoris, historique, demandes d'estimation
- **Courtiers** : Gestion complète des propriétés, rapports, profils
- **Administrateurs** : Vue d'ensemble et gestion globale

### 🏢 Gestion des Propriétés
- ✅ CRUD complet (Créer, Lire, Modifier, Supprimer)
- ✅ Upload et gestion d'images multiples
- ✅ Géolocalisation et recherche avancée
- ✅ Statuts dynamiques (Disponible, Vendu, Loué)
- ✅ Types variés (Appartement, Maison, Terrain, Commercial)

### 💰 Système d'Estimation
- ✅ Demandes d'estimation en ligne
- ✅ Formulaires détaillés
- ✅ Suivi des demandes

### 📊 Tableaux de Bord Spécialisés
- ✅ Dashboard client avec recommandations
- ✅ Dashboard courtier avec statistiques
- ✅ Rapports visuels avec Chart.js

### 🌍 International
- ✅ Support multilingue (FR, EN, AR, ES, DE, NL)
- ✅ Interface RTL pour l'arabe
- ✅ Traductions complètes

## 🛠️ Technologies

- **Backend** : Laravel 12.22.1
- **Frontend** : Bootstrap 5.3.0, Blade Templates
- **Base de données** : SQLite (configurable)
- **Images** : Storage Laravel avec liens symboliques
- **Graphiques** : Chart.js
- **Icônes** : Font Awesome 6.0.0

## 🚀 Installation

### Prérequis
- PHP 8.2+
- Composer
- Node.js & NPM

### Étapes d'installation

1. **Cloner le projet**
```bash
git clone https://github.com/votre-username/immoplus.git
cd immoplus
```

2. **Installer les dépendances**
```bash
composer install
npm install
```

3. **Configuration environnement**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Base de données**
```bash
php artisan migrate --seed
```

5. **Lien symbolique pour les images**
```bash
php artisan storage:link
```

6. **Démarrer le serveur**
```bash
php artisan serve --port=8005
```

## 📱 Utilisation

### URLs principales
- 🏠 Accueil : `http://localhost:8005`
- 👤 Espace Client : `http://localhost:8005/login/client`
- 🏢 Espace Courtier : `http://localhost:8005/login/courtier`
- ⚙️ Administration : `http://localhost:8005/login/admin`

## 📁 Structure du Projet

```
app/
├── Http/Controllers/
│   ├── ClientController.php      # Gestion espace client
│   ├── CourtierController.php    # Gestion espace courtier
│   └── EstimationController.php  # Système d'estimation
├── Models/
│   ├── Property.php              # Modèle propriétés
│   ├── PropertyImage.php         # Images des propriétés
│   └── User.php                  # Utilisateurs multi-rôles
resources/views/
├── client/                       # Vues espace client
├── courtier/                     # Vues espace courtier
├── components/                   # Composants réutilisables
└── layouts/                      # Layouts communs
```

## 🔧 Configuration

### Base de données
Le projet utilise SQLite par défaut. Pour changer :
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=immoplus
```

### Multilingue
Langue par défaut : Français
```env
APP_LOCALE=fr
APP_FALLBACK_LOCALE=en
```

## 📄 Licence

Ce projet est sous licence MIT.

---

**Développé avec ❤️ pour la communauté immobilière**
