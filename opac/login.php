<?php
/*
 * This file is part of a copyrighted work; it is distributed with NO WARRANTY.
 * See the file COPYRIGHT.html for more details.
 */
$tab = "opac";
require_once ("../shared/common.php");
require_once ("../opac/MemberLoginQuery.php");
require_once ("../classes/MemberQuery.php");
require_once ("../functions/errorFuncs.php");
require_once ("../classes/Localize.php");
$loc = new Localize(OBIB_LOCALE, $tab);

# ****************************************************************************
# * Checking for post vars. Go back to form if none found.
# ****************************************************************************
$pageErrors = array();
if (count($_POST) == 0) {
    header("Location: ../opac/loginform.php");
    exit();
}

# ****************************************************************************
# * Username edits
# ****************************************************************************
$username = $_POST["username"];
if ($username == "") {
    $error_found = true;
    $pageErrors["username"] = $loc->getText("MemberID is required.");
}

# ****************************************************************************
# * Password edits
# ****************************************************************************
$error_found = false;
$pwd = $_POST["pwd"];
if (str_replace(' ', '', $pwd) == "") {
    $error_found = true;
    $pageErrors["pwd"] = $loc->getText("Password is required.");
} else {
    $mbrQ = new MemberQuery();
    $mbrQ->connect_e();
    $mbrQ->execSearch(OBIB_SEARCH_BARCODE, $username, 1, $login = TRUE);
    if ($mbrQ->getRowCount() == 1) {
        $mbr = $mbrQ->fetchMember();
        if (OBIB_MBR_ACCOUNT_ONLINE == FALSE) {
            $error_found = true;
            $pageErrors["common"] = "Member-Login is deactivated!";
        } else {
            // Password timout query
            $PwdTimeout = new DateTimeImmutable($mbr->getPwdTimeout());
            $PwdTimeon = $PwdTimeout->add(new DateInterval('PT' . OBIB_PWD_TIMEOUT . 'M'));
            $timeCurrent = new DateTime("now");
            if ($PwdTimeon == $timeCurrent || $PwdTimeon < $timeCurrent) {
                $mbrLgQ = new MemberLoginQuery();
                $mbrLgQ->connect_e();
                $pwdHash = $mbrLgQ->verifySignon($mbr->getMbrid());
                if ($mbrLgQ->errorOccurred()) {
                    displayErrorPage($mbrLgQ);
                }
                if (isset($pwdHash->num_rows) == 1) {
                    $validatepassword = '';
                    $validatepassword = password_verify($pwd, $mbr->_pwd);
                    if ($validatepassword == 1) {
                        $row = TRUE;
                    } else {
                        $row = FALSE;
                    }
                }
                $mbrLgQ->close();
                if ($row == false) {
                    $error_found = true;
                    $pageErrors["common"] = "Invalid Login!";
                    # The attempts are counted in the database, not in the session:
                    # a session counter could be bypassed by sending no cookie.
                    $login_failures = $mbrQ->addLoginFailure($username);
                    # Suspend userid if there are too many login attempts
                    if ($login_failures >= OBIB_LOGIN_ATTEMPTS ) {
                        $mbrQ->LoginTimeoutMember($username);
                        $mbrQ->close();
                        $_SESSION["loginPage"] = $tab;
                        header("Location: ../shared/timeout.php");
                        exit();
                    }
                } else {
                    $token = obibRandomInt(1, 2147483647);
                    # Successful login: reset the counter of failed logins
                    $mbrQ->resetLoginFailures($mbr->getMbrid());
                    $mbrQ->close();

                    # **************************************************************************
                    # * New session id after a successful login (protection against
                    # * session fixation: an id known before the login becomes worthless)
                    # **************************************************************************
                    session_regenerate_id(true);

                    # **************************************************************************
                    # * Destroy form values and errors and reset signon variables
                    # **************************************************************************
                    unset($_SESSION["postVars"]);
                    unset($_SESSION["pageErrors"]);

                    $_SESSION["mbrid"] = $mbr->getMbrid();
                    $_SESSION["mbrFirstName"] = $mbr->getFirstName();
                    $_SESSION["mbrLastName"] = $mbr->getLastName();
                    $_SESSION["mbrtoken"] = $token;
                    $_SESSION["mbrloginAttempts"] = 0;
                    header("Location: ../opac/mbr_account.php?mbrid=" . U($mbr->getMbrid()));
                    exit();
                }
            } else {
                #****************************************************************************
                #*  Redirect of a message if timeout due to too frequent incorrect login
                #****************************************************************************
                $_SESSION["loginPage"] = $tab;
                header("Location: ../shared/timeout.php");
                exit();
            }
        }
    } else {
        $mbrQ->close();
        $error_found = true;
        $pageErrors["common"] = "Invalid Logon. Maybe you don't have a password? Please ask the Staff!";
    }
}

# ****************************************************************************
# * Redirect back to form if error occured
# ****************************************************************************
if ($error_found == true) {
    # Wait a moment after a failed login (wrong password or unknown user),
    # so passwords cannot be tried quickly one after another.
    sleep(2);
    $_SESSION["postVars"] = $_POST;
    $_SESSION["pageErrors"] = $pageErrors;
    header("Location: ../opac/loginform.php");
    exit();
}

if (! isset($_SESSION["returnPage"]) || ($_SESSION["returnPage"] == "")) {
    $_SESSION["returnPage"] = '../opac/loginform.php';
}

header("Location: " . $_SESSION["returnPage"]);
exit();

?>
