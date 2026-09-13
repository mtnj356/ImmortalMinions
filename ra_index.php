<?php
/**
 * @author Mike Nelson
 * @date 03/04/2016
 * @version 0.1
 * @copyright 2015
 */
include("inc/settings.php");
db_connect();
?>

<!DOCTYPE html>
<head>
    <title>Immortal Minions - DAoC Realm Ability Calculator</title>
    <?php include('common_head.php'); ?>

    <link href="chargen.css" rel="stylesheet" type="text/css" />

</head>
<body>

    <?php include('header.php'); ?>

    <?php
    $realms = array(
        array(1, "Albion"),
        array(2, "Midgard"),
        array(3, "Hibernia")
    );
    ?>

    <div class="container">
        <div class="row">

            <?php
            foreach ($realms as $realm) {
                ?>
                <div class="col-md-4">
                    <h1><?php echo $realm[1]; ?></h1>
                    <ul class="classes">
                        <?php
                        $classes = safe_query("SELECT class_id, name FROM classes WHERE realm_id=" . $realm[0] . " ORDER BY name");
                        while ($class = mysql_fetch_array($classes, MYSQL_ASSOC)) {
                            ?>
                            <li>
                                <a href="ra_main.php?class_name=<?php echo $class['name']; ?>"><?php echo $class['name']; ?></a>
                            </li>
                            <?php
                        }
                        ?>
                    </ul>

                </div>
                <?php
            }
            ?>

        </div>
    </div>

    <?php include('footer.php'); ?>

</body>
</html>