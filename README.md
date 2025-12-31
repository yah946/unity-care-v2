# Unity Care Clinic – Backoffice V2

## 📌 L'idée principale

Suite au succès des versions précédentes de **Unity Care Clinic**, cette version **V2** vise à étendre les fonctionnalités du backoffice afin de couvrir l’ensemble du parcours patient :
- prise de rendez-vous
- consultations médicales
- prescriptions et gestion des médicaments

Cette version introduit un **système d’authentification sécurisé**, un **contrôle d’accès basé sur les rôles (RBAC)** et un renforcement global de la **sécurité web**, tout en consolidant l’architecture orientée objet existante.

---

## 🎯 Objectifs principaux

- Implémenter un système d’authentification web basé sur `$_SESSION`
- Mettre en place un contrôle d’accès par rôles (Admin, Doctor, Patient)
- Gérer les rendez-vous médicaux
- Gérer les prescriptions et les médicaments
- Sécuriser l’application contre XSS, CSRF et SQL Injection
- Enrichir les statistiques du dashboard
- Consolider l’architecture OOP existante
- Système de réservation intelligent
- Router et Controllers

---

## 👥 Types d’utilisateurs

```
User (abstraite)
├── Admin
├── Doctor
└── Patient
```

Chaque utilisateur possède:
- email
- username
- mot de passe (hashé)

Connexion via email et mot de passe.

---

## 🔐 Authentification & Sessions

- Gestion des sessions avec `$_SESSION`
- Vérification de l’authentification sur les pages protégées
- Vérification du rôle utilisateur (RBAC)
- Déconnexion sécurisée

---

## 🛂 Rôles and Permissions

| Fonctionnalité | Admin | Doctor | Patient |
|----------------|-------|--------|---------|
| Gérer les départements | ✓ | ✗ | ✗ |
| Gérer les médecins | ✓ | ✗ | ✗ |
| Gérer les patients | ✓ | Lecture | ✗ |
| Gérer les médicaments | ✓ | ✗ | ✗ |
| Voir tous les rendez-vous | ✓ | ✗ | ✗ |
| Voir ses rendez-vous | ✓ | ✓ | ✓ |
| Créer un rendez-vous | ✓ | ✓ | ✓ |
| Annuler un rendez-vous | ✓ | ✓ (les siens) | ✓ (les siens) |
| Créer une prescription | ✗ | ✓ | ✗ |
| Voir les prescriptions | ✗ | ✓ | ✓ |
| Voir les statistiques | ✓ | ✓ (limitées) | ✗ |

---

## 📅 Gestion des rendez-vous

### Classe `Appointment`

Un rendez-vous contient :
- Date
- Heure
- Médecin
- Patient
- Motif
- Statut (`scheduled`, `done`, `cancelled`)

Fonctionnalités CRUD complètes.

---

## 💊 Gestion des prescriptions

### Classes
- `Medication`
- `Prescription`

Une prescription associe un médecin, un patient et un médicament avec des instructions de dosage.

---

## 🔒 Sécurité Web

- Protection XSS (échappement des sorties)
- Protection SQL Injection (PDO + requêtes préparées)
- Protection CSRF (token sur les formulaires)
- Hashage des mots de passe avec `password_hash()`
- Vérification avec `password_verify()`

---

## 📊 Statistiques

- Rendez-vous par statut
- Rendez-vous par médecin
- Évolution mensuelle
- Médicaments les plus prescrits

---

## ⚙️ Fonctionnalité future

### Réservation intelligente
- Créneaux disponibles uniquement
- Horaires : 09:00 – 17:00
- Créneaux de 30 minutes
- Mise à jour dynamique via AJAX

### Router / Controllers
- Routing simple
- Séparation logique métier / affichage

---

## 🛠️ Technologies

- PHP (POO)
- PDO / MySQL
- HTML / CSS
- Sessions PHP
