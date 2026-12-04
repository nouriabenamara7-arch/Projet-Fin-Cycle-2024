# ProxyMed — Recherche de médecins à proximité

> Application web de recherche de professionnels de santé selon leur spécialité et leur localisation géographique.

## Présentation

ProxyMed est un projet de fin d'études de licence en informatique réalisé en binôme à l'Université Mouloud Mammeri de Tizi Ouzou (promotion 2023–2024).

L'objectif est de simplifier la recherche d'un médecin généraliste ou spécialiste en proposant une interface intuitive permettant de filtrer les professionnels selon leur spécialité et leur zone géographique. Le projet couvre l'ensemble de la démarche de génie logiciel, de l'analyse des besoins à la conception UML et à la réalisation d'une application web dynamique.

## Fonctionnalités

| Espace | Fonctionnalités |
| --- | --- |
| Visiteur | Navigation et recherche de médecins par spécialité et localisation (wilaya). |
| Patient | Création de compte, authentification, consultation et modification du profil, changement de mot de passe. |
| Médecin | Préinscription, renseignements professionnels et géographiques, authentification et gestion du profil. |
| Administrateur | Consultation des demandes d'inscription, acceptation ou refus, consultation et suppression des médecins. |

L'application propose des interfaces adaptées aux écrans d'ordinateur et de smartphone.

## Technologies et outils

| Domaine | Technologies |
| --- | --- |
| Front-end | HTML5, CSS3, JavaScript |
| Back-end | PHP |
| Base de données | MySQL, SQL |
| Environnement local | XAMPP, Apache |
| Maquettage et conception | Figma, Draw.io, UML |
| Développement | Visual Studio Code |
| Méthodologie | Unified Process (UP) |

## Architecture et conception

```mermaid
flowchart LR
    A[Visiteurs, patients, médecins, administrateurs] --> B[Interface web HTML / CSS / JavaScript]
    B <--> C[Serveur Apache / PHP]
    C <--> D[(Base de données MySQL)]
```

La démarche de conception s'appuie sur l'identification des acteurs, la spécification des besoins fonctionnels et non fonctionnels, ainsi que sur les diagrammes UML de contexte, de cas d'utilisation, de séquence, de classes, de composants et de déploiement.

Le modèle relationnel repose sur trois tables principales : `admins`, `medecins` et `patients`. Les informations des médecins comprennent notamment leur spécialité, leur localisation et le statut de leur demande d'inscription.

La fiabilité, l'ergonomie, l'adaptabilité des interfaces et la protection des données font partie des exigences de conception.

## Exécution locale — démarche indicative

L'environnement de développement présenté dans le mémoire repose sur XAMPP. Une fois les sources et le schéma SQL disponibles :

1. Installer XAMPP et démarrer Apache ainsi que le service de base de données.
2. Placer les sources de l'application dans le répertoire web local (`htdocs` pour une installation XAMPP classique).
3. Créer la base de données et importer le schéma SQL du projet, s'il est fourni.
4. Renseigner les paramètres locaux de connexion à la base dans la configuration PHP.
5. Ouvrir l'application depuis `http://localhost/` en utilisant le nom du dossier du projet.

Ces étapes sont indicatives : les noms exacts des fichiers, la configuration et les dépendances restent à confirmer à partir du code source.

## Perspectives d'évolution

- Prise de rendez-vous en ligne et affichage des disponibilités en temps réel.
- Recherche géographique par rayon kilométrique.
- Évaluations et commentaires sur les professionnels.
- Interface multilingue et application mobile dédiée.

Ces fonctionnalités sont des pistes d'évolution identifiées dans le mémoire, et non des fonctionnalités déjà implémentées.

## Compétences mobilisées

Développement web full stack · PHP · JavaScript · SQL · Conception de bases de données · Analyse fonctionnelle · Génie logiciel · UML · Maquettage UI · Responsive design · Travail en équipe.

## Documentation et réalisation

Le mémoire de licence présente l'analyse et la conception (chapitre 2), la mise en œuvre et les interfaces desktop/mobile (chapitre 3), ainsi que les perspectives d'évolution (p. 57, pagination du mémoire).

**Auteurs :** Nouria BENAMARA et Samy BOUHADOUN.  
**Cadre académique :** Licence en informatique, Université Mouloud Mammeri de Tizi Ouzou, 2023–2024.

> ProxyMed est un projet académique. Une utilisation en production nécessiterait notamment une validation de la sécurité et de la protection des données. Les droits de diffusion du code et du mémoire doivent être vérifiés avant publication.
