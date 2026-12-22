<?php
/*
 * This file is part of a copyrighted work; it is distributed with NO WARRANTY.
 * See the file COPYRIGHT.html for more details.
 */

/**********************************************************************************
 * Loads the installation-specific configuration database_constants.php.
 *
 * The file is not part of the distribution (only database_constants.example.php
 * is), so that copying a new version over an installation never overwrites the
 * own settings. If it is missing, a short bilingual notice is shown.
 **********************************************************************************/
if (!function_exists('obibLoadConfig')) {
    function obibLoadConfig()
    {
        $file = dirname(__DIR__) . '/database_constants.php';
        if (!is_file($file)) {
            if (!headers_sent()) {
                header('HTTP/1.1 503 Service Unavailable');
                header('Content-Type: text/html; charset=utf-8');
            }
            echo "<!DOCTYPE html>\n<html><head><meta charset=\"utf-8\"><title>OpenBiblio</title></head><body>\n";
            echo "<h1>OpenBiblio</h1>\n";
            echo "<p>Die Datei <code>database_constants.php</code> fehlt. Bitte kopieren Sie "
               . "<code>database_constants.example.php</code> nach <code>database_constants.php</code> "
               . "und tragen Sie dort Ihre Einstellungen ein (Datenbank, Adresse, Upgrade-Schl&uuml;ssel).</p>\n";
            echo "<p>The file <code>database_constants.php</code> is missing. Please copy "
               . "<code>database_constants.example.php</code> to <code>database_constants.php</code> "
               . "and enter your settings there (database, address, upgrade key).</p>\n";
            echo "</body></html>\n";
            exit();
        }
        require_once($file);
    }
}
obibLoadConfig();
?>
