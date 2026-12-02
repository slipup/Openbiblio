<?php
/*********************************************************************************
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
 *  Bitte unbedingt eintragen! Ist sie leer, wird die Adresse aus der Anfrage
 *  des Browsers gebildet, und die kann ein Angreifer fälschen.
 *  Base URL of this installation (without trailing "/"), used for links in
 *  e-mails. Please set it; if empty, the URL is taken from the request.
 *********************************************************************************
 */
define("OBIB_BASE_URL", "");
/*********************************************************************************
 *  /\                                                                      /\
 *  ||                                                                      ||
 *********************************************************************************
 */
?>
