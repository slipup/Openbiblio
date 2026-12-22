<?php
/*
 * This file is part of a copyrighted work; it is distributed with NO WARRANTY.
 * See the file COPYRIGHT.html for more details.
 */

/**
 * **************************************************************************
 * Installation-specific settings (upgrade key, error details, ...) are set
 * in database_constants.php, so that this file can simply be replaced on
 * every update. The defaults below only apply if database_constants.php
 * does not set a value (e.g. an older database_constants.php).
 * ***************************************************************************
 */
require_once(__DIR__ . '/../database_constants.php');
if (!defined('OBIB_UPGRADE_KEY')) {
    // empty = no key: install and update are refused until it is set
    define('OBIB_UPGRADE_KEY', '');
}
if (!defined('OBIB_SHOW_ERROR_DETAILS')) {
    define('OBIB_SHOW_ERROR_DETAILS', false);
}
if (!defined('OBIB_PWD_FORGOTTEN_KEY')) {
    // only used if no secure random source is available
    define('OBIB_PWD_FORGOTTEN_KEY', 'Cofz4#3HuR=8y3');
}



/**
 * **************************************************************************
 * result types:
 * OBIB_ASSOC - associative array result type
 * OBIB_NUM - numeric array result type
 * OBIB_BOTH - both assoc and numeric array result type
 * ***************************************************************************
 */
define("OBIB_ASSOC", "1");
define("OBIB_NUM", "2");
define("OBIB_BOTH", "3");

/**
 * **************************************************************************
 * search types:
 * OBIB_SEARCH_TITLE
 * OBIB_SEARCH_AUTHOR
 * OBIB_SEARCH_SUBJECT
 * ***************************************************************************
 */
define("OBIB_SEARCH_BARCODE", "1");
define("OBIB_SEARCH_TITLE", "2");
define("OBIB_SEARCH_AUTHOR", "3");
define("OBIB_SEARCH_SUBJECT", "4");
define("OBIB_SEARCH_NAME", "5");
define("OBIB_SEARCH_CALLNO", "6");
define("OBIB_SEARCH_KEYWORD", "7");
define("OBIB_SEARCH_ALL", "8");

/**
 * **************************************************************************
 * Misc.
 * system constants
 * ***************************************************************************
 */
define("OBIB_CODE_VERSION", "0.8.3a");
define("OBIB_LATEST_DB_VERSION", "0.8.3");
define("OBIB_DEFAULT_STATUS", "in");
define("OBIB_STATUS_IN", "in");
define("OBIB_STATUS_OUT", "out");
define("OBIB_STATUS_ON_LOAN", "ln");
define("OBIB_STATUS_ON_ORDER", "ord");
define("OBIB_STATUS_SHELVING_CART", "crt");
define("OBIB_STATUS_ON_HOLD", "hld");
define("OBIB_STATUS_ON_PRESENCE", "pre");
define("OBIB_MBR_CLASSIFICATION_JUVENILE", "j");
define("OBIB_DEMO_FLG", false);
define("OBIB_HIGHLIGHT_I18N_FLG", false);
define("OBIB_SEARCH_MAXPAGES", 1000);

define("OBIB_MYSQL_DATETIME_TYPE", "datetime");
define("OBIB_MYSQL_DATETIME_FORMAT", "Y-m-d H:i:s");
define("OBIB_MYSQL_DATE_TYPE", "date");
define("OBIB_MYSQL_DATE_FORMAT", "Y-m-d");

define("OBIB_BARCODE_RE", '/^[A-Za-z0-9._\/\-]+$/');

define("OBIB_LOCALE_ROOT", "../locale");

# Not fully implemented yet.
define("DB_TABLENAME_PREFIX", "");
?>
