<?php

$xml = simplexml_load_file('http://www.darkageofcamelot.com/rss.xml');

//print_r($xml);

foreach ($xml->channel->item as $item) {
   echo $item->title, '<br />';
   echo $item->description, '<br />';
   echo '<a href="'.$item->link.'">'.$item->link.'</a><br />';
}

?>