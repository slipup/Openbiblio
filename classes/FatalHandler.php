<?php
/* This file is part of a copyrighted work; it is distributed with NO WARRANTY.
 * See the file COPYRIGHT.html for more details.
 */

/* error is the only required method */
class FatalHandler {
  /* FIXME - Internationalize this stuff */

  /* Error details (SQL, database message, backtrace with arguments) are only
   * shown on the page if OBIB_SHOW_ERROR_DETAILS is true (see
   * shared/global_constants.php). Otherwise they are written to the server's
   * error log: the backtrace contains the arguments of every function call,
   * e.g. passwords during login, and the SQL shows the database structure. */
  function showDetails() {
    return defined('OBIB_SHOW_ERROR_DETAILS') && OBIB_SHOW_ERROR_DETAILS;
  }
  function logDetails($text) {
    error_log('OpenBiblio: ' . $text . ' | ' . $this->backTraceText(false));
  }
  function hiddenDetailsNote() {
    echo "<p>The details were written to the error log of the web server. / "
       . "Die Details stehen im Fehlerprotokoll des Webservers.</p>\n";
  }

  function internalError($msg) {
    echo "<h1>Internal Error - You've Probably Found a Bug</h1>\n";
    echo "<p>Please give all the information on this page to your support personnel.</p>\n";
    echo "<p>".H($msg)."</p>\n";
    if ($this->showDetails()) {
      $this->printBackTrace();
    } else {
      $this->logDetails('Internal Error: ' . $msg);
      $this->hiddenDetailsNote();
    }
    exit(1);
  }
  function dbError($sql, $msg, $dberror) {
    echo "<h1>Database Query Error - You've Probably Found a Bug</h1>\n";
    echo "<h2>".H($msg)."</h2>\n";
    echo "<p>Please give all the information on this page to your support personnel.</p>\n";
    if ($this->showDetails()) {
      echo "<p>Query ".H($sql)." failed.  The DBMS said this:</p>\n";
      echo "<pre>".H($dberror)."</pre>";
      $this->printBackTrace();
    } else {
      $this->logDetails('Database Error: ' . $msg . ' | Query: ' . $sql . ' | DBMS: ' . $dberror);
      $this->hiddenDetailsNote();
    }
    exit(1);
  }
  function error($msg) {
    echo "<h1>Fatal Error</h1>\n";
    echo "<h2>".H($msg)."</h2>\n";
    if ($this->showDetails()) {
      $this->printBackTrace();
    } else {
      $this->logDetails('Fatal Error: ' . $msg);
      $this->hiddenDetailsNote();
    }
    exit(1);
  }
  /* Backtrace as one line of text for the error log, without arguments */
  function backTraceText($withArgs) {
    if (!function_exists('debug_backtrace')) {
      return '';
    }
    $lines = array();
    foreach (debug_backtrace() as $frame) {
      $line = (isset($frame['file']) ? $frame['file'] : '?file?') . ':'
            . (isset($frame['line']) ? $frame['line'] : '?line?') . ' ';
      if (isset($frame['class']) and isset($frame['type'])) {
        $line .= $frame['class'] . $frame['type'];
      }
      if (isset($frame['function'])) {
        $line .= $frame['function'] . '()';
      }
      $lines[] = $line;
    }
    return implode(' < ', $lines);
  }
  function printBackTrace() {
    if (function_exists('debug_backtrace')) {
      echo "<h2>Debug Backtrace (most recent call first):</h2>\n";
      echo '<pre>';
      foreach(debug_backtrace() as $frame) {
        # As usual, PHP makes things more complicated.  This time by
        # deciding that all elements of the stack frame are optional.  Sigh.
        if (isset($frame['file'])) {
          echo H($frame['file'].':');
        } else {
          echo '?file?:';
        }
        if (isset($frame['line'])) {
          echo H($frame['line'].' ');
        } else {
          echo '?line? ';
        }
        if (isset($frame['class']) and isset($frame['type'])) {
          echo H($frame['class'].$frame['type']);
        }
        if (isset($frame['function'])) {
          echo H($frame['function'].'(');
          if (isset($frame['args'])) {
            $args = array();
            foreach ($frame['args'] as $a) {
              array_push($args, var_export($a, true));
            }
            echo H(implode(', ', $args));
          } else {
            echo '???';
          }
          echo ')';
        }
        echo "\n";
      }
      echo '</pre>';
    }
  }
}

?>