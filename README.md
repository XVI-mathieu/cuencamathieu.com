# cuencamathieu.com

Code source du **portfolio de Mathieu Cuenca**, étudiant en BTS SIO option SLAM (Solutions logicielles et applications métiers), à Sérignan (Hérault).

Le site présente mon parcours, mes compétences, mes certifications et mes projets (applications C#, sites PHP, bibliothèques orientées objet), avec pour chaque projet une démo en ligne ou un exécutable à télécharger.

Site en ligne : <https://cuencamathieu.com>

## Ce que contient le site

| Section | Contenu |
|---|---|
| Accueil | Une page d'accueil « cinématique » animée au défilement (scroll) |
| À propos | Présentation, atouts, centres d'intérêt |
| Projets | 7 projets filtrables par catégorie : Desktop (C#), Web, POO et bibliothèques |
| Parcours | Formations et expériences (stages, emploi) |
| Certifications | Parcours OpenClassrooms (HTML/CSS, JavaScript, Python, C#, SQL, Docker, TCP/IP…) |
| Compétences | Développement, réseaux et infra, savoir-être |
| Contact | Coordonnées et liens (GitHub) |

### Les projets présentés

- **Moteur de recherche Deezer** : application C# WinForms qui interroge l'API Deezer.
- **Auto École 2025** : logiciel C# de gestion d'auto-école (élèves, leçons, examens).
- **Plateforme de jeux web** : jeux jouables dans le navigateur (HTML5, CSS3, JavaScript).
- **Gestion Lien Widget – Bons plans** : application C#/MySQL réalisée pendant mon stage chez ADSL Informatique.
- **TechDefense** : boutique en ligne en PHP MVC avec back-office C#.
- **Confiserie Gourmande** : bibliothèque C# orientée objet avec tests unitaires.
- **Gestion de membres** : PHP orienté objet, accès aux données en PDO.

## Comment c'est construit

Le site est écrit en **PHP** selon le modèle **MVC**, sans framework :

```
.
├── index.php                      Point d'entrée : charge les chemins, le modèle et le contrôleur
├── configs/
│   └── chemins.class.php          Classe CHEMINS : centralise les chemins des vues, modèles, contrôleurs
├── application/
│   ├── controleurs/
│   │   └── c_portfolio.php        Contrôleur : récupère les données et assemble les vues
│   ├── modeles/
│   │   └── m_portfolio.php        Modèle : données du portfolio (infos, projets, parcours, compétences…)
│   └── vues/
│       ├── permanentes/           Entête et pied de page
│       └── pages/                 Une vue par section (à propos, projets, contact…)
├── cinema/                        Accueil cinématique (HTML, CSS, JavaScript)
│   ├── index.html
│   ├── cinema.css
│   ├── data/projects.json         Données des projets pour l'accueil
│   └── js/                        config, engine (moteur de scroll), rail, ui, helpers
└── public/
    ├── css/style.css              Feuille de style du site
    ├── demos/                     Pages de démonstration de chaque projet
    ├── files/                     CV (.docx) et exécutables à télécharger
    └── img/                       Photo, logo et calques SVG de l'accueil cinématique
```

### Fonctionnement

1. `index.php` charge la classe `CHEMINS`, le modèle `M_Portfolio` et le contrôleur.
2. Par défaut, le contrôleur sert la page `cinema/index.html` (accueil animé) en réécrivant ses chemins relatifs.
3. Avec `?classique=1` dans l'adresse, il affiche à la place la version classique : il lit les données du modèle, puis inclut l'entête, chaque vue de section et le pied de page.
4. L'accueil cinématique utilise un moteur de scroll en JavaScript pur : le défilement pilote une timeline lissée, qui met à jour des variables CSS.

## Lancer le site en local

Il faut PHP 8 ou plus (le modèle utilise `match`).

```bash
php -S localhost:8000
```

Puis ouvrir <http://localhost:8000>, ou <http://localhost:8000/?classique=1> pour la version classique.

## Technologies

PHP 8 (MVC, POO) · HTML5 · CSS3 · JavaScript · SVG

## Auteur

**Mathieu Cuenca** · [GitHub](https://github.com/XVI-mathieu)
