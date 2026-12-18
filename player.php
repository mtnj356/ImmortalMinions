<?php
include_once('inc/settings.php');
db_connect();
?>

<!DOCTYPE HTML>
<html>
<head>
<title>Immortal Minions - Guild Roster - Detail</title>
<?php 
include('common_head.php');
?>
</head>
<body>
    <?php
include('header.php'); 

?>
    <div class="container">
    <?php

$player_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

//get his name
if($player_id > 0) {
	$sql = "SELECT name, main FROM users, characters" 
		. " WHERE main=characters.id AND users.id=$player_id";
	list($name,$main) = select_row($sql);
} else {
	$name = "Other Characters";
	$main = 0;
}
?>

<h2><?php echo $name; ?>:</h2>
<table cellpadding="0" cellspacing="0" border="0" width="100%">
	<tr>
		<th class="top_bdr2 lft_bdr2 bot_bdr2">&nbsp;</th>
		<th class="top_bdr2 lft_bdr bot_bdr2">&nbsp;</th>
		<th class="top_bdr2 lft_bdr bot_bdr2">Name</th>
		<th class="top_bdr2 lft_bdr bot_bdr2">Level</th>
		<th class="top_bdr2 lft_bdr bot_bdr2">Class</th>
		<th class="top_bdr2 lft_bdr bot_bdr2">Master Level</th>
		<th class="top_bdr2 lft_bdr bot_bdr2">Realm Rank</th>
	</tr>

<?php
//get his characters
$sql = "SELECT id, name, class, race, level, mlevel, mpath, totalrp"
	. " FROM characters WHERE player_id=$player_id ORDER BY level DESC, totalrp DESC";
$characters = safe_query($sql);

//loop through characters
$totallvl = 0;
$totalrp = 0;
$totalml = 0;
while($character = $characters->fetch_array(MYSQLI_ASSOC)) {
	$rr = realmlevel($character['totalrp'])." (".$character['totalrp'].")";
	$ml = $character['mlevel']>0 ? "ML ".$character['mlevel']." ".$character['mpath'] : "&nbsp;";
	$m = $character['id'] == $main ? "MAIN" : "&nbsp;";
	$pic = "<img src='images/icons/".strtolower($character['class']).".jpg' width=24 height=24>";
	
	$totallvl += $character['level'];
	$totalrp += $character['totalrp'];
	$totalml += $character['mlevel']
	?>
	
	<tr>
		<td class="bot_bdr lft_bdr2"><?php echo $m; ?></td>
		<td class="bot_bdr lft_bdr"><?php echo $pic; ?></td>
		<td class="bot_bdr lft_bdr"><?php echo $character['name']; ?></td>
		<td class="bot_bdr lft_bdr"><?php echo $character['level']; ?></td>
		<td class="bot_bdr lft_bdr"><?php echo $character['race']." ".$character['class']; ?></td>
		<td class="bot_bdr lft_bdr"><?php echo $ml; ?></td>
		<td class="bot_bdr lft_bdr"><?php echo $rr; ?></td>
	</tr>
	
	<?php
}
$totalrr = realmlevel($totalrp)." ($totalrp)";
?>

	<tr>
		<th class="top_bdr2 lft_bdr2 bot_bdr2">&nbsp;</th>
		<th class="top_bdr2 lft_bdr bot_bdr2">&nbsp;</th>
		<th class="top_bdr2 lft_bdr bot_bdr2">Totals:</th>
		<th class="top_bdr2 lft_bdr bot_bdr2"><?php echo $totallvl; ?></th>
		<th class="top_bdr2 lft_bdr bot_bdr2">&nbsp;</th>
		<th class="top_bdr2 lft_bdr bot_bdr2">ML <?php echo $totalml; ?></th>
		<th class="top_bdr2 lft_bdr bot_bdr2"><?php echo $totalrr; ?></th>
		<th class="top_bdr2 lft_bdr bot_bdr2 rgt_bdr2">&nbsp;</th>
	</tr>
</table>

</div>

<?php include('footer.php'); ?>

</body>
</html>

<?php
    /* returns Realm Rank/Level */
    function realmlevel ($rp) {
        $rap=1;
        for ($i=1; $i<11; $i++) {
            if ($i!=1){
                for ($j=0;$j<10;$j++){
                    $rp_needed = ((25/3)*(pow($rap,3))) - ((25/2)*(pow($rap,2))) + ((25/6)*$rap);

                    if ($rp_needed <10) { $rp_needed =0; }
                    if ($rp>=$rp_needed) { $level = 'R'.$i.'L'.$j; }
                    $rap++;
                }
            } else {
                for ($j=1;$j<10;$j++){
                    $rp_needed = ((25/3)*(pow($rap,3))) - ((25/2)*(pow($rap,2))) + ((25/6)*$rap);

                    if ($rp_needed <10) { $rp_needed=0; }
                    if ($rp>=$rp_needed) { $level = 'R'.$i.'L'.$j; }
                    $rap++;
                }
            }
        }
        return $level;
    }
?>