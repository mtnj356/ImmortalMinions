<?php



//include('background.php');



ini_set('display_errors', 1); 
error_reporting(E_ALL);
set_time_limit(0);

require_once('json.php');
require_once('domit/xml_domit_include.php');
include_once('guild_data.php');

$dom = new DOMIT_Document();

$charId = empty($_REQUEST['charId']) ? 0 : $_REQUEST['charId'];
if($charId == 0) { die("{error:Character Not Specified in Request.}"); }

$char = $gdata[$charId];
if(!$char) { die("{error:Character Not Found in Guild Data.}"); }

//echo "<p>";
//echo "Updateing <a href=\"https://realmwar.warhammeronline.com/realmwar/CharacterInfo.war?id=".$char['memberID']."&server=2\">".$char['name']."</a><br />\n\n";

	

$char_url = "https://realmwar.warhammeronline.com/realmwar/CharacterInfo.war?id=" . $char['memberID'] . "&server=2";



$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, $char_url);
curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows; U; Windows NT 5.1; en-GB; rv:1.8.1.6) Gecko/20070725 Firefox/2.0.0.6"); 
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$char_page = curl_exec($ch);
if(! $dom->parseXML($char_page)) {
  /* Try Again? */
  sleep(2);
  $char_page = curl_exec($ch) or die("{error:Character Page Not Found on the Realm War Site: ".curl_error($ch).".}");
  if(! $dom->parseXML($char_page)) {
	die("{erorr:Unable to parse the character page: [".$dom->getErrorCode()."] ".$dom->getErrorString()."}");
  }
}

curl_close($ch);


//echo "<h3>Raw:</h3><textarea cols=100 rows=3>$char_page</textarea>";


$doc = $dom->documentElement;

//echo "<hr><h3>Parsed:</h3><textarea cols=100 rows=3>".$doc->toString(true)."</textarea>";



$infobox = $doc->getElementsByAttribute('class', 'infobox', true);

//print "<pre>";
//print $infobox->toString();
//print "</pre>\n";



$char_name = $infobox->getElementsByAttribute('class', 'name', true);

$char_name = trim($char_name->getText());

//echo "Found ".$char_name."<br />\n";



$career = $infobox->getElementsByAttribute('class', 'title', true);

//print "<pre>";
//print $career->toString();
//print "</pre>\n";

$career_m = explode("|",$career->getText());

//print "<pre>";
//print_r($career_m);
//print "</pre>\n";

$career = trim($career_m[0]);

$server = trim($career_m[1]);

//echo "Career ".$career."<br />\n";
//echo "Server ".$server."<br />\n";



$rank_div = $doc->getElementsByAttribute('class', 'rank', true);

$char_rank = $rank_div->getElementsByAttribute('class', 'number', true);

$char_rank = trim($char_rank->getText());

//echo "<p>Rank ".$char_rank."</p>";



$renown_div = $doc->getElementsByAttribute('class', 'renown', true);

$char_renown = $renown_div->getElementsByAttribute('class', 'number', true);

$char_renown = trim($char_renown->getText());

//echo "<p>Renown ".$char_renown."</p>";



$char['name'] = $char_name;

$char['careerString'] = $career;

$char['server'] = $server;

$char['rank'] = $char_rank;

$char['renown'] = $char_renown;



//print "<pre>";
//print_r($char);
//print "</pre>";


$json = new Services_JSON();

echo $json->encode($char);

?>