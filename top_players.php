<?php
  $sql = "SELECT * FROM characters ORDER BY totalrp DESC LIMIT 30";
  $chars = safe_query($sql);

  $content_output = "";
  
  $content_output .= '<table cellspacing="0" cellpadding="5" width="100%">
  	<tr><th class="bot_bdr2" align="left">Name</th>
	<th align="right" class="lft_bdr2 bot_bdr2">Total RPs</th></tr>';

  while($value = $chars->fetch_array(MYSQLI_ASSOC)) {
	  $content_output .= '<tr><td align="left">
		<img src="images/icons/'
		. strtolower($value['class']) . '.jpg" width=24 height=24> <b>'
		. $value['name'] . '</b> - <em>' 
		. $value['level'] . ' '
		. $value['class'] . '</em></td><td align="right" class="lft_bdr2">'
		. $value['totalrp'];
	  $content_output .= '</td></tr>';
  }

  $content_output .= '</table>';
  
  print $content_output;
?>