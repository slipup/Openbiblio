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
/**********************************************************************************
 * Lock file install/install.lock
 * After a successful install or update the current program version
 * (OBIB_CODE_VERSION) is written to install/install.lock. As long as the file
 * contains the current version, all install and update pages are locked.
 * If a new version of OpenBiblio is copied over the old one, the file still
 * contains the old version, so the update is possible again (with key).
 * To run the install of the same version again, delete install/install.lock.
 **********************************************************************************/
function obibInstallLockFile()
{
    return dirname(__FILE__) . '/install.lock';
}

/**********************************************************************************
 * Returns true if install/install.lock exists and contains the current version.
 **********************************************************************************/
function obibInstallIsLocked()
{
    $file = obibInstallLockFile();
    if (!is_file($file)) {
        return false;
    }
    $lockedVersion = trim((string) @file_get_contents($file));
    return $lockedVersion == OBIB_CODE_VERSION;
}

/**********************************************************************************
 * Writes install/install.lock with the current version.
 * Returns true on success, false if the file could not be written.
 **********************************************************************************/
function obibInstallWriteLock()
{
    $result = @file_put_contents(obibInstallLockFile(), OBIB_CODE_VERSION . "\n");
    return $result !== false;
}

/**********************************************************************************
 * Writes the lock file and prints a notice whether this worked.
 **********************************************************************************/
function obibInstallLockAndReport()
{
    if (obibInstallWriteLock()) {
        echo '<p class="info">The install directory is now locked (install/install.lock). / '
           . 'Der Ordner install/ ist jetzt gesperrt (install/install.lock).</p>';
    } else {
        echo '<p><font class="error">install/install.lock could not be written. Please delete '
           . 'the directory install/ now or protect it. / install/install.lock konnte nicht '
           . 'geschrieben werden. Bitte den Ordner install/ jetzt l&ouml;schen oder sperren.</font></p>';
    }
}

/**********************************************************************************
 * Stops the page with a notice if the install directory is locked.
 * Must be called after install/header.php has been included.
 **********************************************************************************/
function obibStopIfInstallLocked()
{
    if (!obibInstallIsLocked()) {
        return;
    }
    echo '<div class="content">';
    echo '<h2>OpenBiblio ' . H(OBIB_CODE_VERSION) . '</h2>';
    echo '<p class="info">Install and update are completed, this directory is locked. / '
       . 'Installation bzw. Update sind abgeschlossen, dieser Ordner ist gesperrt.</p>';
    echo '<p>To run the install again, delete the file install/install.lock (e.g. via FTP). '
       . 'After copying a new version of OpenBiblio, the update is possible again automatically. / '
       . 'Um die Installation erneut auszuf&uuml;hren, die Datei install/install.lock l&ouml;schen '
       . '(z.&nbsp;B. per FTP). Nach dem Einspielen einer neuen OpenBiblio-Version ist das Update '
       . 'automatisch wieder m&ouml;glich.</p>';
    echo '<p><a href="../home/index.php">OpenBiblio</a></p>';
    echo '</div>';
    include(dirname(__FILE__) . '/footer.php');
    exit();
}
?>
