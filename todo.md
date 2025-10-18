🎮 Cahier des Charges Professionnel — Application Web Snack Game
1. Présentation du projet

Snack Game est une application web de jeu inspirée du classique “Snake”.
Le joueur contrôle un serpent qui grandit à chaque aliment mangé.
L’application permet de jouer en ligne, créer un compte, s’authentifier, et consulter son score dans un classement global.

L’objectif est d’offrir une expérience fluide, moderne et responsive, avec :

Frontend : React + React Router (via Vite)

Backend : Laravel (API REST sécurisée)

Design pro et responsive pour mobile, tablette et desktop.

2. Objectifs

Créer un jeu web simple, rapide et addictif.

Permettre aux utilisateurs de s’inscrire, se connecter et sauvegarder leurs scores.

Assurer une interface ergonomique, design et 100 % responsive.

Garantir une séparation claire Front / Back (API REST).

Offrir une expérience fluide, sans rechargement de page.

3. Architecture technique
3.1. Frontend

Technologies utilisées :

Vite ⚡ (build rapide)

React.js

React Router (navigation SPA)

Axios (requêtes API)

Tailwind CSS ou Shadcn/UI (UI moderne et responsive)

Framer Motion (animations douces)

Modules principaux :

Page d’accueil

Présentation du jeu et bouton “Jouer / Se connecter”

Page de connexion / inscription

Formulaires simples, validation en direct

Interface du jeu

Jeu en Canvas / composant HTML5

Boutons tactiles visibles sur mobile

Tableau des scores (Leaderboard)

Classement global et par joueur

Profil utilisateur

Informations du compte, historique des scores

Page 404 et redirections

Responsivité Frontend :

Mobile-first design

Layout fluide (Grid / Flexbox)

Navigation adaptée :

Menu burger sur mobile

Barre latérale ou topbar sur desktop

Canvas du jeu adaptatif (dimensions auto selon écran)

Boutons tactiles (haut, bas, gauche, droite) visibles uniquement sur mobile

Police et espacements redimensionnés automatiquement

Testés sur :

Smartphones (≤ 480px)

Tablettes (481px–1024px)

Ordinateurs (>1024px)

3.2. Backend

Technologies utilisées :

Laravel 11 (API REST)

Laravel Sanctum (authentification via tokens)

MySQL / PostgreSQL (base de données)

Validation des entrées (FormRequest)

Gestion des erreurs JSON standardisées

Endpoints principaux :

Méthode	Route	Description
POST	/api/register	Créer un compte
POST	/api/login	Connexion utilisateur
GET	/api/user	Infos du joueur connecté
POST	/api/scores	Sauvegarder un score
GET	/api/scores	Récupérer le classement général
4. Fonctionnalités détaillées
Fonctionnalité	Description	Type
🕹️ Jeu interactif	Mouvement du serpent via touches clavier ou boutons tactiles	Front
💾 Sauvegarde des scores	Le score est envoyé à l’API après chaque partie	Full-stack
👤 Authentification	Inscription, connexion, déconnexion, mot de passe oublié	Full-stack
🏆 Classement global	Liste triée des meilleurs scores	Full-stack
🎨 Interface design	UI moderne, transitions fluides, thème sombre/clair	Front
🔐 Sécurité	Tokens, validations, hashage des mots de passe	Back
📱 Responsivité complète	Layout adaptatif sur tous les écrans	Front
5. Design et ergonomie

Palette de couleurs :

Fond sombre (noir / bleu nuit)

Couleurs secondaires : vert néon / violet / bleu cyan

Typographie :

Police futuriste : Orbitron, Poppins, ou Roboto Mono

Composants clés :

Boutons arrondis, animations de hover

Table de scores animée (transition + surbrillance)

Animations :

Apparition du serpent

Effet de score qui monte

Transitions entre écrans (Framer Motion)

Accessibilité :

Couleurs contrastées

Navigation clavier possible

Textes lisibles sur mobile

6. Base de données
Table users

| id | name | email | password | created_at | updated_at |

Table scores

| id | user_id | value | created_at |

Relations :

User a plusieurs Scores

Score appartient à un User

7. Sécurité

Authentification Laravel Sanctum (Token-based)

Validation stricte côté backend

Mots de passe hashés avec bcrypt

Routes protégées (auth:sanctum)

Communication via HTTPS

Protection CSRF (sur formulaires React)

8. Performance & Responsivité

Chargement ultra-rapide via Vite

Images optimisées (WebP)

Lazy loading des composants non critiques

Layout fluide et scalable

Score du Lighthouse > 90 % sur mobile et desktop

9. Déploiement

Frontend : Vercel, Netlify ou Render

Backend : Laravel Forge ou VPS (Ubuntu + Nginx)

Base de données : MySQL hébergée

CI/CD : GitHub Actions (test + build automatique)

10. Évolutions futures

🎮 Mode multijoueur temps réel (WebSocket / Pusher)

🧍 Avatars et personnalisation du serpent

🔔 Notifications de niveau ou de défi

🏅 Système de badges et statistiques

📱 Version mobile native (React Native)

11. Livrables finaux

Code source complet (frontend + backend)

Documentation de l’API (Swagger / Postman)

Maquettes UI (Figma)

Manuel d’installation et configuration

Rapport technique (architecture, routes, DB)