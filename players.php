<?php
include_once('inc/settings.php');
db_connect();
?>


<!DOCTYPE HTML>
<html>
<head>
<title>Immortal Minions - Guild Roster</title>
<?php include('common_head.php'); ?>

<body>
    <?php include('header.php'); ?>

    <div class="container">

<h1>Immortal Minions Roster:</h1>
<table cellpadding="3" cellspacing="0" border="0">
	<tr>
		<th class="top_bdr2 lft_bdr2 bot_bdr2">Player</th>
		<th class="top_bdr2 lft_bdr bot_bdr2">Total Active Characters</th>
		<th class="top_bdr2 lft_bdr bot_bdr2">Total Levels</th>
		<th class="top_bdr2 lft_bdr bot_bdr2">Total Master Levels</th>
		<th class="top_bdr2 lft_bdr bot_bdr2">Total RPs</th>
		<th class="top_bdr2 lft_bdr bot_bdr2">Average RPs</th>
		<th class="top_bdr2 lft_bdr bot_bdr2">Overall RR</th>
		<th class="top_bdr2 lft_bdr bot_bdr2 rgt_bdr2">Average RR</th>
	</tr>

<?php

//get the players
$sql = "SELECT users.id, name FROM users, characters" 
	. " WHERE main=characters.id";
$users = safe_query($sql);

//loop through users
while($player = $users->fetch_array(MYSQLI_ASSOC)) {
	//get player's stats
	$sql = "SELECT COUNT(*), SUM(level), SUM(mlevel),"
		. " SUM(totalrp), AVG(totalrp)"
		. " FROM characters WHERE player_id=".(int) $player['id'];
	list($num_chars, $level, $mlevel, $rp, $arp) = select_row($sql);
	
	$rr = realmlevel($rp);
	$arr = realmlevel($arp);
	
	//print results
	?>
	
	<tr>
		<td class="bot_bdr lft_bdr2"><a href="player.php?id=<?php echo $player['id']; ?>"><?php echo $player['name']; ?></a></td>
		<td class="bot_bdr lft_bdr"><?php echo $num_chars; ?></td>
		<td class="bot_bdr lft_bdr"><?php echo $level; ?></td>
		<td class="bot_bdr lft_bdr"><?php echo $mlevel; ?></td>
		<td class="bot_bdr lft_bdr"><?php echo $rp; ?></td>
		<td class="bot_bdr lft_bdr"><?php printf("%d",$arp); ?></td>
		<td class="bot_bdr lft_bdr"><?php echo $rr; ?></td>
		<td class="bot_bdr lft_bdr rgt_bdr2"><?php echo $arr; ?></td>
	</tr>
	
	<?php	
}

//go through unclassified characters
$sql = "SELECT COUNT(*), SUM(level), SUM(mlevel),"
	. " SUM(totalrp), AVG(totalrp)"
	. " FROM characters WHERE player_id=0";
list($num_chars, $level, $mlevel, $rp, $arp) = select_row($sql);

$rr = realmlevel($rp);
$arr = realmlevel($arp);

//print results
?>

	<tr>
		<td class="bot_bdr2 lft_bdr2"><a href="player.php?id=0">Other Characters</a></td>
		<td class="bot_bdr2 lft_bdr"><?php echo $num_chars; ?></td>
		<td class="bot_bdr2 lft_bdr"><?php echo $level; ?></td>
		<td class="bot_bdr2 lft_bdr"><?php echo $mlevel; ?></td>
		<td class="bot_bdr2 lft_bdr"><?php echo $rp; ?></td>
		<td class="bot_bdr2 lft_bdr"><?php printf("%d",$arp) ?></td>
		<td class="bot_bdr2 lft_bdr"><?php echo $rr; ?></td>
		<td class="bot_bdr2 lft_bdr rgt_bdr2"><?php echo $arr; ?></td>
	</tr>

<?php	

?>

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