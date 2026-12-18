<?php session_start(); ?>
<?php
include_once('inc/settings.php');
db_connect();
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Immortal Minions - Administrator Class Update</title>
        <?php
        include('common_head.php');
        ?>
    </head>
    <body>
        <?php
        include('header.php');
        $id = check_login();
        ?>
        <div class="container-fluid">
            <?php
            if ($id == 0 || $_SESSION['admin'] != 1) {
                ?>
                <br>You Must Log-In to view this Page:<br>
                <?php
            } else {
                ?>
                <h2>Administrator Class Update</h2>
                <?php
                //this runs first
                if (!isset($_POST['step']) || $_POST['step'] == 1) {

                    $query = "SELECT class_id,name FROM classes ORDER by class_id";

                    if ($result = $conn->query($query)) {

                        echo "<form action='admin_update_class.php' method='post'>";
                        echo "<select id='class_id' name='class_id'>";
                        /* fetch object array */
                        while ($row = $result->fetch_row()) {
                            echo "<option value='" . $row[0] . "'>" . $row[1] . "</option>";
                        }
                        echo "</select>";
                        echo "<input type='hidden' name='step' value='2'>";
                        echo "<input type='submit' value='Submit'>";
                        echo "</form>";

                        /* free result set */
                        $result->close();
                    }
                }


                //this runs 2nd
                if ($_POST['step'] == 2) {

                    $query = "SELECT line_id,name,'0' as spell FROM style_lines WHERE class_id = " . (int) $_POST['class_id'] . " " .
                            "UNION SELECT line_id,name,'1' as spell FROM spell_lines WHERE class_id = " . (int) $_POST['class_id'] . " ";

                    if ($result = $conn->query($query)) {
                        echo "<form action='admin_update_class.php' method='post'>";
                        echo "<select id='line_id' name='line_id'>";
                        /* fetch object array */
                        while ($row = $result->fetch_row()) {
                            echo "<option value='" . $row[2] . $row[0] . "'>" . $row[1] . "</option>";
                        }
                        echo "</select>";
                        echo "<input type='hidden' name='step' value='3'>";
                        echo "<input type='submit' value='Submit'>";
                        echo "</form>";

                        /* free result set */
                        $result->close();
                    }
                }

                //this runs 3rd
                if ($_POST['step'] == 3) {
                    $is_spell = substr($_POST['line_id'], 0, 1);

                    if ($is_spell == 0) {

                        $query = "SELECT style_id,level,name,pre,attack,defense,fatigue,damage,effect FROM new_styles WHERE line_id = SUBSTRING('" . $mysqli->real_escape_string($_POST['line_id']) . "',2)";

                        if ($result = $conn->query($query)) {
                            $count = $result->num_rows;

                            echo "<form action='admin_update_class.php' method='post'>";
                            echo "<table>";
                            echo "<th>Level</th><th>Name</th><th>Pre</th><th>Attack</th><th>Defense</th><th>Fatigue</th><th>Damage</th><th>Effect</th>";
                            /* fetch object array */
                            while ($row = $result->fetch_row()) {
                                echo "<input type='hidden' name=style_id[] value ='" . $row[0] . "'>";
                                echo "<tr>";
                                echo "<td><input type='text' name=level[] id='level' value='" . $row[1] . "'></td>" .
                                "<td><input type='text' name=name[] id='name' value='" . $row[2] . "'></td>" .
                                "<td><input type='text' name=pre[] id='pre' value='" . $row[3] . "'></td>" .
                                "<td><input type='text' name=attack[] id='attack' value='" . $row[4] . "'></td>" .
                                "<td><input type='text' name=defense[] id='defense' value='" . $row[5] . "'></td>" .
                                "<td><input type='text' name=fatigue[] id='fatigue' value='" . $row[6] . "'></td>" .
                                "<td><input type='text' name=damage[] id='damage' value='" . $row[7] . "'></td>" .
                                "<td><input type='text' name=effect[] id='effect' value='" . $row[8] . "'></td>";
                                echo "</tr>";
                            }
                            echo "<input type='hidden' name='step' value='4a'>";
                            echo "<input type='hidden' name='count' value='" . $count . "'>";
                            echo "<tr><td><input type='submit' value='Update'></td></tr>";
                            echo "</table>";
                            echo "</form>";

                            /* free result set */
                            $result->close();
                        }
                    }

                    if ($is_spell == 1) {
                        $query = "SELECT spell_id,level,new_spells.name,target,cast_durr_re,range_rad,effect,cost FROM new_spell_types,new_spells WHERE line_id = SUBSTRING('" . $mysqli->real_escape_string($_POST['line_id']) . "',2) AND new_spell_types.type_id = new_spells.type_id order by level";

                        if ($result = $conn->query($query)) {
                            $count = $result->num_rows;

                            echo "<form action='admin_update_class.php' method='post'>";
                            echo "<table>";
                            echo "<th>Level</th><th>Name</th><th>Target</th><th>Cast/Duration/Recast</th><th>Range/Radius</th><th>Effect</th><th>Cost</th>";
                            /* fetch object array */
                            while ($row = $result->fetch_row()) {
                                echo "<input type='hidden' name=spell_id[] value ='" . $row[0] . "'>";
                                echo "<tr>";
                                echo "<td><input type='text' name=level[] id='level' value='" . $row[1] . "'></td>" .
                                "<td><input type='text' name=name[] id='name' value='" . $row[2] . "'></td>" .
                                "<td><input type='text' name=target[] id='target' value='" . $row[3] . "'></td>" .
                                "<td><input type='text' name=cast_durr_re[] id='cast_durr_re' value='" . $row[4] . "'></td>" .
                                "<td><input type='text' name=range_radius[] id='range_radius' value='" . $row[5] . "'></td>" .
                                "<td><input type='text' name=effect[] id='effect' value='" . $row[6] . "'></td>" .
                                "<td><input type='text' name=cost[] id='cost' value='" . $row[7] . "'></td>";
                                echo "</tr>";
                            }
                            echo "<input type='hidden' name='step' value='4b'>";
                            echo "<input type='hidden' name='count' value='" . $count . "'>";
                            echo "<tr><td><input type='submit' value='Update'></td></tr>";
                            echo "</table>";
                            echo "</form>";

                            /* free result set */
                            $result->close();
                        }
                    }
                }

                //this runs 4th if it is a style
                if ($_POST['step'] == '4a') {

                    $style_id = $_POST['style_id'];
                    $level = $_POST['level'];
                    $name = $_POST['name'];
                    $pre = $_POST['pre'];
                    $attack = $_POST['attack'];
                    $defense = $_POST['defense'];
                    $fatigue = $_POST['fatigue'];
                    $damage = $_POST['damage'];
                    $effect = $_POST['effect'];

                    for ($i = 0; $i < (int) $_POST['count']; $i++) {
                        $e = function ($a) use ($i, $mysqli) { return $mysqli->real_escape_string(isset($a[$i]) ? $a[$i] : ''); };
                        $query = "UPDATE new_styles SET level = '{$e($level)}', name = '{$e($name)}', pre = '{$e($pre)}', attack = '{$e($attack)}', defense = '{$e($defense)}', fatigue = '{$e($fatigue)}', damage = '{$e($damage)}', effect = '{$e($effect)}' WHERE style_id = '{$e($style_id)}'";
                        if ($result = $conn->query($query)) {
                            echo "Sucess!" . "<br>";
                        }
                    }
                }

                //this runs 4th if it is a spell
                if ($_POST['step'] == '4b') {

                    $spell_id = $_POST['spell_id'];
                    $level = $_POST['level'];
                    $name = $_POST['name'];
                    $target = $_POST['target'];
                    $cast_durr_re = $_POST['cast_durr_re'];
                    $range_radius = $_POST['range_radius'];
                    $effect = $_POST['effect'];
                    $cost = $_POST['cost'];

                    for ($i = 0; $i < (int) $_POST['count']; $i++) {
                        $e = function ($a) use ($i, $mysqli) { return $mysqli->real_escape_string(isset($a[$i]) ? $a[$i] : ''); };
                        $query = "UPDATE new_spells SET level = '{$e($level)}', name = '{$e($name)}', target = '{$e($target)}', cast_durr_re = '{$e($cast_durr_re)}', range_rad = '{$e($range_radius)}', effect = '{$e($effect)}', cost = '{$e($cost)}' WHERE spell_id = '{$e($spell_id)}'";
                        if ($result = $conn->query($query)) {
                            echo "Sucess!" . "<br>";;
                        }
                    }
                }
            }
            ?>
        </div>

        <?php
        include('footer.php');
        ?>
    </body>
</html>
