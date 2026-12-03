<?php
/* Accueil cinématique : on sert cinema/index.html à la racine du site.
   Les chemins relatifs à /cinema/ sont réécrits pour la racine.
   Retour à l'ancien accueil : ajouter ?classique=1 à l'adresse, ou supprimer ce bloc. */
$accueilCinema = CHEMINS::BASE . 'cinema/index.html';
if (!isset($_GET['classique']) && is_file($accueilCinema)) {
    $page = file_get_contents($accueilCinema);
    $page = str_replace(
        ['href="cinema.css"', 'src="js/', 'href="../public/', 'src="../public/'],
        ['href="cinema/cinema.css"', 'src="cinema/js/', 'href="public/', 'src="public/'],
        $page
    );
    $page = preg_replace('#\s*<meta name="robots" content="noindex"/>#', '', $page);
    header('Content-Type: text/html; charset=UTF-8');
    echo $page;
    exit;
}

$infos          = M_Portfolio::getInfos();
$projets        = M_Portfolio::getProjets();
$certifications = M_Portfolio::getCertifications();
$competences    = M_Portfolio::getCompetences();
$experiences    = M_Portfolio::getExperiences();
$formations     = M_Portfolio::getFormations();
$interets       = M_Portfolio::getInterets();

require_once CHEMINS::permanente('entete');
require_once CHEMINS::vue('intro');
require_once CHEMINS::vue('hero');
require_once CHEMINS::vue('apropos');
require_once CHEMINS::vue('projets');
require_once CHEMINS::vue('parcours');
require_once CHEMINS::vue('certifications');
require_once CHEMINS::vue('competences');
require_once CHEMINS::vue('contact');
require_once CHEMINS::permanente('pied');
?>
