<?php

$guild_url = "https://realmwar.warhammeronline.com/realmwar/GuildInfo.war?id=243&server=2";

/* Fetch The Guild Site */
$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $guild_url);
curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/4.0 (compatible; MSIE 5.01; Windows NT 5.0)"); 
curl_setopt($ch, CURLOPT_AUTOREFERER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$guild_page = curl_exec($ch) or die(curl_error($ch)); ;

//echo "<textarea>$guild_page</textarea>";


/* Find Founded Date */
$p = '|<div class="founding">Order Guild founded: (.*?)</div>|i';
preg_match($p, $guild_page, $m);
$guild_founded = $m[1];

echo "<h1>Guild Info</h1>";
echo "<p>Founded: $guild_founded</p>";


/* Find Rank */
$p = '|<div id="rank" class="rankbar-rank" .*?>(.*?)</div>|i';
preg_match($p, $guild_page, $m);
$guild_rank = $m[1];

echo "<p>Rank: $guild_rank</p>";


/* Find XP */
$p = '|<div class="guild-progress-desc">Guild Rank: (.*?)/(.*?)</div>|i';
preg_match($p, $guild_page, $m);
$guild_xp = $m[1];
$guild_xp_needed = $m[2];

echo "<p>XP: $guild_xp <br />XP Needed: $guild_xp_needed</p>";


/* Find Renown */
$p = '|<div class="renown-text">(.*?)</div>|i';
preg_match($p, $guild_page, $m);
$guild_renown = $m[1];

echo "<p>Renown: $guild_renown</p>";


/* Find Members */
$p = '|<tbody>.*?<tr>.*?'
	.'<td><img.*?alt="Player: (.*?)".*?></td>.*?'
	.'<td><a.*?id=(.*?)&server=2">(.*?)</a></td>.*?'
	.'<td><img.*?src="(.*?)".*?title="(.*?)".*?></td>.*?'
	.'<td>(.*?)</td>.*?'
	.'<td>(.*?)</td>.*?'
	.'</tr>.*?</tbody>|is';

preg_match_all($p, $guild_page, $m, PREG_SET_ORDER);

/*
print "\n\n<pre>\n";
print_r($m[0]);
print "\n</pre>\n\n";
*/

?>
<h1> Characters: </h1>
<table width="50%" border="1" cellpadding="3">
	<tr>
    	<th>ID</th>
        <th>Name</th>
        <th>Carrer</th>
        <th>Rank</th>
        <th>Title</th>
        <th>Status</th>
    </tr>
<?php foreach($m as $char) { ?>
    <tr>
    	<td><a href="http://realmwar.warhammeronline.com/realmwar/CharacterInfo.war?id=<?php echo $char[2]; ?>&server=2"><?php echo $char[2]; ?></a></td>
        <td><?php echo $char[3]; ?></td>
   		<td><img src="<?php echo $char[4]; ?>" /><?php echo $char[5]; ?></td>
        <td><?php echo $char[6]; ?></td>
        <td><?php echo $char[7]; ?></td>
        <td><?php echo $char[1]; ?></td>
    </tr> 
<?php } ?>
</table>
