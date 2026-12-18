<?php
include_once('inc/settings.php');
db_connect();
?>

<!DOCTYPE HTML>
<html>
    <head>
        <title>Immortal Minions - Dark Age of Camelot Guild</title>
        <?php include("common_head.php"); ?>
    </head>

    <body>
        <?php include('header.php'); ?>


        <div class="container">
            <div class="row">
                <div class="col-md-2">
                    <h3>Site Navigation</h3>

                    Guild Information
                    <ul>
                        <li>
                            <a href="index.php">Home</a> 
                        </li>
                        <li>
                            <a href="players.php">Guild Roster</a>
                        </li>
                        <li>
                            <a href="http://search.camelotherald.com/#/guild/U9qrrHOIY6w">Herald Guild Roster</a>
                        </li>
                        <li>
                            <a href="usercp.php">Player Login</a>
                        </li>
                    </ul>

                    Tools/Info
                    <ul>
                        <li>
                            <a href="new_armor.php">Sigil Armor</a>
                        </li>
                        <li>
                            <a href="master_levels.php">Master Level Paths </a>
                        </li>
                    </ul>
                    Projects
                    <ul>
                        <li>
                            <a class="nav_link" href="artifact.php">Artifacts</a>
                        </li>
                    </ul>

                    Links
                    <ul>
                        <li>
                            <a href="http://apothecary.daoc-sites.info/">Alchemy Guide</a>
                        </li>
                        <li>
                            <a href="http://camelot.allakhazam.com/">Allakhazam</a>
                        </li>
                        <li>
                            <a href="http://camelot.allakhazam.com/quests.html">DAoC Quests</a>
                        </li>
                    </ul>

                </div>
                <div class="col-md-5">
                    <h3>Top RP holders</h3>
                    <?php include('top_players.php'); ?>
                </div>                    
                <div class="col-md-5">
                    <h3>Top Crafters</h3>
                    <?php include('crafters.php'); ?>
                </div>                
            </div>
        </div>

        <?php include('footer.php'); ?>

    </body>
</html>