<div align="center">

# 🛫 Gestion des Stagiaires — ONDA

### Application web de suivi des stagiaires et de génération d'attestations de stage

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-5-646CFF?logo=vite&logoColor=white)
![DOMPDF](https://img.shields.io/badge/PDF-DOMPDF-red)
![License](https://img.shields.io/badge/License-MIT-green)

</div>

---

## 📌 En bref

Cette application remplace le suivi manuel des stagiaires d'un aéroport par une **interface web sécurisée par connexion**. Elle centralise les fiches, les affecte aux services et produit les documents officiels en un clic.

| 🎯 Problème | ✅ Solution |
|---|---|
| Fiches de stagiaires éparpillées (papier, tableurs) | Une base MySQL unique et un tableau de bord |
| Attestations de stage rédigées à la main | Attestation **PDF A4** générée automatiquement |
| Pas de vue par service | Chaque stagiaire est rattaché à un **service** avec une capacité d'accueil |
| Rapports demandés par la direction | Export de la liste en **Excel** et en **PDF** |

---

## 📑 Sommaire

[Fonctionnalités](#-fonctionnalités) · [Parcours utilisateur](#-parcours-utilisateur) · [Architecture](#-architecture) · [Modèle de données](#-modèle-de-données) · [Technologies](#-technologies) · [Installation](#-installation) · [Structure](#-structure-du-dépôt) · [Routes](#-principales-routes) · [Limites](#-limites-connues) · [Perspectives](#-perspectives) · [Crédits](#-auteurs-et-crédits)

---

## ⚙️ Fonctionnalités

| Domaine | Ce que l'application fait |
|---|---|
| 🔐 **Authentification** | Inscription avec photo de profil, connexion, déconnexion. Le tableau de bord est réservé aux utilisateurs connectés |
| 👤 **Stagiaires** | Ajout complet ou rapide, modification, suppression, liste avec le service associé |
| 🏢 **Services** | Une quinzaine de services de l'aéroport (Expérience Passagers, SOA, Maintenance, Systèmes d'Information, Marketing, Sûreté…), chacun avec une capacité |
| 📊 **Exports** | Liste des stagiaires en `.xlsx` (Maatwebsite Excel) et en PDF paginé (DOMPDF) |
| 🧾 **Attestation** | PDF A4 personnalisé avec les informations du stagiaire, ouvert directement dans le navigateur |
| 🙍 **Compte** | Modification du profil et du mot de passe, préférences de notification |
| ✉️ **Contact** | Formulaire de contact envoyé par e-mail |
| ❓ **Aide** | Page d'aide dans le tableau de bord |

---

## 🧭 Parcours utilisateur

```mermaid
flowchart LR
    A[Accueil] --> B[Inscription]
    A --> C[Connexion]
    B --> D
    C --> D[Tableau de bord]
    D --> E[Ajouter un stagiaire]
    D --> F[Modifier / Supprimer]
    D --> G[Exporter Excel ou PDF]
    D --> H[Générer l'attestation PDF]
    D --> I[Profil et paramètres]
```

---

## 🏗️ Architecture

Application **Laravel 11** suivant le modèle MVC.

```mermaid
flowchart LR
    U[Navigateur] --> R[routes/web.php]
    R --> C[Contrôleurs<br/>Intern · Login · Register · User]
    C --> M[Modèles Eloquent<br/>Intern · Service · User]
    M --> DB[(MySQL)]
    C --> V[Vues Blade]
    C --> P[DOMPDF<br/>attestation · export PDF]
    C --> X[Maatwebsite Excel<br/>export .xlsx]
```

---

## 🗄️ Modèle de données

```mermaid
erDiagram
    SERVICES ||--o{ INTERNS : "accueille"
    SERVICES {
        bigint id PK
        string nom
        int capacity
    }
    INTERNS {
        bigint id PK
        string firstName
        string lastName
        int age
        string cin
        string phone
        string address
        string school
        date startDate
        date endDate
        string image
        bigint service_id FK
    }
    USERS {
        bigint id PK
        string fullname
        string email UK
        string password
        string image
    }
```

Un service accueille plusieurs stagiaires (`Service hasMany Intern`), et chaque stagiaire appartient à un service (`Intern belongsTo Service`).

---

## 🧰 Technologies

| Couche | Technologie |
|---|---|
| Backend | PHP 8.2 · Laravel 11 |
| Base de données | MySQL (migrations Laravel) |
| Vues | Blade · CSS · JavaScript |
| Build front | Vite 5 |
| PDF | `dompdf/dompdf` 3 |
| Excel | `maatwebsite/excel` 3.1 |

---

## 🚀 Installation

**Prérequis :** PHP 8.2+, Composer, MySQL, Node.js.

**1. Récupérer le projet**

```bash
git clone https://github.com/ayaoughalem/plateforme-de-gestion-des-stagiaires-ONDA-.git
cd plateforme-de-gestion-des-stagiaires-ONDA-/suninternship
```

**2. Installer les dépendances et configurer**

```bash
composer install
cp .env.example .env
php artisan key:generate
```

**3. Créer la base**

Crée une base MySQL nommée `gestions_stagiaires`, puis vérifie `DB_USERNAME` et `DB_PASSWORD` dans `.env`.

```bash
php artisan migrate
php artisan db:seed --class=ServiceSeeder    # charge la liste des services
```

**4. Compiler le front et lancer**

```bash
npm install && npm run build
php artisan serve                             # http://127.0.0.1:8000
```

Crée ton compte administrateur depuis la page **Inscription**, puis connecte-toi.

---

## 📁 Structure du dépôt

```text
suninternship/
├── app/
│   ├── Http/Controllers/    InternController · LoginController · RegisterController · UserController
│   └── Models/              Intern · Service · User
├── database/
│   ├── migrations/          users, interns, services, capacité, clé étrangère
│   └── seeders/             ServiceSeeder (liste des services)
├── resources/views/
│   ├── pages/ · contents/   pages publiques et tableau de bord
│   ├── interns/             modèles PDF : attestation, export
│   ├── emails/              e-mail du formulaire de contact
│   └── partials/            navbar, menu latéral, pied de page
├── routes/web.php
└── public/                  images, CSS, JS
```

---

## 🔗 Principales routes

| Méthode | Route | Rôle |
|---|---|---|
| `GET` | `/` | Accueil (redirige vers le tableau de bord si connecté) |
| `GET/POST` | `/login` · `/register` | Connexion et inscription |
| `GET` | `/dashboard/main` | Tableau de bord |
| `GET/POST` | `/dashboard/add-intern` | Formulaire et enregistrement d'un stagiaire |
| `PUT` | `/dashboard/edit-intern/{id}` | Modification d'un stagiaire |
| `DELETE` | `/interns/{id}` | Suppression d'un stagiaire |
| `GET` | `/interns/export/excel` · `/interns/export/pdf` | Exports de la liste |
| `GET` | `/interns/{id}/attestation` | Attestation de stage en PDF |
| `POST` | `/user/update-profile` · `/update-password` · `/update-notifications` | Compte |

---

## ⚠️ Limites connues

- **Seeder de démonstration obsolète :** `InternSeeder` utilise un champ `sector` et aucun service, qui ne correspondent plus au schéma. Lance uniquement `ServiceSeeder`.
- **Un seul rôle :** tout utilisateur inscrit accède au tableau de bord. Pas de gestion de rôles ni de validation des comptes.
- **Adresse de contact en dur** dans `routes/web.php` au lieu d'un paramètre `.env`.
- **Pas de tests automatisés** au-delà de ceux fournis par défaut par Laravel.
- **Pas de recherche ni de pagination** sur la liste des stagiaires.

---

## 🔭 Perspectives

- Rôles (administrateur, responsable de service) et validation des inscriptions.
- Recherche, filtres et pagination sur la liste des stagiaires.
- Statistiques : stagiaires par service, taux de remplissage selon la capacité.
- Adresse de contact et envoi d'e-mails configurés dans `.env`.
- Tests automatisés des contrôleurs.

---

## 👥 Auteurs et crédits

Projet réalisé par **Aya Boughalem**, étudiante en 5ᵉ année Data & AI Engineering à l'EMSI Marrakech.
<!-- Ajoute ici les autres membres de l'équipe -->

Le projet part de la base **SunIntern** d'Ossama Ettaqafi, publiée sous licence MIT (voir [LICENSE](LICENSE)).
<!-- Précise ici ce que tu as développé toi-même : services, attestation, exports, etc. -->

---

## 📜 Licence

Distribué sous licence [MIT](LICENSE).
