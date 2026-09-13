<?php
session_start();
$_SESSION = array();
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 42000, '/');
}
session_destroy();
include_once("inc/settings.php");
db_connect();
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Immortal Minions - Logout</title>
<?php include("common_head.php"); ?>
    </head>

    <body>
<?php include("header.php"); ?>
        <div class="container">
            <center>
            <h1>Logged Out!</h1>
            <p>You are Now Logged Out! Thank You!</p>
            </center>
        </div>
        <footer>
            <?php include("footer.php"); ?>
        </footer>
    </body>
</html>
