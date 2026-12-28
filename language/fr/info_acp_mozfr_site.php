<?php

if (!defined('IN_PHPBB')) {
    exit;
}

if (empty($lang) || !is_array($lang)) {
    $lang = [];
}

$lang = array_merge($lang, [
    'ACP_MOZFR_SITE_TITLE' => 'Intégration du site MozFR',
    'ACP_MOZFR_SITE_SETTINGS' => 'Paramètres',
    'ACP_MOZFR_SITE_EXPLAIN' => 'Configurez le menu MozFR et Matomo sans modifier les fichiers de phpBB.',
    'ACP_MOZFR_SITE_MENU' => 'Menu supérieur',
    'ACP_MOZFR_SITE_MENU_ENABLED' => 'Activer le menu supérieur',
    'ACP_MOZFR_SITE_MENU_LINKS' => 'Liens du menu',
    'ACP_MOZFR_SITE_MENU_LINKS_EXPLAIN' => 'Un lien par ligne, au format Label|URL. Seules les URL HTTP et HTTPS sont acceptées.',
    'ACP_MOZFR_SITE_MATOMO' => 'Matomo',
    'ACP_MOZFR_SITE_MATOMO_ENABLED' => 'Activer le suivi Matomo',
    'ACP_MOZFR_SITE_MATOMO_URL' => 'URL de base de Matomo',
    'ACP_MOZFR_SITE_MATOMO_URL_EXPLAIN' => 'Saisissez une URL HTTP ou HTTPS valide. Une barre oblique finale est ajoutée automatiquement.',
    'ACP_MOZFR_SITE_MATOMO_SITE_ID' => 'Identifiant du site Matomo',
    'ACP_MOZFR_SITE_PRIVACY' => 'Texte de confidentialité Matomo',
    'ACP_MOZFR_SITE_PRIVACY_ENABLED' => 'Afficher le texte Matomo sur la page de confidentialité',
    'ACP_MOZFR_SITE_BLURB_TITLE' => 'Titre du texte',
    'ACP_MOZFR_SITE_BLURB_TEXT' => 'Texte du bloc',
    'ACP_MOZFR_SITE_BLURB_TEXT_EXPLAIN' => 'Utilisez %SITENAME% à l’emplacement du nom du forum.',
    'ACP_MOZFR_SITE_OPTOUT_TEXT' => 'Instruction de désinscription',
    'ACP_MOZFR_SITE_OPTOUT_FALLBACK' => 'Texte de secours du formulaire de désinscription',
    'ACP_MOZFR_SITE_SAVED' => 'Les paramètres d’intégration du site MozFR ont été enregistrés.',
    'ACP_MOZFR_SITE_INVALID_MENU' => 'Chaque ligne du menu doit utiliser le format Label|URL avec une URL HTTP ou HTTPS valide.',
    'ACP_MOZFR_SITE_INVALID_MATOMO_URL' => 'Saisissez une URL de base Matomo HTTP ou HTTPS valide.',
    'ACP_MOZFR_SITE_INVALID_SITE_ID' => 'L’identifiant du site Matomo doit être un entier positif.',
]);
