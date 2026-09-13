<?php 
include_once('guild_data.php'); 
include_once('functions.php');
$players = getPlayers($gdata);
$guild_players = 0;
$guild_rank    = 0;
$guild_renown  = 0;
$guild_chars   = 0;
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Warhammer Online - Guild Roster</title>
<link href="styles.css" rel="stylesheet" type="text/css" />

<script async src="//pagead2.googlesyndication.com/pagead/js/adsbygoogle.js"></script>
<!-- im top ad -->
<ins class="adsbygoogle"
     style="display:inline-block;width:728px;height:90px"
     data-ad-client="ca-pub-1551070322193503"
     data-ad-slot="8452140109"></ins>
<script>
(adsbygoogle = window.adsbygoogle || []).push({});
</script>

<script type="text/javascript" src="http://jqueryjs.googlecode.com/files/jquery-1.3.2.min.js"></script>
<script type="text/javascript">
$(document).ready(function() {
	$('.player_details').css('display', 'none');
	$('.load_player_details').click(function() {
		$player = $(this).attr('rel');
		$('#player_details_'+$player+' > td').load($(this).attr('href'), function() {
			$('#player_details_'+$player).css('display', 'table-row');
		});
		return false;
	});
});
</script>
</head>
<body>
<div id="header">
  <h1> <a href="/war/"><span>Immortal Minions</span></a> </h1>
</div>
<div id="body">
  <div class="skull_box">
    <h2> Guild Roster </h2>
    <table>
      <thead>
        <tr>
          <th>Name</th>
          <th>Total Rank</th>
          <th>Total Renown</th>
          <th>Total Characters</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach($players as $playerName => $player) {
			$guild_players++;
			$guild_rank   += $player['totalRank'];
			$guild_renown += $player['totalRenown'];
			$guild_chars  += $player['totalChars'];
		?>
        <tr>
          <td><a class="load_player_details" rel="<?php echo urlencode($playerName) ?>" href="player_details.php?player=<?php echo urlencode($playerName); ?>"><?php echo $playerName; ?></a></td>
          <td><?php echo $player['totalRank']; ?></td>
          <td><?php echo $player['totalRenown']; ?></td>
          <td><?php echo $player['totalChars']; ?></td>
        </tr>
        <tr class="player_details" id="player_details_<?php echo urlencode($playerName) ?>">
          <td colspan="4"></td>
        </tr>
        <?php } ?>
      </tbody>
      <tfoot>
        <tr>
          <th> Total </th>
          <td><?php echo $guild_rank; ?></td>
          <td><?php echo $guild_renown; ?></td>
          <td><?php echo $guild_chars; ?></td>
        </tr>
      </tfoot>
    </table>
    <p> Last Loaded: <em><?php echo $gdata_date; ?></em></p>
  </div>
</div>
</body>
</html>