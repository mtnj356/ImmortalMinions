<?php



require_once('json.php');



$json = new Services_JSON(SERVICES_JSON_LOOSE_TYPE);

$gdata = $json->decode(stripslashes($_REQUEST['data']), true);



$gdata_date = date("F j, Y, g:i a");







$fp = fopen('guild_data.php','w');

fwrite($fp, "<?php\n\$gdata_date=\"$gdata_date\";\n\$gdata=".var_export($gdata,true).";\n?>");

fclose($fp);







echo "{data:1}";



?>