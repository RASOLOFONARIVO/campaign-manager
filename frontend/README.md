# Campaign Manager - Frontend

Une application web pour la gestion de campagnes marketing développée avec Vue 3 et Vite.

## Table des matières

- [Description](#description)
- [Technologies utilisées](#technologies-utilisées)
- [Prérequis](#prérequis)
- [Installation](#installation)
- [Configuration](#configuration)
- [Scripts disponibles](#scripts-disponibles)
- [Structure du projet](#structure-du-projet)
- [Guide de développement](#guide-de-développement)
- [Configuration IDE](#configuration-ide)
- [Contribution](#contribution)

## Description

Campaign Manager est une application frontend permettant la gestion de campagnes marketing. L'interface utilisateur est construite avec Vue 3 et utilise Vite comme outil de développement et de build.

## Technologies utilisées

### Core
- **Vue 3** - Framework JavaScript progressif
- **Vite** - Outil de build et serveur de développement
- **JavaScript/TypeScript** - Langages de programmation
- **CSS3** - Stylisation

### Outils de développement
- **ESLint** - Linting du code
- **Prettier** - Formatage du code (si configuré)

## Prérequis

- **Node.js** ≥ 16.0.0 (recommandé : version LTS)
- **npm** ≥ 7.0.0 ou équivalent (yarn, pnpm)
- **Git** pour le contrôle de version

## Installation

### 1. Cloner le repository
```sh
git clone <repository-url>
cd campaign-manager/frontend
```

### 2. Installer les dépendances
```sh
npm install
```

### 3. Configurer l'environnement (si nécessaire)
```sh
# Copier le fichier d'environnement s'il existe
cp .env.example .env.local
```

## Configuration

### Variables d'environnement

Créer un fichier `.env.local` si nécessaire :

```env
# Configuration de base
VITE_APP_TITLE=Campaign Manager
VITE_API_BASE_URL=http://localhost:3000/api

# Environnement de développement
VITE_DEV_PORT=5173
```

## Scripts disponibles

### Développement
```sh
# Démarrer le serveur de développement
npm run dev
```

### Build
```sh
# Compiler pour la production
npm run build

# Prévisualiser le build de production
npm run preview
```

### Qualité du code
```sh
# Linting (si configuré)
npm run lint

# Formatage (si configuré)
npm run format
```

## Structure du projet

```
frontend/
├── public/                 # Assets statiques
│   ├── favicon.ico        # Icône de l'application
│   └── index.html         # Template HTML principal
├── src/                   # Code source
│   ├── assets/           # Ressources (images, styles, etc.)
│   ├── components/       # Composants Vue réutilisables
│   ├── views/           # Pages/vues de l'application
│   ├── router/          # Configuration du routage (si présent)
│   ├── stores/          # Gestion d'état (si présent)
│   ├── utils/           # Fonctions utilitaires
│   ├── App.vue          # Composant racine
│   └── main.js          # Point d'entrée de l'application
├── .gitignore            # Fichiers ignorés par Git
├── package.json          # Dépendances et scripts
├── README.md            # Ce fichier
└── vite.config.js       # Configuration Vite
```

## Guide de développement

### Conventions de code
- Utiliser la **Composition API** de Vue 3 pour les nouveaux composants
- Nommer les composants en **PascalCase** (ex: `CampaignCard.vue`)
- Utiliser des noms descriptifs pour les variables et fonctions
- Commenter le code complexe

### Structure des composants
```vue
<template>
  <!-- Template du composant -->
</template>

<script setup>
// Logique du composant avec Composition API
</script>

<style scoped>
/* Styles spécifiques au composant */
</style>
```

### Workflow de développement
1. Créer une branche pour chaque fonctionnalité
2. Développer et tester localement
3. Respecter les conventions de code
4. Faire une pull request pour review

### Ajout de nouvelles fonctionnalités

#### Ajouter un nouveau composant
1. Créer le fichier dans `src/components/`
2. Importer et utiliser dans les vues appropriées

#### Ajouter une nouvelle page
1. Créer le composant de vue dans `src/views/`
2. Ajouter la route dans `src/router/` (si le routeur est configuré)

#### Ajouter des styles globaux
1. Créer ou modifier les fichiers dans `src/assets/`
2. Importer dans `src/main.js` ou les composants appropriés

## Configuration IDE

### Visual Studio Code (recommandé)

Extensions recommandées :
- **Vue Language Features (Volar)** - Support Vue 3
- **TypeScript Vue Plugin (Volar)** - Si TypeScript est utilisé
- **ESLint** - Linting
- **Prettier** - Formatage du code

### Configuration VS Code
Créer `.vscode/settings.json` :
```json
{
  "editor.formatOnSave": true,
  "editor.defaultFormatter": "esbenp.prettier-vscode",
  "eslint.validate": ["javascript", "javascriptreact", "vue"]
}
```

Extensions recommandées dans `.vscode/extensions.json` :
```json
{
  "recommendations": [
    "Vue.volar",
    "Vue.vscode-typescript-vue-plugin",
    "esbenp.prettier-vscode",
    "dbaeumer.vscode-eslint"
  ]
}
```

## Dépannage

### Problèmes courants

#### Le serveur de développement ne démarre pas
```sh
# Nettoyer les dépendances
rm -rf node_modules package-lock.json
npm install

# Vérifier la version de Node.js
node --version
```

#### Erreurs de build
```sh
# Vérifier les erreurs dans la console
npm run build

# En mode verbose pour plus de détails
npm run build -- --debug
```

#### Hot reload ne fonctionne pas
- Vérifier que les ports ne sont pas bloqués
- Redémarrer le serveur de développement
- Vérifier la configuration Vite

## Contribution

### Processus de contribution
1. **Fork** le repository
2. **Créer une branche** : `git checkout -b feature/ma-fonctionnalite`
3. **Développer** en respectant les conventions
4. **Tester** localement
5. **Commit** avec des messages clairs
6. **Push** : `git push origin feature/ma-fonctionnalite`
7. **Créer une Pull Request`

### Conventions de commit
Utiliser des messages de commit descriptifs :
```
feat: ajouter composant de création de campagne
fix: corriger le bug d'affichage des dates
docs: mettre à jour la documentation
style: améliorer le style du header
```

---

## Roadmap

### Fonctionnalités prévues
- [ ] Authentification utilisateur
- [ ] Dashboard principal
- [ ] Gestion des campagnes (CRUD)
- [ ] Analytics et rapports
- Mise à jour automatique

### Améliorations techniques
- [ ] Tests unitaires
- [ ] Tests end-to-end
- [ ] PWA (Progressive Web App)
- [ ] Internationalisation (i18n)
- [ ] Thème sombre

---

Pour toute question, consulter la documentation Vue 3 : https://vuejs.org/
