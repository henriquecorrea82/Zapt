<?php
/*
Plugin Name: hcVitrine
Plugin URI: http://www.henriquecorrea.com/portfolio/zapt
Description: Este plug-in exibe uma vitrine xml a partir de um endereço xml com produtos de uma loja virtual.
Version: 1.0
Author: Henrique Corrêa
Author URI: http://www.henriquecorrea.com
*/
	if(isset($_GET['id'])){
		$id	= $_GET['id'];
	}else{
		$id = 1;
	}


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

$sql = mysql_query("select titulo, titulo_color, titulo_bg, color, bgcolor, foot_color, foot_bg, categoria, subcategoria from hc_vitrine where id_vitrine = $id");

$rs = mysql_fetch_assoc($sql);

$titulo			= $rs['titulo'];
$titulo_color 	= $rs['titulo_color'];
$titulo_bg 		= $rs['titulo_bg'];
$color 			= $rs['color'];
$bgcolor 		= $rs['bgcolor'];
$foot_color 	= $rs['foot_color'];
$foot_bg 		= $rs['foot_bg'];
$categoria 		= $rs['categoria'];
$subcategoria 	= $rs['subcategoria'];

?>
<script language="javascript">
	function busca_vitrine(palavra_chave){
		window.open('http://blogadao.shopping.uol.com.br/'+palavra_chave+'.html?pagetp=4&cliquecompare=1', '_blank');
	}
</script>

<style type="text/css">
	#vitrine{
		width:648px;
		height:215px;
		padding:0px;
		border:1px solid #000;
	}
	
	#vitrine_titulo{
		width:648px;
		height:25px;
		display:block;
		background-image:url(cabecalho.png);
		background-repeat:no-repeat;
		background-color:#<?=$titulo_bg?>;
		color:#<?=$titulo_color?>;
		padding:0;
		margin:0;
	}
	
	#vitrine_titulo input.input_busca{position:relative; left:363px; top:3px; height:18px; width:180px; border:none; background:none;}
	#vitrine_titulo input.input_submit{position:relative; left:370px; top:3px; height:18px; width:85px; background:none; border:none;}
	
	#vitrine_titulo .vitrine_titulo_texto{
		font-size:12px;
		font-family:Arial, Helvetica, sans-serif;
		font-weight:bold;
		float:left;
		width:280px;
		margin-top:3px;
		color:#<?=$titulo_color?>;
	}

	#vitrine_titulo .input_text{
		height:12px;
		font-family:Arial, Helvetica, sans-serif;
		font-size:10px;
		border:1px solid #ccc;
		margin-top:-5px;
	}
	
	#vitrine_titulo .input_button{
		height:14px;
		padding:0 2px 2px;
		font-family:Arial, Helvetica, sans-serif;
		font-size:10px;
		border:1px solid #ccc;
		margin-top:2px;
		height:16px;
	}
	
	#vitrine .vitrine_produto{
		width:160px;
		border:1px solid #CCC;
		height:175px; 
		font-size:10px; 
		text-align:center; 
		float:left;
		margin:0;
		padding:0;
		display:inline-block;
		background-color:#<?=$bgcolor?>;
	}

	#vitrine .vitrine_produto vitrine_img{
		display:inline-block;
		max-height:75px; 
		max-width:75px;
		margin:4px 2px;
	}
	
	#vitrine .vitrine_produto span{
		width:160px;
		font-size:10px;
		line-height:10px;
		font-family:Verdana, Geneva, sans-serif;
		display:inline-block;
	}
	
	#vitrine .vitrine_produto .vitrine_descr{
		height:31px;
		overflow:hidden;
		color:#<?=$color?>;
		font-weight:bold;
		width:156px;
	}
	#vitrine .vitrine_produto .vitrine_valor{
		margin:5px 0 5px;
		height:18px;
		overflow:hidden;
		font-size:12px;
		font-weight:bold;
		color:#069;
	}
	#vitrine #vitrine_rodape{
		width:648px;
		background-color:#<?=$foot_bg?>;
		font-size:10px;
		font-family:Verdana, Geneva, sans-serif;
		font-weight:bold;
		height:15px;
		text-align:center;
		display:inline-block;
		color:#<?=$foot_color?>;
	}
	
	#vitrine a{
		text-decoration:none;
		color:#000;
	}
</style>

<?php
function removeacentos($var){

	$ACENTOS 	= array("À","Á","Â","Ã","à","á","â","ã");
    $SEMACENTOS = array("A","A","A","A","a","a","a","a");
    $var		= str_replace($ACENTOS,$SEMACENTOS, $var);
      
    $ACENTOS   	= array("È","É","Ê","Ë","è","é","ê","ë");
    $SEMACENTOS	= array("E","E","E","E","e","e","e","e");
    $var		= str_replace($ACENTOS,$SEMACENTOS, $var);
	
    $ACENTOS   	= array("Ì","Í","Î","Ï","ì","í","î","ï");
    $SEMACENTOS	= array("I","I","I","I","i","i","i","i");
    $var		= str_replace($ACENTOS,$SEMACENTOS, $var);
      
	$ACENTOS   	= array("Ò","Ó","Ô","Ö","Õ","ò","ó","ô","ö","õ");
	$SEMACENTOS	= array("O","O","O","O","O","o","o","o","o","o");
	$var		= str_replace($ACENTOS,$SEMACENTOS, $var);
	
	$ACENTOS   	= array("Ù","Ú","Û","Ü","ú","ù","ü","û");
	$SEMACENTOS	= array("U","U","U","U","u","u","u","u");
	$var		= str_replace($ACENTOS,$SEMACENTOS, $var);
	
	$ACENTOS   	= array("Ç","ç","ª","º","°");
	$SEMACENTOS	= array("C","c","a.","o.","o.");
	$var		= str_replace($ACENTOS,$SEMACENTOS, $var);      
	
	return $var;
}

