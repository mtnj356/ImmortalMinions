<?
/********************************************************          
*                                                       *
* Guild Data Parser                                     *   
*                                                       *
* For use with the Guild Data Extractor Addon           *
* For Warhammer                                         *
*                                                       *   
* Author: Robert Gray ( Gehennas / Mitazaki )           *   
* Guild: Damned Souls                                   *
* Server: Karak-Hirn                                    *   
* Website: www.damnedsouls.eu                           *   
*                                                       *  
* Will take the guild data found in the ui.log into     *
* a usable php array                                    *
*                                                       *  
********************************************************/

// Update 28-12-08
// Added variable to hold date and time of when the log was created
// 

if ($_POST["data_in"]) { // Check if the data has been posted

	// Function to find the guild data within the log
	function substring_between($haystack,$start,$end) {
		if (strpos($haystack,$start) === false || strpos($haystack,$end) === false) {
			return false;
		} else {
			$start_position = strpos($haystack,$start)+strlen($start);
			$end_position = strpos($haystack,$end);
			return substr($haystack,$start_position,$end_position-$start_position);
		}
	}
	
	// Get time and date of when the log was created
	
	$gdata = substring_between($_POST["data_in"],'{1{','}1}'); // Get guild data between the tags and dump the rest of the log
	$gdata = stripslashes($gdata);

	$gde_date = substr($_POST["data_in"], 0, 10);  // Get date
	$gde_time = substr($_POST["data_in"], 10, 10); // Get time
	
	$toremove = array("[", "]"); // Characters to be removed
	$gde_date = str_replace($toremove, "", $gde_date); // removed characters from the date string
	$gde_time = str_replace($toremove, "", $gde_time); // removed characters from the time string
	
	$gde_date = explode("/", $gde_date);// Seperate date into day, month and year
	$gde_time = explode(":", $gde_time);// Seperate time into hour, minute and seconds
	
	// show the arrays for date and time
	/*
	echo "<pre>";
	print_r($gde_date);
	print_r($gde_time);
	echo "</pre>";
	*/
	
	// process the date and time
	$logtimestamp = mktime($gde_time[0], $gde_time[1], $gde_time[3], $gde_date[1], $gde_date[2], $gde_date[0]); // Create a timestamp
	$created_date = date("F j, Y, g:i a",$logtimestamp); // convert timestamp to date
	
	//echo "Log created : ".$created_date; // Show the date/time
	
	$datain = explode("{2{", $gdata); // Process the data
	$tableno = 0; // set index for the final array
	$finalarr; // Define the array to be populated in the for loop
	// So $finalarray[1] would be the first character with all relevant data ie $finalarray[1][name] or $finalarray[1][rank]

	for($i = 0; $i < sizeof($datain); ++$i) // for each line in the log
	{
		if ($datain[$i] != "[N1]=") {
			$tableno++;
			$datainline = explode(",", $datain[$i]);
			
			for($y = 0; $y < sizeof($datainline); ++$y) // for each Character
			{
				$datainlinepro = explode("=", $datainline[$y]);
				$titlein = substring_between($datainlinepro[0],'"','"');
				$titlein = substr($titlein, 0, -1);  
				
				if ($titlein == "careerString" || $titlein == "titleString" || $titlein == "name" || $titlein == "note" || $titlein == "onote") {
					$valuein = substring_between($datainlinepro[1],'"','"');
				} else {
					$valuein = str_replace("N", "", $datainlinepro[1]);
				}
				
				$finalarr[$tableno][$titlein] = $valuein;
				
			} // End For Loop
			
		} // End if Skip [N1]=
		
			
		
	} // End for loop
	
	// Show data
	// This is the array that can be used in your own custom applications xD
	echo "<textarea cols=\"100\" rows=\"30\"><?php\n\$gdata_date=\"$created_date\";\n\$gdata=";
	var_export($finalarr);
	echo ";\n?></textarea>";

} else { // No input to parse - Show input form

	// Display Form
	?>
	<form enctype="multipart/form-data" action="guild_parser.php" method="POST">
	<label>
	<textarea name="data_in" cols="100" rows="10" id="data_in"></textarea>
	</label>
	<label>
	<input type="submit" name="submit" id="submit" value="Submit" />
	</label>
	</form>
	<br />
	<? 
	
} // end if ( form parse or form show ) 
?>