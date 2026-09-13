<?php

include_once('guild_data.php');

$guild_url = "https://realmwar.warhammeronline.com/realmwar/GuildInfo.war?id=243&server=2";

/* Mark characters for Update */
foreach($gdata as $charId => $char) { $char['updateflag'] = false; }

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

/* Find Members */
$p = '|<tbody>\s*<tr>\s*'
	.'<td><img.*?alt="Player: (.*?)".*?></td>\s*'
	.'<td><a.*?id=(.*?)&server=2">(.*?)</a></td>\s*'
	.'<td><img.*?src="(.*?)".*?title="(.*?)".*?></td>\s*'
	.'<td>(.*?)</td>\s*?'
	.'</tr>\s*</tbody>|ims';

preg_match_all($p, $guild_page, $m, PREG_SET_ORDER);

print "<textarea>";
print_r($m[0]);
print "</textarea><hr /><br />";

foreach($m as $x_char) { 
	$foundChar = false;
	$theId = 0;
	$theChar = array();
	print "<br />Serching for ".$x_char[2]." - ".$x_char[3]." - ";
	foreach($gdata as $charId => $char) { 
		//print "[Try ".$char['memberID']." == ".$x_char[2]."] ";
		if($char['memberID'] == $x_char[2]) {
		   	print " Found";
			$foundChar = true;
			$theChar = $char;
			$theId = $charId;
			break;
		}
	}
	
	$theChar['memberID'] = $x_char[2];
	$theChar['name'] = $x_char[3];
	$theChar['careerString'] = $x_char[5];
	$theChar['rank'] = $x_char[6];
	$theChar['updateflag'] = true;
	
	if($foundChar) {
    	$gdata[$charId] = $theChar;
	} else {
		print " Not Found";
		$theChar['note'] = '';
		$theChar['titleString'] = '';
		$theChar['renown'] = '0';
        array_push($gdata, $theChar);
	}
}

/* Remove characters no longer playing */
print "<hr /><br />";
foreach($gdata as $charId => $char) { 
  if(! $char['updateflag']) {
	print "<br />The Character [$charId - ".$char['name']."] Was not found on the server";
	unset($gdata[$charId]);
  }
}

/* Print New Data */
print "<hr /><br />The New Guild Data: <br />";
$gdata_date = date("F j, Y, g:i a");
print "<textarea>";
print "<?php\n\$gdata_date=\"$gdata_date\";\n\$gdata=".var_export($gdata,true).";\n?>";
print "</textarea>";

?>
