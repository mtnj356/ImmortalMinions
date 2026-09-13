<?php session_start(); ?>
<?php
include_once('inc/settings.php');
db_connect();
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Immortal Minions - Administrator Class Update By File</title>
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
                if ($_FILES[csv][size] > 0) {
                    $class_id = $_POST['class_id'];

                    //get the csv file 
                    $file = $_FILES[csv][tmp_name];
                    $handle = fopen($file, "r");

                    //loop through the csv file and insert into database 
                    do {
                        if ($data[0]) {
                            $data[0] = mysql_real_escape_string($data[0]);
                            $data[1] = mysql_real_escape_string($data[1]);
                            $data[2] = mysql_real_escape_string($data[2]);
                            $data[3] = mysql_real_escape_string($data[3]);
                            $data[4] = mysql_real_escape_string($data[4]);
                            $data[5] = mysql_real_escape_string($data[5]);
                            $data[6] = mysql_real_escape_string($data[6]);
                            $data[7] = mysql_real_escape_string($data[7]);

                            $query = "UPDATE new_styles SET level = '$data[0]', pre = '$data[2]', attack = '$data[3]', defense = '$data[4]', fatigue = '$data[5]', damage = '$data[6]', effect = '$data[7]' WHERE name = '$data[1]' AND class_id = $class_id";
                            mysql_query($query);
                            
                            $query2 = "UPDATE new_spells SET level = '$data[0]', target = '$data[2]', cast_durr_re = '$data[3]', range_rad = '$data[4]', effect = '$data[5]', cost = '$data[6]' WHERE name = '$data[1]' AND class_id = $class_id";
                            mysql_query($query2);

                            //echo $query . "<br>";
                        }
                    } while ($data = fgetcsv($handle, 1000, "\t", "'"));

                    mysql_query("UPDATE new_styles SET attack = 'vl_bonus' WHERE attack LIKE 'Very Low%'");
                    mysql_query("UPDATE new_styles SET attack = 'l_bonus' WHERE attack LIKE 'Low%' AND attack NOT LIKE '%P%'");
                    mysql_query("UPDATE new_styles SET attack = 'm_bonus' WHERE attack LIKE 'Medium%' AND attack NOT LIKE '%P%'");
                    mysql_query("UPDATE new_styles SET attack = 'h_bonus' WHERE attack LIKE 'High%' AND attack NOT LIKE '%P%'");
                    mysql_query("UPDATE new_styles SET attack = 'vh_bonus' WHERE attack LIKE 'Very High%'");
                    mysql_query("UPDATE new_styles SET attack = 'none' WHERE attack LIKE 'None%'");
                    mysql_query("UPDATE new_styles SET attack = 'l_penalty' WHERE attack LIKE 'Low P%'");
                    mysql_query("UPDATE new_styles SET attack = 'm_penalty' WHERE attack LIKE 'Medium P%'");
                    mysql_query("UPDATE new_styles SET attack = 'h_penalty' WHERE attack LIKE 'High P%'");

                    mysql_query("UPDATE new_styles SET defense = 'vl_bonus' WHERE defense LIKE 'Very Low%'");
                    mysql_query("UPDATE new_styles SET defense = 'l_bonus' WHERE defense LIKE 'Low%' AND defense NOT LIKE '%P%'");
                    mysql_query("UPDATE new_styles SET defense = 'm_bonus' WHERE defense LIKE 'Medium%' AND defense NOT LIKE '%P%'");
                    mysql_query("UPDATE new_styles SET defense = 'h_bonus' WHERE defense LIKE 'High%' AND defense NOT LIKE '%P%'");
                    mysql_query("UPDATE new_styles SET defense = 'vh_bonus' WHERE defense LIKE 'Very High%'");
                    mysql_query("UPDATE new_styles SET defense = 'none' WHERE defense LIKE 'None%'");
                    mysql_query("UPDATE new_styles SET defense = 'l_penalty' WHERE defense LIKE 'Low P%'");
                    mysql_query("UPDATE new_styles SET defense = 'm_penalty' WHERE defense LIKE 'Medium P%'");
                    mysql_query("UPDATE new_styles SET defense = 'h_penalty' WHERE defense LIKE 'High P%'");

                    mysql_query("UPDATE new_styles SET fatigue = 'vl_bonus' WHERE fatigue LIKE 'Very Low%'");
                    mysql_query("UPDATE new_styles SET fatigue = 'l_bonus' WHERE fatigue LIKE 'Low%' AND fatigue NOT LIKE '%P%'");
                    mysql_query("UPDATE new_styles SET fatigue = 'm_bonus' WHERE fatigue LIKE 'Medium%' AND fatigue NOT LIKE '%P%'");
                    mysql_query("UPDATE new_styles SET fatigue = 'h_bonus' WHERE fatigue LIKE 'High%' AND fatigue NOT LIKE '%P%'");
                    mysql_query("UPDATE new_styles SET fatigue = 'vh_bonus' WHERE fatigue LIKE 'Very High%'");
                    mysql_query("UPDATE new_styles SET fatigue = 'none' WHERE fatigue LIKE 'None%'");
                    mysql_query("UPDATE new_styles SET fatigue = 'l_penalty' WHERE fatigue LIKE 'Low P%'");
                    mysql_query("UPDATE new_styles SET fatigue = 'm_penalty' WHERE fatigue LIKE 'Medium P%'");
                    mysql_query("UPDATE new_styles SET fatigue = 'h_penalty' WHERE fatigue LIKE 'High P%'");

                    mysql_query("UPDATE new_styles SET damage = 'vl_bonus' WHERE damage LIKE 'Very Low%'");
                    mysql_query("UPDATE new_styles SET damage = 'l_bonus' WHERE damage LIKE 'Low%' AND damage NOT LIKE '%P%'");
                    mysql_query("UPDATE new_styles SET damage = 'm_bonus' WHERE damage LIKE 'Medium%' AND damage NOT LIKE '%P%'");
                    mysql_query("UPDATE new_styles SET damage = 'h_bonus' WHERE damage LIKE 'High%' AND damage NOT LIKE '%P%'");
                    mysql_query("UPDATE new_styles SET damage = 'vh_bonus' WHERE damage LIKE 'Very High%'");
                    mysql_query("UPDATE new_styles SET damage = 'none' WHERE damage LIKE 'None%'");
                    mysql_query("UPDATE new_styles SET damage = 'l_penalty' WHERE damage LIKE 'Low P%'");
                    mysql_query("UPDATE new_styles SET damage = 'm_penalty' WHERE damage LIKE 'Medium P%'");
                    mysql_query("UPDATE new_styles SET damage = 'h_penalty' WHERE damage LIKE 'High P%'");


                    // 
                    //redirect 
                    //header('Location: admin_update_class_by_file.php?success=1');
                    //die;
                }
                ?>

                <?php
                if (!empty($_GET[success])) {
                    echo "<b>Your file has been imported.</b><br><br>";
                } //generic success notice  
                ?>

                <form action="" method="post" enctype="multipart/form-data" name="form1" id="form1">
                    
                    <?php
                    $query = "SELECT class_id,name FROM classes ORDER by class_id";
                    if ($result = $conn->query($query)) {
                        echo "<select id='class_id' name='class_id'>";
                        /* fetch object array */
                        while ($row = $result->fetch_row()) {
                            echo "<option value='" . $row[0] . "'>" . $row[1] . "</option>";
                        }
                        echo "</select>";
                        $result->close();
                    }
                    ?>

                    Choose your file: <br /> 
                    <input name="csv" type="file" id="csv" /> 
                    <input type="submit" name="Submit" value="Submit" /> 
                </form> 


                <?php
            }
            ?>

        </div>

        <?php
        include('footer.php');
        ?>
    </body>
</html>
