<?php session_start(); ?>
<?php
include_once('inc/settings.php');
db_connect();
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Immortal Minions - Administrator Insert Data</title>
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
if ($_FILES[csv][size] > 0) { 

    //get the csv file 
    $file = $_FILES[csv][tmp_name]; 
    $handle = fopen($file,"r"); 
     
    //loop through the csv file and insert into database 
    do { 
        if ($data[0]) { 
            mysql_query("INSERT INTO new_spells (level,name,target,cast_durr_re,range_rad,effect,cost,type_id,class_id) VALUES 
                ( 
                    '".addslashes($data[0])."',
                    '".addslashes($data[1])."',
                    '".addslashes($data[2])."',
                    '".addslashes($data[3])."',
                    '".addslashes($data[4])."',
                    '".addslashes($data[5])."',                        
                    '".addslashes($data[6])."',                        
                    '".addslashes($data[7])."',                                            
                    '".addslashes($data[8])."'                                                                
                ) 
            "); 
        } 
    } while ($data = fgetcsv($handle,1000,",","'")); 
    // 

    //redirect 
    //header('Location: import.php?success=1'); die; 

} 

?> 



<?php if (!empty($_GET[success])) { echo "<b>Your file has been imported.</b><br><br>"; } //generic success notice ?> 

<form action="" method="post" enctype="multipart/form-data" name="form1" id="form1"> 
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
