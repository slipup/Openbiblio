<?php
/*********************************************************************************
 *  VORLAGE: Kopieren Sie diese Datei nach database_constants.php (im selben
 *  Ordner) und tragen Sie dort Ihre Einstellungen ein. database_constants.php
 *  gehört nicht zum Programmpaket und wird bei einem Update nicht
 *  überschrieben.
 *  TEMPLATE: copy this file to database_constants.php (same directory) and
 *  enter your settings there. database_constants.php is not part of the
 *  distribution and is not overwritten by an update.
 *********************************************************************************
 *
 *                           A C H T U N G !
 *
 *  ||  Bitte verändern Sie die folgenden Datenbankkonstanten zu der        ||
 *  \/  MySQL Datenbank und dem MySQL-Benutzer, den Sie erstellt haben.     \/
 *********************************************************************************
 */
define("OBIB_HOST",     "localhost");
define("OBIB_DATABASE", "openbiblio");
define("OBIB_USERNAME", "db_user");
define("OBIB_PWD",      "db_passw");
define("MAIN_LOCALE",   "de"); // de oder en

/*********************************************************************************
 *  Adresse dieser OpenBiblio-Installation (ohne "/" am Ende), z. B.
 *  "https://www.meine-bibliothek.de/openbiblio". Sie wird für die Links in
 *  E-Mails (z. B. "Passwort vergessen") verwendet.
 *  PFLICHTANGABE: Ohne gültige Adresse (beginnt mit http:// oder https://)
 *  startet OpenBiblio nicht.
 *  Base URL of this installation (without trailing "/"), used for links in
 *  e-mails. REQUIRED: OpenBiblio does not start without a valid URL.
 *********************************************************************************
 */
define("OBIB_BASE_URL", "");

/*********************************************************************************
 *  Upgrade-Schlüssel für Installation und Update (install/).
 *  PFLICHTANGABE: mindestens 12 Zeichen, nicht "Your_own_Upgrade_Key",
 *  sonst werden Installation und Update verweigert.
 *  Upgrade key for install and update. REQUIRED: at least 12 characters.
 *********************************************************************************
 */
define("OBIB_UPGRADE_KEY", "Your_own_Upgrade_Key");

/*********************************************************************************
 *  Fehlerdetails (SQL, Datenbankmeldungen, Backtrace) auf Fehlerseiten anzeigen.
 *  Nur zum Testen auf true setzen: der Backtrace kann Passwörter enthalten.
 *  Bei false stehen die Details im Fehlerprotokoll des Webservers.
 *  Show error details on error pages (testing only). If false, they are
 *  written to the web server's error log.
 *********************************************************************************
 */
define("OBIB_SHOW_ERROR_DETAILS", false);
/*********************************************************************************
 *  /\                                                                      /\
 *  ||                                                                      ||
 *********************************************************************************
 */
?>
