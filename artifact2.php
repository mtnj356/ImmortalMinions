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
    // neighbouring artifacts for previous / next links
    $prev = select_row("SELECT id, artifact FROM artifacts WHERE id < $artie_id ORDER BY id DESC LIMIT 1");
    $next = select_row("SELECT id, artifact FROM artifacts WHERE id > $artie_id ORDER BY id ASC LIMIT 1");
}
?>
<!DOCTYPE HTML>
<html lang="en">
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

            <table class="im-stats">
                <?php
                for ($i = 0; $i <= 10; $i++) {
                    $v = trim((string) $artie_row['l' . $i]);
                    $na = ($v === '' || strtolower($v) === 'n/a');
                    ?>
                    <tr<?php echo $na ? ' class="na"' : ''; ?>><th scope="row">Level <?php echo $i; ?></th><td><?php echo $na ? '&mdash;' : htmlspecialchars($v); ?></td></tr>
                    <?php
                }
                ?>
            </table>

            <div class="im-pager">
                <span><?php if ($prev) { ?><a href="artifact2.php?id=<?php echo (int) $prev[0]; ?>">&laquo; <?php echo htmlspecialchars($prev[1]); ?></a><?php } ?></span>
                <span><?php if ($next) { ?><a href="artifact2.php?id=<?php echo (int) $next[0]; ?>"><?php echo htmlspecialchars($next[1]); ?> &raquo;</a><?php } ?></span>
            </div>
            <?php } ?>

        </div>

<?php include('footer.php'); ?>

    </body>

</html>
