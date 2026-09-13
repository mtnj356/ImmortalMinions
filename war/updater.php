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
	.skull_box { margin-left:auto; margin-right:auto; width:960px; }
	.skull_box table { border:1px solid #000; width:100%; }
	.skull_box tr { height:30px; border:1px solid #000; }
	.skull_box th { text-align:center; font-weight:bold; }
	.skull_box th, .skull_box td { padding:3px; border:1px solid #000; }
	.updated { color:#900; }
</style>

<script type="text/javascript" src="http://jqueryjs.googlecode.com/files/jquery-1.3.2.min.js"></script>
<script type="text/javascript" src="http://jquery-json.googlecode.com/files/jquery.json-1.3.min.js"></script>

<script type="text/javascript">
	var gdata = <?php $json = new Services_JSON(); echo $json->encode($gdata); ?>;

	jQuery(document).ready(function(){
		jQuery('label.update_label').hide();
		jQuery('#update_msg').hide();
		
		jQuery.ajaxSetup({type: "POST"});
		
		jQuery('#update_all_btn').click(function() { 
			jQuery('a.update_link, ,label.update_label').toggle();
			jQuery('#update_msg').toggle();
			
			jQuery('.status_label').html('Updateing -- ');
			
			for( var charId in gdata ) { update_char(charId, true); } 

			jQuery('#update_msg').toggle();
			jQuery('a.update_link, ,label.update_label').toggle();
		});
		
		jQuery('#save_data_btn').click(function() {
			jQuery('#update_msg').toggle();
			var dataString = $.toJSON(gdata);
			postJSON('save_data.php', {data: dataString}, function(data) { alert('Updated !! '+data); jQuery('#update_msg').toggle(); });
		});
	});
	
	function update_char(charId, allFlag) {
		if(!allFlag) {
			jQuery('a.update_link, ,label.update_label').toggle();
			jQuery('#update_msg').toggle();
		}
		
		jQuery('#status_label_'+charId).html('Updateing -- ');
		
		jQuery.getJSON('fetch_char.php?charId='+charId, function(data) { update_char_display(charId, data, allFlag); });
	}
	
	function postJSON(url,data,f) {
		jQuery.ajax({type:"POST",url:url,data:data,dataType:"json",success:f});	
	}
	
	function update_char_display(charId, data, allFlag) { 
		//alert("Updated Charater "+data['name']);
		
		if(jQuery('#char_name_'+charId).find('a').html() != data['name']) {
			jQuery('#char_name_'+charId).addClass('updated');	
		}
		jQuery('#char_name_'+charId).find('a').html(data['name']);
		
		if(jQuery('#char_career_'+charId).html() != data['careerString']) {
			jQuery('#char_career_'+charId).addClass('updated');	
		}
		jQuery('#char_career_'+charId).html(data['careerString']);
		
		if(jQuery('#char_rank_'+charId).html() != data['rank']) {
			jQuery('#char_rank_'+charId).addClass('updated');	
		}
		jQuery('#char_rank_'+charId).html(data['rank']);
		
		if(jQuery('#char_renown_'+charId).html() != data['renown']) {
			jQuery('#char_renown_'+charId).addClass('updated');	
		}
		jQuery('#char_renown_'+charId).html(data['renown']);
		
		if(jQuery('#char_title_'+charId).html() != data['titleString']) {
			jQuery('#char_title_'+charId).addClass('updated');	
		}
		jQuery('#char_title_'+charId).html(data['titleString']);
		
		if(!allFlag) {
			jQuery('#update_msg').toggle();
			jQuery('a.update_link, ,label.update_label').toggle();
		}
		
		jQuery('#status_label_'+charId).html('Done -- ');
		
		gdata[charId] = data;
	}
</script>

</head>

<body>

<h1> Immortal Minions Updater </h1>

<div id="update_msg"> Updating ... Please Wait </div>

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
                <td class="char_name" id="char_name_<?php echo $charId; ?>">
                	<label class="status_label" id="status_label_<?php echo $charId; ?>"></label>
                    <a href="https://realmwar.warhammeronline.com/realmwar/CharacterInfo.war?id=<?php echo $char['memberID']; ?>&server=2"><?php echo $char['name']; ?></a>
                </td>
                <td class="char_career" id="char_career_<?php echo $charId; ?>"><?php echo $char['careerString']; ?></td>
                <td class="char_rank" id="char_rank_<?php echo $charId; ?>"><?php echo $char['rank']; ?></td>
                <td class="char_renown" id="char_renown_<?php echo $charId; ?>"><?php echo $char['renown']; ?></td>
                <td class="char_title" id="char_title_<?php echo $charId; ?>"><?php echo $char['titleString']; ?></td>
                <td><a class="update_link" href="javascript:update_char('<?php echo $charId; ?>', false);">Update</a><label class="update_label">Update</label></td>
            </tr>
        <?php } ?>
    </table>
</div>
<p> Last Loaded: <em><?php echo $gdata_date; ?></em></p>

</body>
</html>