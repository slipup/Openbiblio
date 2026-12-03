<?php
/* This file is part of a copyrighted work; it is distributed with NO WARRANTY.
 * See the file COPYRIGHT.html for more details.
 */

/*********************************************************************************
 * Protection against Cross-Site Request Forgery (CSRF)
 *
 * Every session gets a secret random token. Requests that change data must
 * send this token, a foreign website cannot know it.
 *
 * - POST: shared/common.php checks the token for EVERY POST request
 *   (obibCsrfCheck). The token is added automatically to every
 *   <form method="post"> of a page by the output filter obibCsrfInjectForms,
 *   so no form has to be changed by hand.
 * - GET links that change data (e.g. delete links) must add the token
 *   themselves with obibCsrfParam() and the target page must call
 *   obibCsrfCheck().
 *********************************************************************************/

define("OBIB_CSRF_FIELD", "obib_csrf");

/*********************************************************************************
 * Returns a new random token (hex). Uses the best available random source,
 * so that older PHP versions keep working.
 *********************************************************************************/
function obibCsrfRandom()
{
    if (function_exists('random_bytes')) {
        return bin2hex(random_bytes(32));
    }
    if (function_exists('openssl_random_pseudo_bytes')) {
        $bytes = openssl_random_pseudo_bytes(32, $strong);
        if ($bytes !== false && $strong) {
            return bin2hex($bytes);
        }
    }
    return hash('sha256', uniqid(mt_rand(), true) . microtime() . session_id());
}

/*********************************************************************************
 * Returns the token of the current session (creates it if necessary).
 *********************************************************************************/
function obibCsrfToken()
{
    if (!isset($_SESSION[OBIB_CSRF_FIELD]) || strlen($_SESSION[OBIB_CSRF_FIELD]) < 32) {
        $_SESSION[OBIB_CSRF_FIELD] = obibCsrfRandom();
    }
    return $_SESSION[OBIB_CSRF_FIELD];
}

/*********************************************************************************
 * Hidden form field with the token (is added automatically to POST forms).
 *********************************************************************************/
function obibCsrfField()
{
    return '<input type="hidden" name="' . OBIB_CSRF_FIELD . '" value="'
        . htmlspecialchars(obibCsrfToken(), ENT_QUOTES) . '">';
}

/*********************************************************************************
 * URL parameter with the token for links that change data, e.g.
 *   '../catalog/biblio_del.php?bibid=1&amp;' . obibCsrfParam()
 *********************************************************************************/
function obibCsrfParam()
{
    return OBIB_CSRF_FIELD . '=' . urlencode(obibCsrfToken());
}

/*********************************************************************************
 * true if the request carries the correct token (POST field or URL parameter).
 * Compared in constant time.
 *********************************************************************************/
function obibCsrfValid()
{
    if (!isset($_SESSION[OBIB_CSRF_FIELD]) || !isset($_REQUEST[OBIB_CSRF_FIELD])
        || !is_string($_REQUEST[OBIB_CSRF_FIELD])) {
        return false;
    }
    $known = (string) $_SESSION[OBIB_CSRF_FIELD];
    $given = $_REQUEST[OBIB_CSRF_FIELD];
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

/*********************************************************************************
 * Stops the request with HTTP 403 if the token is missing or wrong.
 *********************************************************************************/
function obibCsrfCheck()
{
    if (obibCsrfValid()) {
        return;
    }
    if (!headers_sent()) {
        header('HTTP/1.1 403 Forbidden');
        header('Content-Type: text/html; charset=utf-8');
    }
    echo "<!DOCTYPE html>\n<html><head><meta charset=\"utf-8\"><title>OpenBiblio</title></head><body>\n";
    echo "<h1>Anfrage abgelehnt / Request refused</h1>\n";
    echo "<p>Die Anfrage enth&auml;lt kein g&uuml;ltiges Sicherheitsmerkmal. Vermutlich ist die "
       . "Sitzung abgelaufen, oder die Anfrage kam nicht von dieser Seite. Bitte gehen Sie "
       . "zur&uuml;ck, laden Sie die Seite neu und versuchen Sie es noch einmal.</p>\n";
    echo "<p>The request does not contain a valid security token. Probably the session has "
       . "expired, or the request did not come from this site. Please go back, reload the "
       . "page and try again.</p>\n";
    echo "<p><a href=\"javascript:history.back()\">Zur&uuml;ck / Back</a></p>\n";
    echo "</body></html>";
    exit();
}

/*********************************************************************************
 * Output filter (ob_start): adds the hidden token field directly after every
 * <form ...> tag whose method is "post".
 *********************************************************************************/
function obibCsrfInjectForms($html)
{
    if (stripos($html, '<form') === false) {
        return $html;
    }
    $field = obibCsrfField();
    return preg_replace_callback('/<form\b[^>]*>/i', function ($m) use ($field) {
        if (preg_match('/\bmethod\s*=\s*["\']?\s*post\b/i', $m[0])) {
            return $m[0] . $field;
        }
        return $m[0];
    }, $html);
}
?>
