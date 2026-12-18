<?php
include_once('inc/settings.php');
db_connect();
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Immortal Minions - Guild Roster - Detail</title>
        <?php
        include('common_head.php');
        ?>

    <body>


        <?php
        include('header.php');
        ?>

        <div class="container">
            <?php
            $artie_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

//get artie
            if ($artie_id > 0) {
                $sql = "SELECT artifact from artifacts"
                        . " WHERE id=$artie_id";
                list($artifact) = select_row($sql);
            } else {
                $name = "Other Arties";
                $main = 0;
            }
            ?>

            <h2><?php echo $artifact; ?>:</h2>
            <table cellpadding="0" cellspacing="0" border="0" width="100%">


                <?php
//get artifact info
                $sql = "SELECT artifact,l0,l1,l2,l3,l4,l5,l6,l7,l8,l9,l10"
                        . " FROM artifacts WHERE id=$artie_id";
                $arties = safe_query($sql);

                while ($artie = $arties->fetch_array(MYSQLI_ASSOC)) {
                    ?>	

                    <tr><td class="top_bdr2 lft_bdr2 bot_bdr2">Artifact</td><td class="top_bdr bot_bdr lft_bdr rgt_bdr"><?php echo $artie['artifact']; ?></td></tr>
                    <tr><td class="top_bdr2 lft_bdr2 bot_bdr2">lvl0</td><td class="bot_bdr lft_bdr rgt_bdr"><?php echo $artie['l0']; ?></td></tr>
                    <tr><td class="top_bdr2 lft_bdr2 bot_bdr2">lvl1</td><td class="bot_bdr lft_bdr rgt_bdr"><?php echo $artie['l1']; ?></td></tr>
                    <tr><td class="top_bdr2 lft_bdr2 bot_bdr2">lvl2</td><td class="bot_bdr lft_bdr rgt_bdr"><?php echo $artie['l2']; ?></td></tr>
                    <tr><td class="top_bdr2 lft_bdr2 bot_bdr2">lvl3</td><td class="bot_bdr lft_bdr rgt_bdr"><?php echo $artie['l3']; ?></td></tr>
                    <tr><td class="top_bdr2 lft_bdr2 bot_bdr2">lvl4</td><td class="bot_bdr lft_bdr rgt_bdr"><?php echo $artie['l4']; ?></td></tr>
                    <tr><td class="top_bdr2 lft_bdr2 bot_bdr2">lvl5</td><td class="bot_bdr lft_bdr rgt_bdr"><?php echo $artie['l5']; ?></td></tr>
                    <tr><td class="top_bdr2 lft_bdr2 bot_bdr2">lvl6</td><td class="bot_bdr lft_bdr rgt_bdr"><?php echo $artie['l6']; ?></td></tr>
                    <tr><td class="top_bdr2 lft_bdr2 bot_bdr2">lvl7</td><td class="bot_bdr lft_bdr rgt_bdr"><?php echo $artie['l7']; ?></td></tr>
                    <tr><td class="top_bdr2 lft_bdr2 bot_bdr2">lvl8</td><td class="bot_bdr lft_bdr rgt_bdr"><?php echo $artie['l8']; ?></td></tr>
                    <tr><td class="top_bdr2 lft_bdr2 bot_bdr2">lvl9</td><td class="bot_bdr lft_bdr rgt_bdr"><?php echo $artie['l9']; ?></td></tr>
                    <tr><td class="top_bdr2 lft_bdr2 bot_bdr2">lvl10</td><td class="bot_bdr lft_bdr rgt_bdr"><?php echo $artie['l10']; ?></td></tr>

    <?php
}
?>

            </table>

        </div>

<?php include('footer.php'); ?>

    </body>

</html>
