<?php

	$cat = $_GET['cat'];
	$sub = $_GET['sub'];
	
	$LOCALHOST = array("localhost");
	
	/* Dados de conexão com banco de dados */
	if(in_array($_SERVER['HTTP_HOST'], $LOCALHOST)){
		$GLOBALS['DB_SERVER'] = "localhost";
		$GLOBALS['DB_USER']   = "root";
		$GLOBALS['DB_PASS']   = "";
		$GLOBALS['DB_NAME']   = "rs31936_hcorrea";
	} else {
		$GLOBALS['DB_SERVER'] = "bm7.webservidor.net";
		$GLOBALS['DB_USER']   = "rs31936_rick";
#		$GLOBALS['DB_PASS']   = "$e778v(M_,!e*3m$1c";
		$GLOBALS['DB_PASS']   = "@br@c@d@br@";
		$GLOBALS['DB_NAME']   = "rs31936_hcorrea";
	};

//define("HOST","bm7.webservidor.net",true);
//define("DB","rs31936_hcorrea",true);
//define("USER","rs31936_hcorrea",true);
//define("PASS","$e778v(M_,!e*3m$1c",true);

$conn = @mysql_connect($GLOBALS['DB_SERVER'],$GLOBALS['DB_USER'],$GLOBALS['DB_PASS']) or die ('Problema encontrado: '.mysql_error());
@mysql_select_db($GLOBALS['DB_NAME']) or die("Erro ao acessar os dados");

		$subcat = mysql_query("Select id_root, id_categoria, categoria_titulo from hc_vitrine_categoria where id_root = $cat order by categoria_titulo");
		while($subrs = mysql_fetch_array($subcat)){
			?><option value="<?=$subrs['id_categoria']?>" <?php if($sub == $subcat['id_categoria']){?> selected="selected"<? } ?>><?=utf8_encode($subrs['categoria_titulo'])?></option><?php
		}

		?>
