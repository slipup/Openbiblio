<?php
/* This file is part of a copyrighted work; it is distributed with NO WARRANTY.
 * See the file COPYRIGHT.html for more details.
 */

# Forcibly disable register_globals
if (ini_get('register_globals')) {
    foreach ($_REQUEST as $k => $v) {
        unset(${$k});
    }
    foreach ($_ENV as $k => $v) {
        unset(${$k});
    }
    foreach ($_SERVER as $k => $v) {
        unset(${$k});
    }
}

/****************************************************************************
 * Cover up for the magic_quotes disaster.
 * Modified from ryan@wonko.com.
 ****************************************************************************
 */
ini_set('magic_quotes_runtime', 0);
if (ini_get('magic_quotes_gpc')) {
    function magicSlashes($element)
    {
        if (is_array($element))
            return array_map("magicSlashes", $element);
        else
            return stripslashes($element);
    }

    // Remove slashes from all incoming GET/POST/COOKIE data.
    $_GET = array_map("magicSlashes", $_GET);
    $_POST = array_map("magicSlashes", $_POST);
    $_COOKIE = array_map("magicSlashes", $_COOKIE);
    $_REQUEST = array_map("magicSlashes", $_REQUEST);
}

# FIXME - Until I get around to fixing all the notices...
$phpver = explode('.', PHP_VERSION);
if ($phpver[0] == 4) {
    error_reporting(E_ALL ^ E_NOTICE);
} elseif ($phpver[0] == 5 && $phpver[1] < 3) {
    error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT);
} elseif ($phpver[0] < 8) {
    error_reporting(E_ALL & ~E_NOTICE & ~E_STRICT & ~E_DEPRECATED);
} else {
    # E_STRICT has no effect since PHP 8.0 and is deprecated since PHP 8.4
    # (using the constant emits a deprecation notice), so it is left out.
    error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
}

# Escaping shorthands
function H($s)
{
    if (defined('OBIB_CHARSET')) {
        $charset = OBIB_CHARSET;
    } else {
        $charset = "";
    }
    $phpver = explode('.', PHP_VERSION);
    if ($phpver[0] == 4 || ($phpver[0] == 5 && $phpver[1] < 3)) {
        return htmlspecialchars($s, ENT_QUOTES);
    } elseif ($phpver[0] == 5 && $phpver[1] == 3) {
        return htmlspecialchars($s, ENT_QUOTES | ENT_IGNORE);
    } else {
        return htmlspecialchars($s ?? '', ENT_QUOTES | ENT_SUBSTITUTE, $charset);
    }
}
function HURL($s)
{
    return H(urlencode($s ?: ''));
}
function U($s)
{
    return urlencode($s);
}
function _mkPostVars($arr, $prefix)
{
    $pv = array();
    foreach ($arr as $k => $v) {
        if ($prefix !== NULL) {
            $k = $prefix . "[$k]";
        }
        if (is_array($v)) {
            $pv = array_merge($pv, _mkPostVars($v, $k));
        } else {
            $pv[$k] = $v;
        }
    }
    return $pv;
}
function mkPostVars()
{
    return _mkPostVars($_REQUEST, NULL);
}

/****************************************************************************
 * Returns the base URL of this OpenBiblio installation without a trailing
 * slash, e.g. "https://www.example.org/openbiblio". It is used for links in
 * e-mails (e.g. password forgotten).
 *
 * The value always comes from OBIB_BASE_URL in database_constants.php and
 * never from the request: the host name sent by the browser (HTTP_HOST) can
 * be chosen freely by an attacker, so a password-reset link could otherwise
 * point to the attacker's server. OBIB_BASE_URL is checked below, the
 * application does not start without it.
 *
 * @return string base URL
 ****************************************************************************
 */
function obibBaseUrl()
{
    return rtrim(OBIB_BASE_URL, '/');
}

/****************************************************************************
 * Compares two strings in constant time (no timing attack on secrets).
 * hash_equals() if available (PHP >= 5.6), otherwise an own implementation.
 ****************************************************************************
 */
function obibEquals($known, $given)
{
    $known = (string) $known;
    $given = (string) $given;
    if (function_exists('hash_equals')) {
        return hash_equals($known, $given);
    }
    if (strlen($known) != strlen($given)) {
        return false;
    }
    $result = 0;
    for ($i = 0; $i < strlen($known); $i++) {
        $result |= ord($known[$i]) ^ ord($given[$i]);
    }
    return $result === 0;
}

/****************************************************************************
 * Returns a random integer from a cryptographically secure source if
 * available (random_int, PHP >= 7), otherwise mt_rand (older PHP versions).
 ****************************************************************************
 */
function obibRandomInt($min, $max)
{
    if (function_exists('random_int')) {
        return random_int($min, $max);
    }
    return mt_rand($min, $max);
}

# Compatibility
$phpver = explode('.', PHP_VERSION);
if ($phpver[0] >= 5 || ($phpver[0] == 4 && $phpver[1] >= 3)) {
    function obib_setlocale()
    {
        $a = func_get_args();
        call_user_func_array('setlocale', $a);
    }
} else {
    function obib_setlocale()
    {
        $a = func_get_args();
        setlocale($a[0], $a[1]);
    }
}

