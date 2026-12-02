<?php
/* This file is part of a copyrighted work; it is distributed with NO WARRANTY.
 * See the file COPYRIGHT.html for more details.
 */

/**********************************************************************************
 * Protection of the install and update pages.
 * Included by the pages in install/ after shared/common.php.
 **********************************************************************************/

/**********************************************************************************
 * Compares two strings in constant time (protection against timing attacks).
 * Uses hash_equals() if available (PHP >= 5.6), otherwise an own
 * implementation, so that older PHP versions keep working.
 **********************************************************************************/
function obibKeyEquals($known, $given)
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

/**********************************************************************************
 * Returns true if OBIB_UPGRADE_KEY is missing, shorter than 12 characters or
 * still the default value from the distribution. Such a key is known to
 * everybody (or easy to guess), so install and update are refused.
 **********************************************************************************/
function obibUpgradeKeyIsWeak()
{
    if (!defined('OBIB_UPGRADE_KEY')) {
        return true;
    }
    $key = (string) OBIB_UPGRADE_KEY;
    return strlen($key) < 12 || $key == 'Your_own_Upgrade_Key';
}

/**********************************************************************************
 * Prints a notice that OBIB_UPGRADE_KEY has to be set.
 **********************************************************************************/
function obibShowWeakKeyHint()
{
    echo '<p><font class="error">Please set your own upgrade key first. / '
       . 'Bitte zuerst einen eigenen Upgrade-Schl&uuml;ssel festlegen.</font></p>';
    echo '<p>In shared/global_constants.php: <code>define("OBIB_UPGRADE_KEY", "...");</code><br>'
       . 'At least 12 characters, not "Your_own_Upgrade_Key". / '
       . 'Mindestens 12 Zeichen, nicht "Your_own_Upgrade_Key".</p>';
}

/**********************************************************************************
 * Returns true if $given matches OBIB_UPGRADE_KEY
 * (set in shared/global_constants.php).
 **********************************************************************************/
function obibUpgradeKeyValid($given)
{
    if (obibUpgradeKeyIsWeak() || is_array($given)) {
        return false;
    }
    if (obibKeyEquals(OBIB_UPGRADE_KEY, $given)) {
        return true;
    }
    // Wrong key: wait a few seconds, so the key cannot be guessed quickly
    // by trying many keys. (The attempt counter in install/index.php is
    // sent by the browser and can easily be reset, so it does not help.)
    sleep(3);
    return false;
}

/**********************************************************************************
 * Returns the upgrade key sent with the form ('' if missing).
 **********************************************************************************/
function obibPostedUpgradeKey()
{
    if (isset($_POST['upgradekey']) && !is_array($_POST['upgradekey'])) {
        return (string) $_POST['upgradekey'];
    }
    return '';
}
?>
