<?php
class M_Portfolio {

    /* ── INFOS PERSONNELLES ─────────────────────────────────────── */
    public static function getInfos(): array {
        return [
            'prenom'       => 'Mathieu',
            'nom'          => 'Cuenca',
            'titre'        => 'Développeur Web & Logiciel',
            'formation'    => 'BTS SIO — 2ème année',
            'option'       => 'SLAM (Solutions logicielles)',
            'ville'        => 'Sérignan, Hérault (34)',
            'adresse'      => '48 rue Gambetta, 34410 Sérignan',
            'email'        => 'matcuenca34@gmail.com',
            'tel'          => '06 09 84 43 98',
            'github'       => 'https://github.com/XVI-mathieu',
            'github_user'  => 'XVI-mathieu',
            'photo'        => 'public/img/mathieu.jpg',
            'disponible'   => true,
            'recherche'    => 'Stage / Alternance',
        ];
    }

    /* ── PROJETS ────────────────────────────────────────────────── */
    public static function getProjets(): array {
        return [
            [
                'titre'       => 'Moteur de Recherche Deezer',
                'type'        => 'Application Desktop — C#',
                'description' => 'Application Windows permettant de rechercher des artistes, albums et morceaux via l\'API Deezer. Interface graphique complète avec affichage des résultats, lecture de previews et gestion des favoris.',
                'url'         => null,
                'url_label'   => null,
                'download'    => 'public/files/MoteurRechercheDeezer_V5.exe',
                'download_label' => 'Télécharger .exe',
                'tags'        => ['C#', 'WinForms', 'API REST', 'Deezer API', 'JSON'],
                'icone'       => '🎵',
                'demo'        => 'public/demos/deezer.html',
                'cat'         => 'desktop',
            ],
            [
                'titre'       => 'Auto École 2025',
                'type'        => 'Application Desktop — C#',
                'description' => 'Logiciel de gestion pour auto-école : suivi des élèves, planification des leçons, gestion des examens et statistiques de progression. Application complète avec base de données intégrée.',
                'url'         => null,
                'url_label'   => null,
                'download'    => 'public/files/AutoEcole2025.exe',
                'download_label' => 'Télécharger .exe',
                'tags'        => ['C#', 'WinForms', 'SQL', 'Base de données', 'CRUD'],
                'icone'       => '🚗',
                'demo'        => 'public/demos/autoecole.html',
                'cat'         => 'desktop',
            ],
            [
                'titre'       => 'Plateforme de Jeux Web',
                'type'        => 'Projet Web — En ligne',
                'description' => 'Site web hébergeant des jeux jouables directement dans le navigateur. Conçu, développé et déployé de façon autonome.',
                'url'         => 'https://cuencamathieu.com/gaming',
                'url_label'   => 'cuencamathieu.com/gaming',
                'download'    => null,
                'download_label' => null,
                'tags'        => ['HTML5', 'CSS3', 'JavaScript', 'Déploiement'],
                'icone'       => '🎮',
                'cat'         => 'web',
            ],
            [
                'titre'       => 'Gestion Lien Widget — Bons Plans',
                'type'        => 'Application Desktop — C# (Stage)',
                'description' => 'Projet réalisé pendant mon stage chez ADSL Informatique : application Windows pour gérer plus simplement les bons plans du site tentationvoyage.fr. Étude du site, conception de la base de données MySQL, interface, ajout / modification / suppression, filtres de recherche et campagne de tests. Livrée avec un installeur (Inno Setup).',
                'url'         => null,
                'url_label'   => null,
                'download'    => null,
                'download_label' => null,
                'tags'        => ['C#', 'WinForms', 'MySQL', 'Gantt', 'Inno Setup', 'Stage'],
                'icone'       => '🧳',
                'demo'        => 'public/demos/bonsplans.html',
                'cat'         => 'desktop',
            ],
            [
                'titre'       => 'TechDefense',
                'type'        => 'Boutique en ligne — PHP MVC & C#',
                'description' => 'Boutique en ligne de matériel technologique et de défense (drones, cyber & IA, optique…) : catalogue par catégories, panier, commande, contact et espace d\'administration (produits, fournisseurs, clients, commandes), avec visionneuse 3D. Application Windows C# associée sur la même base de données.',
                'url'         => 'https://darkgoldenrod-curlew-140285.hostingersite.com',
                'url_label'   => 'Site en ligne',
                'download'    => null,
                'download_label' => null,
                'tags'        => ['PHP', 'MVC', 'MySQL', 'C#', 'WinForms'],
                'icone'       => '🛡️',
                'demo'        => 'public/demos/techdefense.html',
                'cat'         => 'web',
            ],
            [
                'titre'       => 'Confiserie Gourmande',
                'type'        => 'Bibliothèque C# — POO & tests unitaires',
                'description' => 'Modélisation orientée objet d\'une confiserie (classes métier, encapsulation, collections) packagée dans une DLL « Btssio.Gourmandises », avec projet de tests unitaires dédié.',
                'url'         => null,
                'url_label'   => null,
                'download'    => null,
                'download_label' => null,
                'tags'        => ['C#', 'POO', 'DLL', 'Tests unitaires'],
                'icone'       => '🍬',
                'demo'        => 'public/demos/confiserie.html',
                'cat'         => 'poo',
            ],
            [
                'titre'       => 'Gestion de membres — POO PHP',
                'type'        => 'Projet Web — PHP orienté objet',
                'description' => 'Gestion de clients et de membres en PHP objet : classes métier, couche d\'accès aux données en PDO (classe modèle générique), configuration MySQL séparée et jeu de tests.',
                'url'         => null,
                'url_label'   => null,
                'download'    => null,
                'download_label' => null,
                'tags'        => ['PHP', 'POO', 'PDO', 'MySQL'],
                'icone'       => '👥',
                'demo'        => 'public/demos/membres.html',
                'cat'         => 'poo',
            ],
        ];
    }

