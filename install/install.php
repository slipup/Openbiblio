<?php
/* This file is part of a copyrighted work; it is distributed with NO WARRANTY.
 * See the file COPYRIGHT.html for more details.
 */
 
  $doing_install = true;
  require_once("../shared/common.php");
  
  if (count($_POST) == 0) {
    header("Location: ../install/index.php");
    exit();
  }

  require_once("../classes/InstallQuery.php");
  require_once("../install/installGuard.php");

  $locale = 'en';
  $installTestData = false;
  
  if (isset($_POST['locale'])) {
    if (!preg_match('/^[-_a-zA-Z0-9]+$/', $_POST['locale'])) {
      (new Fatal)->internalError("Bad locale name.");
    }
    $locale = $_POST['locale'];
  }
  if (isset($_POST['installTestData'])) {
    $installTestData = ($_POST["installTestData"] == "yes");
  }
  
  include("../install/header.php");
  obibStopIfInstallLocked();
?>
<br>
<h1>OpenBiblio Installation:</h1>

<?php

  #************************************************************************************
  #* A fresh install deletes all data and creates the admin user admin/admin.
  #* Therefore the upgrade key (OBIB_UPGRADE_KEY in shared/global_constants.php)
  #* is required, as for an update.
  #************************************************************************************
  $upgradekey = obibPostedUpgradeKey();
  if (!obibUpgradeKeyValid($upgradekey)) {
    echo '<p><font class="error">Wrong upgrade key. / Falscher Upgrade-Schl&uuml;ssel.</font></p>';
    echo '<p>The key is set in OBIB_UPGRADE_KEY in shared/global_constants.php. / '
       . 'Der Schl&uuml;ssel steht in OBIB_UPGRADE_KEY in shared/global_constants.php.</p>';
    echo '<p><a href="../install/index.php">Back / Zur&uuml;ck</a></p>';
    include("../install/footer.php");
    exit();
  }

  # testing connection and current version
  $installQ = new InstallQuery();
  $err = $installQ->connect_e();
  if ($err) {
    (new Fatal)->dbError($err->sql, $err->msg, $err->dberror);
  }
  $version = $installQ->getCurrentDatabaseVersion();
  echo "Database connection is good.<br>\n";

  #************************************************************************************
  #* show warning message if database exists.
  #************************************************************************************
  if ($version) {
    if (!isset($_POST["confirm"]) or ($_POST["confirm"] != "yes")){
      ?>
        <form method="POST" action="../install/install.php">
        OpenBiblio (version <?php echo H($version);?>) is already installed.
        Are you sure you want to delete all library data and create new OpenBiblio
        tables?<br>
        <input type="hidden" name="confirm" value="yes">
        <input type="hidden" name="upgradekey" value="<?php echo H($upgradekey); ?>">
        <input type="hidden" name="locale" value="<?php echo H($locale); ?>">
        <input type="hidden" name="installTestData" value="<?php if (isset($_POST["installTestData"])) echo "yes"; ?>">
        <input type="submit" value="Continue">
        <input type="button" onClick="self.location='../install/cancel_msg.php'" value="Cancel">
        </form>
      <?php
      if (isset($setQ)) {
        $setQ->close();
      }
      include("../install/footer.php");
      exit();
    }
  }
  echo "Building OpenBiblio tables, please wait...<br>\n";
  
  # The SQL files for a fresh install exist for 0.8.1. Newer database versions
  # are reached with the normal upgrade steps (see UpgradeQuery).
  $installQ->freshInstall($locale, $installTestData, '0.8.1');
  if (OBIB_LATEST_DB_VERSION != '0.8.1') {
    require_once("../classes/UpgradeQuery.php");
    $upgradeQ = new UpgradeQuery();
    list($notices, $error) = $upgradeQ->performUpgrade_e();
    $upgradeQ->close();
    if ($error) {
      echo H($error->toStr());
      include("../install/footer.php");
      exit();
    }
  }
  $installQ->close();
  $version = $installQ->getCurrentDatabaseVersion();
  if ($version) {
    ?>
<br>
OpenBiblio tables have been created successfully!<br>
OpenBiblio database version: <?php echo H($version);?><br>
<a href="../home/index.php">start using OpenBiblio</a>
  <?php
    obibInstallLockAndReport();
  } ?>


<?php include("../install/footer.php"); ?>
