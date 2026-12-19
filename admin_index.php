<?php session_start(); ?>
<?php
include_once('inc/settings.php');
db_connect();
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Immortal Minions - Administrator Control Panel</title>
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
            if ($id == 0 || $_SESSION['admin'] != 1) {
                ?>
                <br>You Must Log-In to view this Page:<br>
                <?php
            } else {
                ?>
                <h2>Administrator Control Panel</h2>
                - <a href="admin_update_class.php">Update class</a><br>
                - <a href="admin_update_class_by_file.php">Update class by file</a><br>
                - <a href="admin_insert_data.php">Insert data</a><br>
                - <a href="admin_messages.php">Contact messages</a><br>
                <?php
            }
            ?>
        </div>

        <?php
        include('footer.php');
        ?>
    </body>
</html>
