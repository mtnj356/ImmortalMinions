<?php session_start(); ?>
<?php
include_once('inc/settings.php');
db_connect();
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Immortal Minions - Player Control Panel</title>
        <?php
        include('common_head.php');
        ?>
    </head>
    <body>

        <?php
        include('header.php');
        $id = check_login();
        ?>

        <div class="container">

            <?php
            if ($id == 0) {
                ?>
                <form action="<?php echo isset($action); ?>" method="post">
                    <br>You Must Log-In to view this Page:<br>
                    <table cellpadding="3" cellspacing="3" border="0">
                        <tr><td>Login:</td>
                            <td><input type="text" name="user"></td></tr>
                        <tr><td>Password:</td>
                            <td><input type="password" name="pass"></td></tr>
                        <tr><td colspan="2">
                                <input type="submit" value="login"></td></tr>
                    </table>
                    <input type="hidden" name="try" value="1">
                </form>
                <?php
            } else {
                srand((double) microtime() * 1000000);
                ?>
                <h2>User Control Panel</h2>
                - <a href="add_char.php">Add Characters</a><br>
                - <a href="remove_char.php">Remove Characters</a><br>
                - <a href="logout.php">Log Out</a><br>
    <?php
    if ($_SESSION['admin'] == 1) {
        ?>
                    - <a href="admin_index.php">Administrator Page</a><br>
                    <?php
                }
            }
            ?>

        </div>

<?php
include('footer.php');
?>
    </body>
</html>