function replaceLink($link){
	$link = removeacentos($link);
	$link = strtr($link,'-',' ');
	$link = strtr($link,'/',' ');
	$link = urlencode($link);
	$link = strtr($link,'(','');
	$link = strtr($link,')','');
	$link = strtr($link,'+','-');
	$link = strtr($link,',','');
	$link = strtr($link,'"','');
	$link = strtr($link,'\'','');
	$link = strtr($link,'---','-');
//	$link = substr($link,0,strpos($link,'--'));
	$link = strtr($link,'--','-');
	
	return $link;
}

function urlCategorias($xml, $categoria, $subcategoria){
	$xml_subcat = '';
	$xml_cat = '';
	for($vit = 0; $vit < count($xml->pc->catr); $vit ++){
		#echo " ".$xml->pc->catr[$vit]['raiz'].'&nbsp;&nbsp;'.$xml->pc->catr[$vit]->n.'<br>';
		if($xml->pc->catr[$vit]['raiz'] == $categoria){
			for($vit2 = 0; $vit2 < count($xml->pc->catr[$vit]->fil); $vit2++){
				#echo " &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$xml->pc->catr[$vit]->fil[$vit2]['id'].'&nbsp;&nbsp;'.$xml->pc->catr[$vit]->fil[$vit2]->n.'<br>';
				if($xml->pc->catr[$vit]->fil[$vit2]['id'] == $subcategoria){
					$xml_subcat = $xml->pc->catr[$vit]->fil[$vit2]->lnk['url'];
					$vit2 = count($xml->pc->catr[$vit]->fil);
				}
			}
			$xml_cat = $xml->pc->catr[$vit]->lnk['url'];
			$vit = count($xml->pc->catr);
		}
	}
	if($xml_subcat == ''){ return $xml_cat; }else{ return $xml_subcat; }
}
	
function mostrarVitrine($categoria, $subcategoria){

	?>
    <div id="vitrine" class="vitrine_blog">
    <div id="vitrine_titulo"><input type="text" class="input_busca" name="input_busca" id="input_busca" onchange="input_submit.click();" /><input type="button" class="input_submit" name="input_submit" id="input_submit" value="" onclick="busca_vitrine(input_busca.value)" /></div>
	<?php
    //$url = $_GET['url'];
	$url = 'http://xml.shopping.uol.com.br/todos.html';
	
	$link = '';
	$link1 = 'http://blogadao.shopping.uol.com.br/';
	$link2 = '.html?pagetp=4&cliquecompare=1';
	
	#carrega o arquivo xml e retorna o array
	$xml = simplexml_load_file($url);
	//$xml = simplexml_load_file('todos.xml');
	
	$result = '';
	$catm = $xml->pc->catm;
	$arr_sort = array();
	
	$catr = $xml->pc->catr;
	
	
	$xml_cat = 0;
	$achou = false;
	
	$xml_produto = simplexml_load_file(urlCategorias($xml, $categoria, $subcategoria));
	$arr_sort = array();
	
	for($vit = 0; $vit < 4; $vit++){
		$sort = rand(0, count($xml_produto->po->ofr) -1);
		$s_ = 0;
		while($s_ < count($arr_sort)){
			if($sort == $arr_sort[$s_]){
				$sort = rand(0, count($xml_produto->po->ofr)-1);
				$s_ = 0;
			}else{
				$s_ ++;
			}
		}
		array_push($arr_sort,$sort);
		
		
		$link = $xml_produto->po->ofr[$sort]->prd->n;
		$result .= '<a href="'.$link1.replaceLink($link).$link2.'" target="_blank/">';
		
		
		$result .= '<div class="vitrine_produto">';
		$result .= '<img src="'.$xml_produto->po->ofr[$sort]->prd->img->src['url'].'" border="0" title="'.utf8_decode($xml_produto->po->ofr[$sort]->prd->n).'" class="vitrine_img">';
		$result .= '<span class="vitrine_descr">'.utf8_decode($xml_produto->po->ofr[$sort]->prd->n).'</span>';
		$result .= '<span class="vitrine_valor">R$'.utf8_decode($xml_produto->po->ofr[$sort]->prc['vlr']).'</span>';
		$result .= '<img src="compare.gif" border="0" title="'.utf8_decode($xml_produto->po->ofr[$sort]->prd->n).'" style=" height:20px;width:108px;"/>';
		$result .= '</div></a>';
	}
	$result .= '<div id="vitrine_rodape">';
	
	
	for($vit = 0; $vit < 5; $vit++){
		$sort = rand(0, count($xml->pc->catr) -1);
		$s_ = 0;
		while($s_ < count($arr_sort)){
			if($sort == $arr_sort[$s_]){
				$sort = rand(0, count($xml->pc->catr)-1);
				$s_ = 0;
			}else{
				$s_ ++;
			}
		}
		array_push($arr_sort,$sort);
		
		$result .= '<a href="'.$catr[$sort]->lnk['url'].'">'.utf8_decode($catr[$sort]->n).'</a>';
		if($vit != 4){$result .= ' | ';}
	}
	
	$result .= '</div>';
	
	echo $result.'</div>';
}

mostrarVitrine($categoria, $subcategoria);
?>
