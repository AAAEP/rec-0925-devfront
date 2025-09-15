# Test technique — Dev Front

## Description du projet

Ce projet est la réalisation d'un test technique consistant à reproduire fidèlement une interface fournie via Adobe XD, au pixel près, en utilisant uniquement HTML et Tailwind CSS.

## Objectifs

-   Reproduction fidèle de l'interface fournie (Adobe XD) au pixel près
-   Harmonisation visuelle en cas d'incohérences (alignements, hiérarchie visuelle, rythme vertical)
-   Documentation des arbitrages de design dans le README

## Installation et lancement

### Prérequis

-   PHP >= 8.1
-   Composer
-   Node.js >= 16
-   npm ou yarn

### Instructions de lancement

1. Cloner le repository

```bash
git clone https://github.com/nativelbk/rec-0925-devfront.git
cd rec-0925-devfront
```

2. Installer les dépendances PHP

```bash
composer install
```

3. Installer les dépendances Node.js

```bash
npm install
# ou
yarn install
```

4. Copier le fichier d'environnement

```bash
cp .env.example .env
```

5. Générer la clé d'application Laravel

```bash
php artisan key:generate
```

6. Compiler les assets (développement)

```bash
npm run dev
# ou pour la production
npm run build
```

7. Lancer le serveur de développement

```bash
php artisan serve
```

8. Ouvrir dans le navigateur

```
http://localhost:8000
```

## Routing personnalisé

Les URL suivent le format requis :

-   `/bakoize-completez-votre-reservation`
-   `/bakoize-paiement`

## Notes de design

### Incohérences visuelles

#### 1. Ajout d'icônes sur tous les boutons pour uniformiser les cartes dans "Complétez votre réservation"

**Problème :** Manque de cohérence visuelle entre les différents éléments de navigation  
**Solution adoptée :** Ajout d'icônes appropriées à chaque bouton pour créer une hiérarchie visuelle claire  
**Justification :** Améliore l'expérience utilisateur et la lisibilité de l'interface

#### 2. Modification du header pour qu'il soit visuellement attrayant

**Problème :** Header original peu engageant visuellement  
**Solution adoptée :** Restructuration du header avec une meilleure hiérarchie des informations  
**Justification :** Première impression importante pour l'utilisateur

#### 3. Ajustement de la position du "Récapitulatif de votre test psychotechnique" sur la page `/bakoize-paiement` lors du défilement

**Problème :** Positionnement inadéquat du récapitulatif lors du scroll  
**Solution adoptée :** Repositionnement dynamique pour maintenir la visibilité des informations importantes  
**Justification :** Améliore l'ergonomie et l'accessibilité de l'information

### Adaptations responsives

**Note :** Les maquettes étant fournies pour desktop, les adaptations mobile ont été réalisées en respectant :

-   Les principes de design mobile-first
-   La hiérarchie visuelle établie
-   L'accessibilité et l'ergonomie

## Scripts disponibles

```bash
# Développement
npm run dev          # Lance Vite en mode développement
php artisan serve    # Lance le serveur Laravel

# Production
npm run build        # Compile les assets pour la production

# Tests (si implémentés)
php artisan test     # Lance les tests PHP
npm run test         # Lance les tests JavaScript
```

## Temps passé

**Temps total estimé :** 10 heures

## Captures d'écran comparatives

### Page de réservation

| Maquette                      | Implémentation                      |
| ----------------------------- | ----------------------------------- |
| ![Maquette](images/comp1.png) | ![Implementation](images/comp2.png) |

### Page de paiement

| Maquette                     | Implémentation                     |
| ---------------------------- | ---------------------------------- |
| ![Maquette](images/pay1.png) | ![Implementation](images/pay2.png) |
