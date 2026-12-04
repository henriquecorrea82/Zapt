<?php 
	$LOCALHOST = array("localhost");
	
	
	/* Dados de conexão com banco de dados */
	if(in_array($_SERVER['HTTP_HOST'], $LOCALHOST)){
		$GLOBALS['DB_SERVER'] = "localhost";
		$GLOBALS['DB_USER']   = "root";
		$GLOBALS['DB_PASS']   = "";
		$GLOBALS['DB_NAME']   = "rs31936_hcorrea";
	} else {
		$GLOBALS['DB_SERVER'] = "webservidor.net";
		$GLOBALS['DB_USER']   = "";
		$GLOBALS['DB_PASS']   = "";
		$GLOBALS['DB_NAME']   = "";
	};


$conn = @mysql_connect($GLOBALS['DB_SERVER'],$GLOBALS['DB_USER'],$GLOBALS['DB_PASS']) or die ('Problema encontrado: '.mysql_error());
@mysql_select_db($GLOBALS['DB_NAME']) or die("Erro ao acessar os dados");

	if(isset($_POST['categoria'])){
		$titulo			= $_POST['titulo'];
		$titulo_color 	= $_POST['titulo_color'];
		$titulo_bg 		= $_POST['titulo_bg'];
		$color 			= $_POST['color'];
		$bgcolor 		= $_POST['bgcolor'];
		$foot_color 	= $_POST['foot_color'];
		$foot_bg 		= $_POST['foot_bg'];
		$categoria		= $_POST['categoria'];
		$subcategoria	= $_POST['subcategoria'];
		
		$sql = mysql_query("UPDATE hc_vitrine SET titulo = '$titulo', titulo_color = '$titulo_color', titulo_bg = '$titulo_bg', color = '$color', bgcolor = '$bgcolor', foot_color = '$foot_color', foot_bg = '$foot_bg', categoria = '$categoria', subcategoria = '$subcategoria'");
	}


	if(isset($_GET['id_vitrine'])){
		$id_vitrine = $_GET['id_vitrine'];
	}else{
		$id_vitrine = 1;
	}


$sql = mysql_query("select titulo, titulo_color, titulo_bg, color, bgcolor, foot_color, foot_bg, categoria, subcategoria from hc_vitrine where id_vitrine = $id_vitrine");

$rs = mysql_fetch_assoc($sql);

$titulo			= $rs['titulo'];
$titulo_color 	= $rs['titulo_color'];
$titulo_bg 		= $rs['titulo_bg'];
$color 			= $rs['color'];
$bgcolor 		= $rs['bgcolor'];
$foot_color 	= $rs['foot_color'];
$foot_bg 		= $rs['foot_bg'];
$categoria		= $rs['categoria'];
$subcategoria	= $rs['subcategoria'];

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Configurar Vitrine Blogad&atilde;o</title>
<script language="javascript" src="incAJAX.js"></script>
</head>
<style>
	*{font-family:Verdana, Geneva, sans-serif; font-size:12px; color:#333;}
	form{ width:600px; border:1px solid #CCC; padding:10px;}
	input{border:1px solid #CCC; margin:2px;}
	select{border:1px solid #CCC; margin:2px;}
	label{width:150px; display:block; text-align:right;}
</style>
<body onload="CarregaConteudo('subcat.php?cat='+document.forms[0].categoria.options[document.forms[0].categoria.selectedIndex].value+'&sub=<?=$subcategoria?>', 'subcategoria', 'admin', 'GET', false);">

<h3>Adiministrar Vitrine</h3>

<form name="admin" id="admin" method="post" action="admin.php">
	<input type="hidden" name="id_vitrine" value="" />
	<table cellpadding="0" cellspacing="0" border="0">
    	<tr><td><label for="titulo">Titulo:</label></td><td><input type="text" name="titulo" id="titulo" value="<?=$titulo?>" /></td></tr>
    	<tr><td><label for="titulo_bg">Fundo T&iacute;tulo:</label></td><td><input type="text" name="titulo_bg" id="titulo_bg" value="<?=$titulo_bg?>" /></td></tr>
    	<tr><td><label for="titulo_color">Cor Titulo:</label></td><td><input type="text" name="titulo_color" id="titulo_color" value="<?=$titulo_color?>" /></td></tr>
    	<tr><td><label for="bgcolor">Cor de Fundo:</label></td><td><input type="text" name="bgcolor" id="bgcolor" value="<?=$bgcolor?>" /></td></tr>
    	<tr><td><label for="color">Cor Fonte:</label></td><td><input type="text" name="color" id="color" value="<?=$color?>" /></td></tr>
    	<tr><td><label for="foot_bg">Fundo Rodap&eacute;:</label></td><td><input type="text" name="foot_bg" id="foot_bg" value="<?=$foot_bg?>" /></td></tr>
    	<tr><td><label for="foot_color">Cor Rodap&eacute;:</label></td><td><input type="text" name="foot_color" id="foot_color" value="<?=$foot_color?>" /></td></tr>
    	<tr><td><label for="categoria">Categoria:</label></td><td><select name="categoria" id="categoria" onchange="CarregaConteudo('subcat.php?cat='+this.options[this.selectedIndex].value+'', 'subcategoria', 'admin', 'GET', false);">
        <!---->
        <option>Selecione ...</option>
        <?php
		$cat = mysql_query("Select id_root, id_categoria, categoria_titulo from hc_vitrine_categoria where id_root = id_categoria order by id_root, categoria_titulo");
		while($rs = mysql_fetch_array($cat)){
			?><option value="<?=$rs['id_categoria']?>" <?php if($categoria == $rs['id_categoria']){?> selected="selected"<? } ?>><?=utf8_encode($rs['categoria_titulo'])?></option><?php
		}

		?></select></td></tr>
    	<tr><td><label for="subcategoria">Sub Categoria:</label></td><td><select name="subcategoria" id="subcategoria">
        	<option>Selecione uma categoria ...</option>
        </select></td></tr>
    	<tr><td>&nbsp;</td><td><input type="submit" name="enviar" id="enviar" value="salvar" /></td></tr>
    </table>
</form>
</body>
</html>