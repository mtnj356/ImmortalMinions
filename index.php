<?php
include_once('inc/settings.php');
db_connect();
?>
<!DOCTYPE HTML>
<html lang="en">
    <head>
        <title>Immortal Minions - Dark Age of Camelot Guild</title>
        <?php $page_description = "Immortal Minions, a Dark Age of Camelot guild: guild roster, top realm point earners and crafters, artifact bonuses, sigil armor and master level paths."; include("common_head.php"); ?>
    </head>

    <body>
        <?php include('header.php'); ?>

        <div class="container">

            <div class="im-intro">
                <h1>Welcome to Immortal Minions</h1>
                <p>
                    Immortal Minions is a Dark Age of Camelot guild. This site tracks our roster,
                    realm points and crafting skills, and keeps reference tables for artifacts,
                    sigil armor and master level paths.
                </p>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <div class="im-card">
                        <h3>Site Navigation</h3>

                        <h4>Guild</h4>
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li><a href="players.php">Guild Roster</a></li>
                            <li><a href="http://search.camelotherald.com/#/guild/U9qrrHOIY6w">Herald Guild Roster</a></li>
                            <li><a href="usercp.php">Member Login</a></li>
                        </ul>

                        <h4>DAoC Tools</h4>
                        <ul>
                            <li><a href="artifact.php">Artifacts</a></li>
                            <li><a href="new_armor.php">Sigil Armor</a></li>
                            <li><a href="master_levels.php">Master Level Paths</a></li>
                        </ul>

                        <h4>Other Games</h4>
                        <ul>
                            <li><a href="war/">Warhammer Online Roster</a></li>
                        </ul>

                        <h4>Links</h4>
                        <ul>
                            <li><a href="http://apothecary.daoc-sites.info/">Alchemy Guide</a></li>
                            <li><a href="http://camelot.allakhazam.com/">Allakhazam</a></li>
                            <li><a href="http://camelot.allakhazam.com/quests.html">DAoC Quests</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="im-card">
                        <h3>Top RP Holders</h3>
                        <?php include('top_players.php'); ?>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="im-card">
                        <h3>Top Crafters</h3>
                        <?php include('crafters.php'); ?>
                    </div>
                </div>
            </div>
        </div>

        <?php include('footer.php'); ?>
    </body>
</html>