    /* ── EXPÉRIENCES ────────────────────────────────────────────── */
    public static function getExperiences(): array {
        return [
            [
                'poste'    => 'Stage — ADSL Informatique',
                'lieu'     => 'Sérignan',
                'detail'   => 'Application C# / MySQL de gestion des bons plans de tentationvoyage.fr',
                'periode'  => '2026',
                'type'     => 'stage',
            ],
            [
                'poste'    => 'Employé Polyvalent',
                'lieu'     => "McDonald's — Béziers",
                'periode'  => '2024',
                'type'     => 'emploi',
            ],
            [
                'poste'    => 'Stage — Pharmacie du Forum',
                'lieu'     => 'Sérignan',
                'periode'  => '2024',
                'type'     => 'stage',
            ],
            [
                'poste'    => 'Stage — La Main De Jeanne',
                'lieu'     => 'Sérignan',
                'periode'  => '2023',
                'type'     => 'stage',
            ],
            [
                'poste'    => 'Stage — Club de Handball Béziers',
                'lieu'     => 'Béziers',
                'periode'  => '2022',
                'type'     => 'stage',
            ],
            [
                'poste'    => 'Stage — Base ULM de Sauvian',
                'lieu'     => 'Sauvian',
                'periode'  => '2020',
                'type'     => 'stage',
            ],
        ];
    }

    /* ── FORMATIONS ─────────────────────────────────────────────── */
    public static function getFormations(): array {
        return [
            ['diplome' => 'BTS SIO option SLAM',         'annee' => '2025–2027', 'lieu' => 'Sérignan',  'actuel' => true],
            ['diplome' => 'Baccalauréat STMG',           'annee' => '2025',      'lieu' => 'Sérignan',  'actuel' => false],
            ['diplome' => 'Permis B',                    'annee' => '2024',      'lieu' => 'Béziers',   'actuel' => false],
            ['diplome' => 'Brevet du Collège (BEPC)',     'annee' => '2020',      'lieu' => 'Sérignan',  'actuel' => false],
            ['diplome' => 'Permis AM (Moto)',             'annee' => '2020',      'lieu' => 'Sauvian',   'actuel' => false],
        ];
    }

    /* ── CERTIFICATIONS ─────────────────────────────────────────── */
    public static function getCertifications(): array {
        return [
            ['titre' => 'Créez votre site web avec HTML5 et CSS3',   'domaine' => 'dev',  'plateforme' => 'OpenClassrooms'],
            ['titre' => 'Apprenez à programmer avec JavaScript',       'domaine' => 'dev',  'plateforme' => 'OpenClassrooms'],
            ['titre' => 'Apprenez les bases du langage Python',        'domaine' => 'dev',  'plateforme' => 'OpenClassrooms'],
            ['titre' => 'Apprenez à programmer en C#',                 'domaine' => 'dev',  'plateforme' => 'OpenClassrooms'],
            ['titre' => 'Requêtez une base de données avec SQL',       'domaine' => 'data', 'plateforme' => 'OpenClassrooms'],
            ['titre' => 'Initiez-vous au ML Engineering',              'domaine' => 'data', 'plateforme' => 'OpenClassrooms'],
            ['titre' => 'Optimisez votre déploiement avec Docker',     'domaine' => 'sys',  'plateforme' => 'OpenClassrooms'],
            ['titre' => 'Concevez votre réseau TCP/IP',                'domaine' => 'sys',  'plateforme' => 'OpenClassrooms'],
        ];
    }

