<?php
/* This file is part of a copyrighted work; it is distributed with NO WARRANTY.
 * See the file COPYRIGHT.html for more details.
 */
 
/*********************************************************************************
 * Displays the error page
 * @param Query $query Query object containing query error parameters.
 * @return void
 * @access public
 *********************************************************************************
 */
function displayErrorPage($query){
  # SQL and database messages only in the page source if
  # OBIB_SHOW_ERROR_DETAILS is true, otherwise in the server's error log
  # (they show the database structure to anybody).
  if (defined('OBIB_SHOW_ERROR_DETAILS') && OBIB_SHOW_ERROR_DETAILS) {
    echo "\n<!-- db_errno = ".H($query->getDbErrno())."-->\n";
    echo "<!-- db_error = ".H($query->getDbError())."-->\n";
    echo "<!-- SQL = ".H($query->getSQL())."-->\n";
  } else {
    error_log('OpenBiblio: ' . $query->getError() . ' | errno: ' . $query->getDbErrno()
              . ' | DBMS: ' . $query->getDbError() . ' | SQL: ' . $query->getSQL());
  }
  exit(H($query->getError()));
}
?>
