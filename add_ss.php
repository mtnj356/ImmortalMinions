<?php session_start(); ?>
<?php
include_once('inc/settings.php');
db_connect();
?>
<!DOCTYPE HTML>
<html>
<head>
<title>Immortal Minions - Player Control Panel</title>

<?php 
include('header.php'); 

$id = check_login();

if($id == 0) { 
	login_form("add_ss.php");
} else { 
	list($ret, $err) = add_ss();
	
	if($ret) { show_done(); }
	else { show_form($err); }
}

include('footer.php'); 

function show_form($err) {
	?>
	<p><?php echo $err; ?></p>
	<form action="add_ss.php" method="post" enctype="multipart/form-data">
		Name: <input name="pic_name" type="text"><br>
		<input type="hidden" name="MAX_FILE_SIZE" value="100000">
		Select A File to Upload:<input type="file" name="pic"><br>
		Description: <textarea name="pic_desc" cols="30" rows="5"></textarea><br>
		<input type="submit" value="Add">
		<input type="hidden" name="vis" value="1">
	</form>
	<?php
}

function add_ss() {
	global $id, $mysqli;
	
	if(!isset($_POST['vis'])) { return array(false, ''); }
	
	$img_path = "screens/";
	$orig_name = basename($_FILES['pic']['name']);
	list($name,$ext) = explode(".", $orig_name);
	$img_name = time().".".$ext;
	
	if(!preg_match("(gif|png|jpeg|jpg)",$ext)) { return array(false, "Unsupported File Format."); }
	
	if(!move_uploaded_file($_FILES['pic']['tmp_name'], "$img_path$img_name")) {
		return array(false, "File Upload Error, Try Again");
	}
	
	$pic_name = $mysqli->real_escape_string($_POST['pic_name']);
	$pic_desc = $mysqli->real_escape_string($_POST['pic_desc']);
	
	$sql = "INSERT INTO screenshots SET player_id=" . (int) $id . ", link='" . $mysqli->real_escape_string($img_name) . "', "
		. "name='$pic_name', pic_desc='$pic_desc', date_added=NOW()";
	$res = safe_query($sql);
	
	return array(true, '');
}

function show_done() {
	?>
	Screenshot Added.<br>
	<a href="usercp.php">Return to Control Panel</a>
	<?php
}
?>
