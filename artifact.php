<?php
include_once('inc/settings.php');
db_connect();
?>
<!DOCTYPE HTML>
<html>
<head>
<title>Dark Age of Camelot Artifact Database | Immortal Minions</title>
<?php $page_description = "Browse every Dark Age of Camelot artifact with its bonuses at each level, from the Immortal Minions guild."; include("common_head.php"); ?>
</head>
<body>

<?php include("header.php"); ?>

    
    <div class="container">
<h1>Artifacts</h1>
<table cellpadding="3" cellspacing="0" border="0">
	<tr>
		<th class="top_bdr2 lft_bdr2 bot_bdr2 rgt_bdr2">Artifacts</th>
	</tr>

<?php

//get the artifacts
$sql = "SELECT id, artifact FROM artifacts"; 
$arts = safe_query($sql);

//loop through artifacts
while($art = $arts->fetch_array(MYSQLI_NUM)) {
	$sql = "SELECT * FROM artifacts WHERE id='".$mysqli->real_escape_string($art[0])."'";
	list($artifact) = select_row($sql);
	

//print results
?>	
	<tr>
		<td class="center"><a href="artifact2.php?id=<?php echo $art[0]; ?>"><?php echo $art[1]; ?></a></td>
	</tr>

<?php

}

?>	

<?php	

?>

</table>
</div>
		
<?php include("footer.php"); ?>

</body>
</html>



