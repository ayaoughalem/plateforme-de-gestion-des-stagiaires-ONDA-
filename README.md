<div align="center">

# 🛫 Gestion des Stagiaires — ONDA

### Application web de gestion des stagiaires et de génération d'attestations de stage

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-5-646CFF?logo=vite&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)

</div>

> Les stages de l'aéroport sont suivis dans un tableau de bord unique : fiches stagiaires, répartition par service, exports et attestation de stage en PDF.

---

## 📌 En bref

L'application remplace le suivi manuel des stagiaires par une interface web protégée par connexion. Un administrateur peut :

- **créer, modifier et supprimer** des fiches stagiaires (identité, CIN, école, dates, photo) ;
- **affecter chaque stagiaire à un service** (Expérience Passagers, SOA, Maintenance, Systèmes d'Information, etc.) ;
- **exporter** la liste en **Excel** ou en **PDF** ;
- **générer l'attestation de stage** d'un stagiaire en PDF, prête à imprimer ;
- gérer son **profil**, son mot de passe et ses notifications.

---

## 🖼️ Aperçu

| Connexion | Tableau de bord |
|---|---|
| ![Connexion](docs/img/login.png) | ![Tableau de bord](docs/img/dashboard.png) |

| Ajout d'un stagiaire | Attestation PDF |
|---|---|
| ![Ajout](docs/img/add-intern.png) | ![Attestation](docs/img/attestation.png) |

---

## ⚙️ Fonctionnalités

| Domaine | Détail |
|---|---|
| **Authentification** | Inscription (avec photo de profil), connexion, déconnexion ; pages du tableau de bord réservées aux utilisateurs connectés |
| **Stagiaires** | Ajout complet et ajout rapide, modification, suppression, liste avec service associé |
| **Services** | Table `services` avec capacité d'accueil ; un service regroupe plusieurs stagiaires |
| **Exports** | Liste des stagiaires en `.xlsx` (Maatwebsite Excel) et en PDF paginé (DOMPDF) |
| **Attestation** | PDF A4 personnalisé avec les informations du stagiaire |
| **Compte** | Modification du profil, du mot de passe et des préférences de notification |
| **Contact** | Formulaire de contact envoyé par e-mail |
| **Aide** | Page d'aide intégrée au tableau de bord |

---

## 🏗️ Architecture

```text
Navigateur ──► Routes (routes/web.php) ──► Contrôleurs ──► Modèles Eloquent ──► MySQL
                                              │
                                              ├── Vues Blade (resources/views)
                                              └── DOMPDF / Excel (attestation, exports)
```

**Modèle de données**

| Table | Champs principaux |
|---|---|
| `users` | `fullname`, `email` (unique), `password`, `image` |
| `services` | `nom`, `capacity` |
| `interns` | `firstName`, `lastName`, `age`, `cin`, `phone`, `address`, `school`, `startDate`, `endDate`, `image`, `service_id` → `services` |

Un service possède plusieurs stagiaires (`Service hasMany Intern`) ; un stagiaire appartient à un service.

---

## 🧰 Technologies

| Composant | Technologie |
|---|---|
| Backend | PHP 8.2, Laravel 11 |
| Base de données | MySQL |
| Vues | Blade, CSS, JavaScript |
| Build front | Vite 5 |
| PDF | `dompdf/dompdf` 3 |
| Excel | `maatwebsite/excel` 3.1 |

---

## 🚀 Installation

**Prérequis :** PHP 8.2+, Composer, MySQL, Node.js.

```bash
git clone https://github.com/ayaoughalem/APPLICATION_WEB_DE_GESTION_DES_STAGIAIRES.git
cd APPLICATION_WEB_DE_GESTION_DES_STAGIAIRES/suninternship

composer install
cp .env.example .env
php artisan key:generate
```

Crée une base MySQL `gestions_stagiaires`, vérifie `DB_USERNAME` et `DB_PASSWORD` dans `.env`, puis :

```bash
php artisan migrate
php artisan db:seed --class=ServiceSeeder   # charge la liste des services
npm install && npm run build
php artisan serve                            # http://127.0.0.1:8000
```

Crée ton compte administrateur depuis la page **Inscription**.

---

## 📁 Structure

```text
suninternship/
├── app/
│   ├── Http/Controllers/    # InternController, LoginController, RegisterController, UserController
│   └── Models/              # Intern, Service, User
├── database/
│   ├── migrations/          # users, interns, services, capacité, clé étrangère
│   └── seeders/             # ServiceSeeder (liste des services)
├── resources/views/
│   ├── pages/ · contents/   # pages publiques et tableau de bord
│   ├── interns/             # modèles PDF : attestation, export
│   └── partials/            # barre de navigation, menu latéral, pied de page
├── routes/web.php
└── public/                  # images, CSS, JS
```

---

## ⚠️ Limites connues

- Le seeder `InternSeeder` contient des données de démonstration qui ne correspondent plus au schéma actuel (champ `sector`, pas de service) : ne lance que `ServiceSeeder`.
- Application **mono-rôle** : tout utilisateur inscrit a accès au tableau de bord. Pas de gestion de rôles ni de validation des comptes.
- L'adresse de réception du formulaire de contact est écrite en dur dans `routes/web.php`.
- Pas de tests automatisés au-delà de ceux fournis par défaut par Laravel.

---

## 🔭 Perspectives

- Rôles (administrateur, responsable de service) et validation des inscriptions.
- Recherche, filtres et pagination sur la liste des stagiaires.
- Statistiques : stagiaires par service, taux de remplissage selon la capacité.
- Adresse de contact et paramètres d'envoi d'e-mail dans `.env`.

---

## 👥 Auteurs et crédits

Projet réalisé par **Aya Boughalem**, étudiante en 5ᵉ année Data & AI Engineering à l'EMSI Marrakech.
<!-- Ajoute ici les autres membres de l'équipe -->

Ce projet part de la base **SunIntern** d'Ossama Ettaqafi, publiée sous licence MIT (voir [LICENSE](LICENSE)). <!-- Précise ici ce que tu as développé toi-même : services, attestation, exports, etc. -->

---

## 📜 Licence

[MIT](LICENSE)
