<?php
class CHEMINS {
    const BASE        = __DIR__ . '/../';
    const VUES        = self::BASE . 'application/vues/';
    const PERMANENTES = self::VUES . 'permanentes/';
    const PAGES       = self::VUES . 'pages/';
    const CONTROLEURS = self::BASE . 'application/controleurs/';
    const MODELES     = self::BASE . 'application/modeles/';

    public static function vue(string $nom): string {
        return self::PAGES . 'v_' . $nom . '.inc.php';
    }
    public static function permanente(string $nom): string {
        return self::PERMANENTES . 'v_' . $nom . '.inc.php';
    }
    public static function controleur(string $nom): string {
        return self::CONTROLEURS . $nom . '.php';
    }
    public static function modele(string $nom): string {
        return self::MODELES . $nom . '.php';
    }
}
?>
