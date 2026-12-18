<?php
include_once('inc/settings.php');
db_connect();

$artie_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$artifact = '';
$artie_row = null;
if ($artie_id > 0) {
    $res = safe_query("SELECT artifact,l0,l1,l2,l3,l4,l5,l6,l7,l8,l9,l10 FROM artifacts WHERE id=$artie_id");
    $artie_row = $res->fetch_array(MYSQLI_ASSOC);
}
if (!$artie_row) {
    http_response_code(404);
    $page_title = 'Artifact not found - Immortal Minions';
    $page_description = 'Dark Age of Camelot artifact database from the Immortal Minions guild.';
} else {
    $artifact = $artie_row['artifact'];
    $page_title = $artifact . ' - Dark Age of Camelot Artifact | Immortal Minions';
    $lvl0 = trim(preg_replace('/\s+/', ' ', (string) $artie_row['l0']));
    $page_description = 'Dark Age of Camelot artifact ' . $artifact . ': bonuses at every level, 0 to 10.';
    if ($lvl0 !== '' && $lvl0 !== 'n/a') {
        $page_description .= ' Level 0: ' . $lvl0;
    }
    if (strlen($page_description) > 158) {
        $page_description = rtrim(substr($page_description, 0, 155)) . '...';
    }
}
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title><?php echo htmlspecialchars($page_title); ?></title>
        <?php
        include('common_head.php');
        ?>
    </head>
    <body>


        <?php
        include('header.php');
        ?>

        <div class="container">
            <?php if (!$artie_row) { ?>
            <h2>Artifact not found</h2>
            <p><a href="artifact.php">Back to the artifact list</a></p>
            <?php } else { ?>
            <h1><?php echo htmlspecialchars($artifact); ?></h1>
            <p>Dark Age of Camelot artifact bonuses by level. <a href="artifact.php">All artifacts</a></p>
            <table cellpadding="0" cellspacing="0" border="0" width="100%">


                <?php
//artifact info (already loaded above)
                $arties = array($artie_row);

                foreach ($arties as $artie) {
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
            <?php } ?>

        </div>

<?php include('footer.php'); ?>

    </body>

</html>