# code character set in HTTP header if specified
if (defined('OBIB_CHARSET')) {
    if (OBIB_CHARSET != "") {
        header('Content-Type: text/html; charset=' . H(OBIB_CHARSET));
    }
}

# login allows redirects for:

$pages = array(
    'opac' => '../opac/index.php',
    'home' => '../home/index.php',
    'circulation' => '../circ/index.php',
    'cataloging' => '../catalog/index.php',
    'admin' => '../admin/index.php',
    'reports' => '../reports/index.php',
);

// installation-specific settings (database_constants.php, copied from
// database_constants.example.php); shows a notice if the file is missing
require_once(__DIR__ . '/configLoader.php');

/****************************************************************************
 * OBIB_BASE_URL must be set in database_constants.php (address of this
 * installation, e.g. "https://www.example.org/openbiblio"). Without it,
 * links in e-mails could be redirected to a foreign server, so the
 * application stops with a hint. Install and update pages still work.
 ****************************************************************************
 */
if (!isset($doing_install) or !$doing_install) {
    if (!defined('OBIB_BASE_URL') or !preg_match('/^https?:\/\/[^\/\s?#]+/i', OBIB_BASE_URL)) {
        header('HTTP/1.1 503 Service Unavailable');
        header('Content-Type: text/html; charset=utf-8');
        echo "<!DOCTYPE html>\n<html><head><meta charset=\"utf-8\"><title>OpenBiblio</title></head><body>\n";
        echo "<h1>OpenBiblio: Konfiguration unvollst&auml;ndig</h1>\n";
        echo "<p>Bitte tragen Sie in der Datei <code>database_constants.php</code> die Adresse dieser "
            . "Installation ein, zum Beispiel:</p>\n";
        echo "<pre>define(\"OBIB_BASE_URL\", \"https://www.meine-bibliothek.de/openbiblio\");</pre>\n";
        echo "<p>Die Adresse muss mit http:// oder https:// beginnen. Sie wird f&uuml;r die Links in "
            . "E-Mails (z.&nbsp;B. &bdquo;Passwort vergessen&ldquo;) ben&ouml;tigt.</p>\n";
        echo "<hr>\n<h1>OpenBiblio: configuration incomplete</h1>\n";
        echo "<p>Please set the address of this installation in <code>database_constants.php</code>, "
            . "e.g. <code>define(\"OBIB_BASE_URL\", \"https://www.example.org/openbiblio\");</code> "
            . "It must start with http:// or https:// and is used for links in e-mails.</p>\n";
        echo "</body></html>";
        exit();
    }
}
require_once('../shared/global_constants.php');
require_once('../classes/Error.php');
require_once('../classes/DBError.php');
require_once('../classes/Fatal.php');
require_once('../classes/FatalHandler.php');
$_Error_FatalHandler = new FatalHandler;
require_once('../classes/FieldError.php');
require_once('../classes/Iter.php');
require_once('../classes/DbIter.php');
require_once('../classes/MapIter.php');
require_once('../classes/NumberedIter.php');
require_once('../classes/SliceIter.php');
require_once('../classes/Nav.php');

if (!isset($doing_install) or !$doing_install) {
    require_once("../shared/read_settings.php");

    /* Secure settings for the session cookie (before session_start):
     * - httponly: JavaScript cannot read the cookie (limits the damage of XSS)
     * - use_strict_mode: ids that the server did not create are rejected
     * - use_only_cookies: no session id in the URL
     * - samesite=Lax: the cookie is not sent with form posts from foreign
     *   sites (protection against CSRF); links from e-mails keep working
     * - secure: only over HTTPS, if the page is called via HTTPS
     * ini_set() simply returns false for settings an old PHP version does
     * not know (cookie_samesite exists since PHP 7.3). */
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_samesite', 'Lax');
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != '' && strtolower($_SERVER['HTTPS']) != 'off') {
        ini_set('session.cookie_secure', '1');
    }

    /* Making session user info available on all pages. */
    session_start();
    # Forcibly disable register_globals
    if (ini_get('register_globals')) {
        foreach ($_SESSION as $k => $v) {
            unset(${$k});
        }
    }

    /* Protection against Cross-Site Request Forgery (see functions/csrfFuncs.php):
     * - every POST request must carry the token of the session,
     * - the token is added automatically to every <form method="post">.
     * Exception: the catalog search only reads data and may also be sent
     * from a search box on the library's own homepage. */
    require_once("../functions/csrfFuncs.php");
    obibCsrfToken();
    $csrfReadOnlyPages = array('shared/biblio_search.php');
    $csrfScript = basename(dirname($_SERVER['SCRIPT_NAME'])) . '/' . basename($_SERVER['SCRIPT_NAME']);
    if (isset($_SERVER['REQUEST_METHOD']) && strtoupper($_SERVER['REQUEST_METHOD']) == 'POST'
        && !in_array($csrfScript, $csrfReadOnlyPages)) {
        obibCsrfCheck();
    }
    unset($csrfReadOnlyPages, $csrfScript);
    ob_start('obibCsrfInjectForms');
}

?>