    /* ── COMPÉTENCES ────────────────────────────────────────────── */
    public static function getCompetences(): array {
        return [
            'Développement' => [
                ['nom' => 'HTML5 / CSS3',     'niveau' => 4, 'type' => 'dev'],
                ['nom' => 'JavaScript',        'niveau' => 3, 'type' => 'dev'],
                ['nom' => 'C#',               'niveau' => 4, 'type' => 'dev'],
                ['nom' => 'Python',            'niveau' => 3, 'type' => 'dev'],
                ['nom' => 'PHP / MVC / POO',   'niveau' => 4, 'type' => 'dev'],
                ['nom' => 'SQL / MySQL',       'niveau' => 4, 'type' => 'data'],
                ['nom' => 'Git / GitHub',      'niveau' => 3, 'type' => 'dev'],
            ],
            'Réseaux & Infra' => [
                ['nom' => 'Linux',             'niveau' => 2, 'type' => 'sys'],
                ['nom' => 'VirtualBox',        'niveau' => 2, 'type' => 'sys'],
                ['nom' => 'Cisco Packet Tracer','niveau' => 2, 'type' => 'sys'],
                ['nom' => 'Docker',            'niveau' => 2, 'type' => 'sys'],
                ['nom' => 'TCP/IP',            'niveau' => 3, 'type' => 'sys'],
            ],
            'Soft Skills' => [
                ['nom' => 'Communication',         'niveau' => 5, 'type' => 'soft'],
                ['nom' => 'Travail en équipe',     'niveau' => 5, 'type' => 'soft'],
                ['nom' => 'Rigueur & Autonomie',   'niveau' => 4, 'type' => 'soft'],
                ['nom' => 'Adaptabilité',          'niveau' => 5, 'type' => 'soft'],
            ],
        ];
    }

    /* ── ATOUTS (section À propos) ──────────────────────────────── */
    public static function getAtouts(): array {
        return [
            ['icone' => '🧩', 'titre' => 'Esprit de résolution',  'texte' => 'Je décortique un problème, je teste, je corrige — du cahier des charges à l\'application livrée avec son installeur.'],
            ['icone' => '🤝', 'titre' => 'Esprit d\'équipe',      'texte' => 'Handball, stages, emploi en restauration rapide : habitué à travailler en groupe, au contact des gens et sous rythme soutenu.'],
            ['icone' => '🚀', 'titre' => 'Autonomie & curiosité', 'texte' => 'Jeux web conçus et mis en ligne seul, certifications OpenClassrooms suivies en plus des cours.'],
            ['icone' => '🛠️', 'titre' => 'Full-stack débutant',   'texte' => 'Desktop C#, web PHP / JavaScript, bases de données MySQL : une vision d\'ensemble d\'une application.'],
        ];
    }

    /* ── CENTRES D'INTÉRÊT ──────────────────────────────────────── */
    public static function getInterets(): array {
        return [
            ['label' => 'Handball',     'icone' => '🤾'],
            ['label' => 'Vélo',         'icone' => '🚴'],
            ['label' => 'Jeux Vidéo',   'icone' => '🎮'],
            ['label' => 'Manga / Animé','icone' => '🎌'],
            ['label' => 'Films & Séries','icone' => '🎬'],
        ];
    }

    /* ── CATÉGORIES DE PROJETS (filtres) ────────────────────────── */
    public static function getCategories(): array {
        return ['desktop' => 'Desktop (C#)', 'web' => 'Web', 'poo' => 'POO & Bibliothèques'];
    }

    /* ── LIBELLÉS ───────────────────────────────────────────────── */
    public static function getLibelleDomaine(string $domaine): string {
        return match($domaine) {
            'dev'  => 'Développement',
            'data' => 'Data',
            'sys'  => 'Réseaux & Infra',
            'soft' => 'Savoir-être',
            default => $domaine,
        };
    }
}
?>
