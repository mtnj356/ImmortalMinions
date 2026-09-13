<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Warhammer Online - Updater</title>
<?php 

	include_once('guild_data.php');

	require_once('json.php');	

?>
<style type="text/css">
.skull_box {
	margin-left:auto;
	margin-right:auto;
	width:960px;
}
.skull_box table {
	border:1px solid #000;
	width:100%;
}
.skull_box tr {
	height:30px;
	border:1px solid #000;
}
.skull_box th {
	text-align:center;
	font-weight:bold;
}
.skull_box th, .skull_box td {
	padding:3px;
	border:1px solid #000;
}
.updated { color:#900; }
.inprogress { color:#090; }
#update_msg { color:#FFF; background:#900; text-align:center; padding:5px; margin:10px 0; font-weight:bold; font-size:1.15em; }
</style>
<script type="text/javascript" src="http://jqueryjs.googlecode.com/files/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="http://jquery-json.googlecode.com/files/jquery.json-1.3.min.js"></script>
<script type="text/javascript">

	var gdata = <?php $json = new Services_JSON(); echo $json->encode($gdata); ?>;

	jQuery(document).ready(function(){

		jQuery('#update_msg').html('Ready');
		jQuery.ajaxSetup({type: "POST"});

		jQuery('#update_all_btn').click(function() { 
			/* Set update message to show updating all characters */
			jQuery('#update_msg').html('Updateing All Characters');
			/* Loop through each Character and spawn an update */
			for( var charId in gdata ) { update_char(charId, true); }
			/* Update Message that we are done (not really though) */ 
			jQuery('#update_msg').html('All Characters Queued for Update');
		});

		jQuery('#save_data_btn').click(function() {
			/* Update message to say we are saving */
			jQuery('#update_msg').html('Saving Data to disk');
			
			/* Get the data in JSON Format */
			var dataString = $.toJSON(gdata);
			
			/* Send the data to the PHP script */
			jQuery.ajax({
				type:"POST",
				url:'save_data.php',
				data:{data:dataString},
				dataType:"json",
				success:function(data) { 
				    /* Update our message that the data is now saved */
					jQuery('#update_msg').html('Data Saved'); 
					/* Clear all the status labels that were set */
					jQuery('.status_label').html('').removeClass('updated').removeClass('inprogress').removeClass('errored');
					/* Clear the updated classes */
					jQuery('td').removeClass('updated').removeClass('inprogress').removeClass('errored');
				}
			});
		});
		
		jQuery('#update_list_btn').click(function() { alert('not yet'); });

	});

	function update_char(charId, allFlag) {
		/* If this is a single character, update the message to show we are in progrss */
		if(!allFlag) { jQuery('#update_msg').html('Updateing Single Character'); }
		/* Set this character's status lable tp show we are updateing this character */
		jQuery('#status_label_'+charId).html('Updateing -- ').addClass('inprogress').removeClass('updated').removeClass('errored');
		/* Call the PHP to fetch the character's Data then send to the update function */
		jQuery.getJSON('fetch_char.php?charId='+charId, function(data) { update_char_display(charId, data, allFlag); });
		console.log('Update Requested for CharId '+charId);
	}

	
	function update_char_display(charId, data, allFlag) { 
		/* Set the new data in the table, if anything has changed class it as such */
		console.log('Update Finished for CharId '+charId);
		
		if(data['error']) { 
			jQuery('#status_label_'+charId).html('ERROR TRY AGAIN -- ').addClass('errored');
		} else {
		
			var somethingChanged = false;
			if(jQuery('#char_name_'+charId).find('a').html() != data['name']) {
				jQuery('#char_name_'+charId).addClass('updated');
				somethingChanged = true;
			}
			jQuery('#char_name_'+charId).find('a').html(data['name']);
	
			if(jQuery('#char_career_'+charId).html() != data['careerString']) {
				jQuery('#char_career_'+charId).addClass('updated');	
				somethingChanged = true;
			}
			jQuery('#char_career_'+charId).html(data['careerString']);
	
			if(jQuery('#char_rank_'+charId).html() != data['rank']) {
				jQuery('#char_rank_'+charId).addClass('updated');	
				somethingChanged = true;
			}
			jQuery('#char_rank_'+charId).html(data['rank']);
	
			if(jQuery('#char_renown_'+charId).html() != data['renown']) {
				jQuery('#char_renown_'+charId).addClass('updated');	
				somethingChanged = true;
			}
			jQuery('#char_renown_'+charId).html(data['renown']);
	
			if(jQuery('#char_title_'+charId).html() != data['titleString']) {
				jQuery('#char_title_'+charId).addClass('updated');	
				somethingChanged = true;
			}
			jQuery('#char_title_'+charId).html(data['titleString']);
	
			/* If this was a single character update, set the update message to know we are finished */
			if(!allFlag) {
				jQuery('#update_msg').html('Single Character Updated');
			}
	
			/* Set the status label for this character */
			if(somethingChanged) {
				jQuery('#status_label_'+charId).html('Changed (NOT SAVED) -- ').addClass('updated').removeClass('inprogress').removeClass('errored');
			} else {
				jQuery('#status_label_'+charId).html('Not Changed -- ').removeClass('inprogress').removeClass('errored');
			}
			
			/* Update the data varabialbe for this character */
			gdata[charId] = data;
		
		}
	}

</script>
</head>
<body>
<h1> Immortal Minions Updater </h1>
<div id="update_msg">  </div>
<button id="update_all_btn">Update All</button>
<button id="save_data_btn">Save Data</button>
<div class="skull_box">
  <h2> Guild Roster </h2>
  <table>
    <tr>
      <th>Name</th>
      <th>Career</th>
      <th>Rank</th>
      <th>Renown</th>
      <th>Title</th>
      <th>Action</th>
    </tr>
    <?php foreach($gdata as $charId => $char) { ?>
    <tr id="char<?php echo $charId; ?>">
      <td class="char_name" id="char_name_<?php echo $charId; ?>"><label class="status_label" id="status_label_<?php echo $charId; ?>"></label>
        <a href="https://realmwar.warhammeronline.com/realmwar/CharacterInfo.war?id=<?php echo $char['memberID']; ?>&server=2"><?php echo $char['name']; ?></a></td>
      <td class="char_career" id="char_career_<?php echo $charId; ?>"><?php echo $char['careerString']; ?></td>
      <td class="char_rank" id="char_rank_<?php echo $charId; ?>"><?php echo $char['rank']; ?></td>
      <td class="char_renown" id="char_renown_<?php echo $charId; ?>"><?php echo $char['renown']; ?></td>
      <td class="char_title" id="char_title_<?php echo $charId; ?>"><?php echo $char['titleString']; ?></td>
      <td><a class="update_link" href="javascript:update_char('<?php echo $charId; ?>', false);">Update</a></td>
    </tr>
    <?php } ?>
  </table>
</div>
<p> Last Loaded: <em><?php echo $gdata_date; ?></em></p>
</body>
</html>