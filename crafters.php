<?php
include_once('inc/settings.php');
db_connect();
?>


<?php
  $output = '<table width="100%" cellspacing="0" cellpadding="5">
  	<tr><th align="left">Craft</th><th align="left" class="lft_bdr2">Player</th>
	<th align="right" class="lft_bdr2">Level</th></tr>';
	
  /* get top alchemy */
  $sql = "SELECT * FROM characters ORDER BY alchemy DESC LIMIT 5";
  $chars = safe_query($sql);
  $first = true;
  while($value = $chars->fetch_array(MYSQLI_ASSOC)) {
	  if($first) { $bdr=' top_bdr2'; $first=false; }
	  else { $bdr=''; }
	  $output.='<tr><td align="left" class="' . $bdr . '">
	  	<img src="images/icons/alchemy.gif" width=24 height=24>
		Alchemy</td>
		<td align="left" class="lft_bdr2' . $bdr . '">
			<img src="images/icons/'
		  	. strtolower($value['class']) . '.jpg" width=24 height=24>' . $value['name'] . '</td>
		<td align="right" class="lft_bdr2' . $bdr . '">' . $value['alchemy'] . '</td></tr>';
  }
  
  /* get top armorcraft */
  $sql = "SELECT * FROM characters ORDER BY armorcraft DESC LIMIT 5";
  $chars = safe_query($sql);
  $first = true;
  while($value = $chars->fetch_array(MYSQLI_ASSOC)) {
	  if($first) { $bdr=' top_bdr2'; $first=false; }
	  else { $bdr=''; }
	  $output.='<tr><td align="left" class="' . $bdr . '">
	  	<img src="images/icons/armorcraft.gif" width=24 height=24>
		Armorcraft</td>
		<td align="left" class="lft_bdr2' . $bdr . '">
			<img src="images/icons/'
		  	. strtolower($value['class']) . '.jpg" width=24 height=24>' . $value['name'] . '</td>
		<td align="right" class="lft_bdr2' . $bdr . '">' . $value['armorcraft'] . '</td></tr>';
  }
  
  /* get top fletching */
  $sql = "SELECT * FROM characters ORDER BY fletching DESC LIMIT 5";
  $chars = safe_query($sql);
  $first = true;
  while($value = $chars->fetch_array(MYSQLI_ASSOC)) {
	  if($first) { $bdr=' top_bdr2'; $first=false; }
	  else { $bdr=''; }
	  $output.='<tr><td align="left" class="' . $bdr . '">
	  	<img src="images/icons/fletching.gif" width=24 height=24>
		Fletching</td>
		<td align="left" class="lft_bdr2' . $bdr . '">
			<img src="images/icons/'
		  	. strtolower($value['class']) . '.jpg" width=24 height=24>' . $value['name'] . '</td>
		<td align="right" class="lft_bdr2' . $bdr . '">' . $value['fletching']. '</td></tr>';
  }
  
  /* get top spellcraft */
  $sql = "SELECT * FROM characters ORDER BY spellcraft DESC LIMIT 5";
  $chars = safe_query($sql);
  $first = true;
  while($value = $chars->fetch_array(MYSQLI_ASSOC)) {
	  if($first) { $bdr=' top_bdr2'; $first=false; }
	  else { $bdr=''; }
	  $output.='<tr><td align="left" class="' . $bdr . '">
	  	<img src="images/icons/spellcraft.gif" width=24 height=24>
		Spellcraft</td>
		<td align="left" class="lft_bdr2' . $bdr . '">
			<img src="images/icons/'
		  	. strtolower($value['class']) . '.jpg" width=24 height=24>' . $value['name'] . '</td>
		<td align="right" class="lft_bdr2' . $bdr . '">' . $value['spellcraft'] . '</td></tr>';
  }
  
  /* get top tailoring */
  $sql = "SELECT * FROM characters ORDER BY tailoring DESC LIMIT 5";
  $chars = safe_query($sql);
  $first = true;
  while($value = $chars->fetch_array(MYSQLI_ASSOC)) {
	  if($first) { $bdr=' top_bdr2'; $first=false; }
	  else { $bdr=''; }
	  $output.='<tr><td align="left" class="' . $bdr . '">
	  	<img src="images/icons/tailoring.gif" width=24 height=24>
		Tailoring</td>
		<td align="left" class="lft_bdr2' . $bdr . '">
			<img src="images/icons/'
		  	. strtolower($value['class']) . '.jpg" width=24 height=24>' . $value['name'] . '</td>
		<td align="right" class="lft_bdr2' . $bdr . '">' . $value['tailoring'] . '</td></tr>';
  }
  
  /* get top weaponcraft */
  $sql = "SELECT * FROM characters ORDER BY weaponcraft DESC LIMIT 5";
  $chars = safe_query($sql);
  $first = true;
  while($value = $chars->fetch_array(MYSQLI_ASSOC)) {
	  if($first) { $bdr=' top_bdr2'; $first=false; }
	  else { $bdr=''; }
	  $output.='<tr><td align="left" class="' . $bdr . '">
		<img src="images/icons/weaponcraft.gif" width=24 height=24>
		Weaponcraft</td>
		<td align="left" class="lft_bdr2' . $bdr . '">
			<img src="images/icons/'
			. strtolower($value['class']) . '.jpg" width=24 height=24>'. $value['name'] .'</td>
		<td align="right" class="lft_bdr2' . $bdr . '">'. $value['weaponcraft'] . '</td></tr>';
  }
  
  $output.="</table>";
  
  print $output; 
?>