<?php

	/* Function to get the players */

	function getPlayers($gdata) {

		$players = array();

		foreach($gdata as $charId => $char) {

			if(empty($char['note'])) { $char['note'] = 'Others'; }

			

			if(!isset($players[$char['note']])) {

				$players[$char['note']] = array(

					'name'        => $char['note'],

					'totalRank'   => 0,

					'totalRenown' => 0,

					'totalChars'  => 0,

					'chars'       => array()

				);

			}

			

			$players[$char['note']]['totalRank']   = $players[$char['note']]['totalRank']   + $char['rank'];

			$players[$char['note']]['totalRenown'] = $players[$char['note']]['totalRenown'] + $char['renown'];

			$players[$char['note']]['totalChars']  = $players[$char['note']]['totalChars']  + 1;

			array_push($players[$char['note']]['chars'],$char);

		}

		

		return $players;

	}





	/* Function to Sort by parameter, used with uksort */

	function sortItems($a, $b) {

        global $gdata, $dir, $param;



        $val_a = $gdata[$a][$param];

        $val_b = $gdata[$b][$param];



        if($param=='lastLogin' or $param=='rank' or $param=='renown') {

          $val_a = $val_a - 0;

          $val_b = $val_b - 0;

        }



        if ($dir=='up'){

            if ( $val_a > $val_b ){return 1;}

            if ( $val_a < $val_b ){return -1;}

            if ( $val_a = $val_b ){return 0;}

        } else {

            if ( $val_a < $val_b ){return 1;}

            if ( $val_a > $val_b ){return -1;}

            if ( $val_a = $val_b ){return 0;}

        }

    }

?>