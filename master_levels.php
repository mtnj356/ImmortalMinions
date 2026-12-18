<?php
include_once('inc/settings.php');
db_connect();
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Dark Age of Camelot Master Level Paths | Immortal Minions</title>
        <?php $page_description = "Dark Age of Camelot master level paths by class, from the Immortal Minions guild."; include("common_head.php"); ?>
    </head>
    <body>
        <?php include("header.php"); ?>
        
        <div class="container">

        <?php
        // Performing SQL query
        $query = 'SELECT * FROM master_levels ORDER BY class';
        $result = $mysqli->query($query) or die('Query failed: ' . mysql_error());

        // Printing results in HTML
        echo "<div align='center'>";
        echo "<TABLE cellpadding='3' cellspacing='0' width='75%'>";
        while ($line = $result->fetch_array(MYSQLI_ASSOC)) {
            echo "\t<tr>\n";
            foreach ($line as $col_value) {
                echo "\t\t<td class='lft_bdr2 bot_bdr2 top_bdr2 rgt_bdr2'>$col_value</td>\n";
            }
            echo "\t</tr>\n";
        }
        echo "</table>\n";
        echo "</div>";

        // Free resultset
        $result->free();
        ?>
            
            </div>

        <?php include("footer.php"); ?>

    </body>

</html>    