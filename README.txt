========================================
SYSTÈME DE FACTURATION - README.txt
Université Protestante au Congo
Faculté de Sciences Informatiques
========================================

DESCRIPTION
-----------
Système de facturation web basé sur PHP procédural avec :
- Lecture de codes-barres via caméra
- Enregistrement de produits
- Gestion de factures
- Contrôle d'accès par rôles (RBAC)
- Persistance des données par fichiers JSON
- Rapports journaliers et mensuels

PRÉREQUIS
---------
- PHP 7.4 ou supérieur
- Un serveur web (Apache, Nginx, etc.)
- Laragon ou un serveur de développement PHP
- Un navigateur web moderne (Chrome, Firefox, Edge)
- LibreBarcode ou Quagga JS (bibliothèques JavaScript)

STRUCTURE DU PROJET
-------------------
facturation/
├── config/              Paramètres de configuration
├── auth/               Gestion d'authentification et sessions
├── modules/            Modules fonctionnels
│   ├── produits/      Gestion des produits
│   ├── facturation/   Module de facturation
│   └── admin/         Gestion administrative
├── data/              Fichiers JSON (données persistantes)
├── includes/          Fonctions PHP réutilisables
├── assets/
│   ├── css/           Feuilles de style
│   └── js/            JavaScript (scanner, UI)
├── rapports/          Génération des rapports
└── index.php          Accueil/Tableau de bord

INSTALLATION
------------

1. Placer le projet dans le dossier web du serveur
   Exemple (Laragon): C:\laragon\www\

2. Accéder à l'URL:
   http://localhost/mk.php
   ou
   http://127.0.0.1/mk.php

3. Connexion par défaut:
   Identifiant: admin.system
   Mot de passe: Admin@2026

UTILISATION
-----------

1. CONNEXION
   - Accédez à la page de connexion
   - Entrez vos identifiants (format: prenom.nom)
   - Vous accédez au tableau de bord selon votre rôle

2. ENREGISTREMENT DES PRODUITS (Manager/Super Admin)
   - Menu: Enregistrer Produit
   - Remplissez le formulaire avec les détails du produit
   - Le système génère un numéro unique de code-barres

3. CRÉATION D'UNE FACTURE (Tous les rôles)
   - Menu: Nouvelle Facture
   - Scannez les codes-barres des produits
   - Entrez les quantités
   - Validez la facture
   - Le système calcule automatiquement les totaux

4. GESTION DES COMPTES (Super Admin)
   - Menu: Gestion Comptes
   - Créer, consulter, ou supprimer des comptes
   - Assigner les rôles appropriés

5. RAPPORTS
   - Menu: Rapports
   - Consultez les ventes journalières ou mensuelles
   - Données de chiffre d'affaires

RÔLES ET PERMISSIONS
--------------------

CAISSIER
- Scanner codes-barres
- Créer et consulter factures

MANAGER
- Toutes les permissions du Caissier +
- Enregistrer produits
- Modifier le stock
- Consulter rapports

SUPER ADMINISTRATEUR
- Toutes les permissions du Manager +
- Créer/supprimer comptes utilisateurs

FORMAT DES FICHIERS DE DONNÉES
------------------------------

Les données sont stockées en JSON dans le dossier /data/ :

1. utilisateurs.json
   Contient les comptes utilisateurs avec mots de passe hachés

2. produits.json
   Contient le catalogue des produits avec stock

3. factures.json
   Contient toutes les factures validées

SÉCURITÉ
--------

- Mots de passe hachés avec bcrypt
- Sessions PHP avec timeout de 1 heure
- Validation côté serveur de toutes les données
- Contrôle d'accès basé sur les rôles
- Fichiers données non accessibles directement

TROUBLESHOOTING
---------------

Q: J'obtiens une erreur de permission sur les fichiers JSON
R: Assurez-vous que le serveur web a les droits d'écriture
   sur le dossier /data/

Q: La page de connexion ne s'affiche pas
R: Vérifiez que PHP est correctement configuré et que
   la bibliothèque mbstring est activée

Q: Les codes-barres ne se scannent pas
R: Installez la bibliothèque QuaggaJS via CDN
   ou téléchargez-la localement

Q: Ma session expire trop rapidement
R: Modifiez SESSION_TIMEOUT dans config/config.php
   (valeur en secondes)

AMÉLIORATIONS FUTURES
---------------------
- Intégration d'une vraie base de données
- Export des factures en PDF
- Notification par email
- Interface mobile optimisée
- Synchronisation multi-utilisateurs

SUPPORT
-------
Pour toute question, consultez le rapport technique
fourni avec le projet ou contactez:
programmationwebphp@gmail.com

========================================
Bonne utilisation!
========================================
