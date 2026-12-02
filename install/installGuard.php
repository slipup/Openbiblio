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
 * Returns true if $given matches OBIB_UPGRADE_KEY
 * (set in shared/global_constants.php).
 **********************************************************************************/
function obibUpgradeKeyValid($given)
{
    if (!defined('OBIB_UPGRADE_KEY') || is_array($given)) {
        return false;
    }
    return obibKeyEquals(OBIB_UPGRADE_KEY, $given);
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
