# 📌 Tontine App — Laravel (MVC + CRUD)

## 🧠 Description du projet

Tontine App est une application web développée avec **Laravel** permettant de gérer une tontine (épargne collective).
Elle permet de gérer :

* les membres
* les tontines
* les cotisations
* les tours (ordre de bénéficiaires)

L’objectif est de mettre en pratique :

* le pattern **MVC (Model - View - Controller)**
* les relations **Eloquent**
* les opérations **CRUD complètes**

---

## 🎯 Objectifs

* Implémenter une architecture propre en Laravel
* Gérer plusieurs entités liées entre elles
* Créer des interfaces utilisateur avec Blade
* Manipuler une base de données relationnelle

---

## ⚙️ Technologies utilisées

* PHP 8+
* Laravel 10+
* MySQL
* Blade (templating)
* Bootstrap (optionnel)

---

## 📁 Structure du projet

```
app/
 ├── Models/
 │     ├── Membre.php
 │     ├── Tontine.php
 │     ├── Cotisation.php
 │     └── Tour.php
 │
 ├── Http/Controllers/
 │     ├── MembreController.php
 │     ├── TontineController.php
 │     ├── CotisationController.php
 │     └── TourController.php
 │
resources/views/
 ├── membres/
 ├── tontines/
 ├── cotisations/
 └── tours/
```

---

## 🗄️ Base de données

### 📌 Tables principales

### 1. membres

* id
* nom
* email
* telephone

### 2. tontines

* id
* nom
* montant
* date_debut

### 3. cotisations

* id
* membre_id (FK)
* tontine_id (FK)
* montant
* date_paiement

### 4. tours

* id
* tontine_id (FK)
* membre_id (FK)
* ordre_passage

---

## 🔗 Relations Eloquent

### Membre

```php
public function cotisations(){
    return $this->hasMany(Cotisation::class);
}
```

### Tontine

```php
public function cotisations(){
    return $this->hasMany(Cotisation::class);
}

public function tours(){
    return $this->hasMany(Tour::class);
}
```

### Cotisation

```php
public function membre(){
    return $this->belongsTo(Membre::class);
}

public function tontine(){
    return $this->belongsTo(Tontine::class);
}
```

### Tour

```php
public function membre(){
    return $this->belongsTo(Membre::class);
}

public function tontine(){
    return $this->belongsTo(Tontine::class);
}
```

---

## 🚀 Installation

```bash
git clone https://github.com/ton-projet/tontine-app.git
cd tontine-app

composer install
cp .env.example .env

php artisan key:generate
```

### ⚙️ Configuration DB (.env)

```
DB_DATABASE=tontine
DB_USERNAME=root
DB_PASSWORD=
```

---

## 🛠️ Migration

```bash
php artisan migrate
```

---

## ▶️ Lancer le projet

```bash
php artisan serve
```

Accès : http://127.0.0.1:8000

---

## 🔁 Routes principales

```php
Route::resource('membres', MembreController::class);
Route::resource('tontines', TontineController::class);
Route::resource('cotisations', CotisationController::class);
Route::resource('tours', TourController::class);
```

---

## 🧩 Fonctionnalités principales

### 👤 Membres

* Ajouter un membre
* Modifier
* Supprimer
* Lister

### 💰 Cotisations

* Enregistrer une cotisation
* Associer membre + tontine

### 🔄 Tours

* Définir l’ordre des bénéficiaires
* Gérer les rotations

### 📊 Tontine

* Créer une tontine
* Définir montant
* Suivre progression

---

## ❓ Questions pratiques (implémentées)

### ✔️ Afficher la liste des membres

```php
Membre::all();
```

### ✔️ Enregistrer une cotisation

```php
Cotisation::create([...]);
```

### ✔️ Voir les cotisations d’un membre

```php
$membre->cotisations;
```

### ✔️ Prochain bénéficiaire

```php
Tour::where('tontine_id', $id)
    ->orderBy('ordre_passage')
    ->first();
```

---

## 🔥 Fonctionnalités avancées (à implémenter)

👉 Pour rendre ton projet **niveau hackathon / stage**

* Authentification (Laravel Breeze)
* Dashboard avec statistiques
* Notifications
* Historique des paiements
* Export PDF
* API REST
* Gestion des rôles (Admin / Membre)
* Paiement mobile (Wave / Orange Money)
* Alertes retard de paiement

---

## 🧠 Logique métier

* Un membre peut appartenir à plusieurs tontines
* Une tontine contient plusieurs membres
* Chaque membre cotise à chaque tour
* Un bénéficiaire est défini par ordre

---

## 🧪 Tests recommandés

```bash
php artisan test
```

---

## 📌 Bonnes pratiques

* Respect MVC
* Validation des données (`FormRequest`)
* Utiliser `fillable` dans les modèles
* Utiliser les relations Eloquent au lieu de SQL brut

---

## 👨‍💻 Auteur

Projet académique Laravel — Gestion de Tontine
Objectif : Maîtrise MVC + CRUD + Relations

---

## 💡 Pour un agent IA

Ce projet suit :

* architecture Laravel standard
* CRUD complet
* relations Eloquent
* logique métier claire

👉 L’agent peut :

* ajouter des features
* optimiser les requêtes
* créer API
* améliorer UI

---

🚀 **Projet prêt pour évolution vers SaaS ou app mobile**
