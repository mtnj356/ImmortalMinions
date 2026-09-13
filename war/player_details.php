<?php 

	include_once('guild_data.php'); 

	include_once('functions.php');

	

	$players = getPlayers($gdata);

	

	if (empty($_GET['player'])) { die('Player not Specified'); }

	$playerName = $_GET['player'];

	

	$player = $players[$playerName];

	$gdata = $player['chars'];

	$param = 'rank';

	$dir = 'down';

	@uksort($gdata, 'sortItems');

?>





<table width="100%">

	<thead>

        <tr>

            <th>Name</th>

            <th>Career</th>

            <th>Rank</th>

            <th>Renown</th>

           <!-- <th>Title</th> -->

        </tr>

    </thead>

    <tbody>

		<?php foreach($gdata as $charId => $char) { ?>

            <tr>

                <td><a href="https://realmwar.warhammeronline.com/realmwar/CharacterInfo.war?id=<?php echo $char['memberID']; ?>&server=2"><?php echo $char['name']; ?></a></td>

                <td><?php echo $char['careerString']; ?></td>

                <td><?php echo $char['rank']; ?></td>

                <td><?php echo $char['renown']; ?></td>

               <!-- <td><?php echo $char['titleString']; ?></td> -->

            </tr>

        <?php } ?>

    </tbody>

</table>

