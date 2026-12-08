# Passion-hub
Plateforme web de vente et de catalogue de voitures et camions développée en PHP et MySQL (Projet de 1re année).

# Passion Hub 🚗🚚

**Passion Hub** est une plateforme web de vente et de présentation de voitures et de camions développée en PHP et MySQL dans le cadre d'un projet de 1re année.

---

## ✨ Fonctionnalités

* **Page d'accueil (`index.php`) :** Présentation de la plateforme et mise en avant des véhicules.
* **Catalogue complet (`catalog.php`) :** Consultation des voitures et camions disponibles à la vente.
* **Espace utilisateur (`auth.php`, `dashboard.php`, `logout.php`) :** Inscription, connexion sécurisée, gestion de session et accès au tableau de bord.
* **Publication & Médias (`upload.php`, `traitement_post.php`) :** Ajout d'annonces et téléversement de photos de véhicules dans le dossier `uploads/`.
* **Page de contact (`contact.php`) :** Formulaire pour contacter l'équipe du site.

---

## 🛠️ Stack technique

* **Back-end :** PHP
* **Base de données :** MySQL
* **Front-end :** HTML5, CSS3, JavaScript (dossier `assets/`)
* **Architecture :** Modulaire avec séparation des composants (`includes/`), de la configuration (`config/`) et des médias (`uploads/`).

---

## 📁 Structure du projet

```text
passion-hub/
├── assets/               # Fichiers CSS, JS et images statiques
├── config/               # Fichiers de connexion à la base de données
├── includes/             # Composants réutilisables (header, footer, navbar...)
├── uploads/              # Images des véhicules ajoutées par les utilisateurs
├── auth.php              # Gestion de la connexion et de l'inscription
├── catalog.php           # Catalogue des voitures et camions
├── contact.php           # Page de contact
├── dashboard.php         # Tableau de bord utilisateur
├── full_option(1).sql    # Script d'export de la base de données MySQL
├── index.php             # Page d'accueil
├── logout.php            # Déconnexion de la session
├── traitement_post.php   # Traitement des formulaires
└── upload.php            # Gestion de l'envoi de fichiers/annonces
```

---

## 🚀 Installation en local

1. **Cloner le dépôt** dans le dossier racine de ton serveur local (`htdocs` pour XAMPP, `www` pour WAMP/Laragon) :
   ```bash
   git clone https://github.com
   ```

2. **Importer la base de données :**
   * Ouvre **phpMyAdmin** (`http://localhost/phpmyadmin`).
   * Crée une nouvelle base de données (ex: `passion_hub`).
   * Importe le fichier `full_option(1).sql` situé à la racine du projet.

3. **Configurer la connexion MySQL :**
   * Ouvre le fichier de configuration situé dans le dossier `config/`.
   * Renseigne tes identifiants locaux (`host`, `dbname`, `user`, `password`).

4. **Lancer le projet :**
   * Démarre Apache et MySQL.
   * Accède au site via `http://localhost/passion-hub/`.

---

## 🎓 Contexte du projet

Projet académique réalisé en 1re année d'études supérieures afin de mettre en pratique le développement web dynamique, l'interaction avec une base de données relationnelle et la gestion des sessions utilisateurs en PHP.
