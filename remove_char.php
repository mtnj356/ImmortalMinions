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

        if ($id == 0) {
            login_form("remove_char.php");
        } else {
            if (isset($_POST['vis'])) {
                $sql = "UPDATE characters SET player_id=0 WHERE player_id=" . (int) $id . " AND id=" . (int) $_POST['rem_id'];
                $res = safe_query($sql);
                ?>
                Character Removed<br>
                <a href="usercp.php">Return to Control Panel</a>
                <?php
                } else {
                $sql = "SELECT id, name FROM characters WHERE player_id=$id ORDER BY LCASE(name)";
                $chars = safe_query($sql);
                ?>
                <form action="remove_char.php" method="post">
                    Select A Character to Remove:
                    <select name="rem_id">
                        <?php
                        while ($char = $chars->fetch_array(MYSQLI_NUM)) {
                            ?>
                            <option value="<?php echo $char[0]; ?>"><?php echo $char[1]; ?></option>
                            <?php
                        }
                        ?>
                    </select>
                    <input type="submit" value="Remove">
                    <input type="hidden" name="vis" value="1">
                </form>
                <?php
            }
        }

        include('footer.php');
        ?>

    </body>
</html>